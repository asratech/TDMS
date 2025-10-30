<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Models\Branch;
use App\Models\VehicleMaintenance;
use App\Exports\VehicleLoanHistoryExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::with('branch')->latest()->paginate(15);
        return view('master.vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        $branches = Branch::where('is_active', true)->get();
        return view('master.vehicles.create', compact('branches'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'vehicle_type' => 'required|string|max:255',
            'license_plate' => [
                'required',
                'string',
                'max:15',
                'unique:vehicles',
                'regex:/^[A-Z0-9]+$/' // No spaces, only uppercase letters and numbers
            ],
            'chassis_number' => 'required|string|max:50',
            'engine_number' => 'required|string|max:50',
            'color' => 'required|string|max:255',
            'branch_id' => 'required|exists:branches,id',
            'description' => 'nullable|string',
        ], [
            'license_plate.required' => 'Nomor polisi wajib diisi.',
            'license_plate.unique' => 'Nomor polisi sudah terdaftar. Silakan gunakan nomor polisi lain.',
            'license_plate.regex' => 'Nomor polisi tidak boleh mengandung spasi dan hanya boleh berisi huruf kapital dan angka.',
            'license_plate.max' => 'Nomor polisi maksimal 15 karakter.',
        ]);

        // Convert license plate to uppercase and remove any spaces (just in case)
        $data = $request->all();
        $data['license_plate'] = strtoupper(str_replace(' ', '', $request->license_plate));

        Vehicle::create($data);

        return redirect()->route('master.vehicles.index')->with('success', 'Kendaraan berhasil ditambahkan.');
    }

    public function show(Vehicle $vehicle)
    {
        $vehicle->load('branch');

        // Get loan history for this vehicle
        $loanHistory = $vehicle->getLoanHistory(10);

        // Get current active loan (if any)
        $currentLoan = $vehicle->getCurrentLoan();

        // Get vehicle statistics
        $statistics = $vehicle->getStatistics();
        $totalLoans = $statistics['total_loans'];
        $completedLoans = $statistics['completed_loans'];
        $totalDistance = $statistics['total_distance'];

        // Get overdue loans for this vehicle
        $overdueLoans = $vehicle->getOverdueLoans();

        // Get maintenance history for this vehicle
        $maintenanceHistory = $vehicle->getMaintenanceHistory(10);

        // Get current active maintenance (if any)
        $currentMaintenance = $vehicle->getCurrentMaintenance();

        // Get maintenance statistics
        $maintenanceStats = $vehicle->getMaintenanceStatistics();
        $totalMaintenances = $maintenanceStats['total_maintenances'];
        $completedMaintenances = $maintenanceStats['completed_maintenances'];
        $totalMaintenanceCost = $maintenanceStats['total_cost'];

        // Get overdue maintenances for this vehicle
        $overdueMaintenances = $vehicle->getOverdueMaintenances();

        return view('master.vehicles.show', compact(
            'vehicle',
            'loanHistory',
            'currentLoan',
            'totalLoans',
            'completedLoans',
            'totalDistance',
            'overdueLoans',
            'statistics',
            'maintenanceHistory',
            'currentMaintenance',
            'totalMaintenances',
            'completedMaintenances',
            'totalMaintenanceCost',
            'overdueMaintenances'
        ));
    }

    public function edit(Vehicle $vehicle)
    {
        $branches = Branch::where('is_active', true)->get();
        return view('master.vehicles.edit', compact('vehicle', 'branches'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $request->validate([
            'vehicle_type' => 'required|string|max:255',
            'license_plate' => [
                'required',
                'string',
                'max:15',
                'unique:vehicles,license_plate,' . $vehicle->id,
                'regex:/^[A-Z0-9]+$/' // No spaces, only uppercase letters and numbers
            ],
            'chassis_number' => 'required|string|max:50',
            'engine_number' => 'required|string|max:50',
            'color' => 'required|string|max:255',
            'branch_id' => 'required|exists:branches,id',
            'description' => 'nullable|string',
            'status' => 'required|in:available,borrowed,maintenance',
            'is_active' => 'boolean',
        ], [
            'license_plate.required' => 'Nomor polisi wajib diisi.',
            'license_plate.unique' => 'Nomor polisi sudah terdaftar. Silakan gunakan nomor polisi lain.',
            'license_plate.regex' => 'Nomor polisi tidak boleh mengandung spasi dan hanya boleh berisi huruf kapital dan angka.',
            'license_plate.max' => 'Nomor polisi maksimal 15 karakter.',
        ]);

        // Convert license plate to uppercase and remove any spaces (just in case)
        $data = $request->all();
        $data['license_plate'] = strtoupper(str_replace(' ', '', $request->license_plate));

        $vehicle->update($data);

        return redirect()->route('master.vehicles.index')->with('success', 'Kendaraan berhasil diupdate.');
    }

    public function destroy(Vehicle $vehicle)
    {
        // Check if vehicle is currently borrowed
        if ($vehicle->status === 'borrowed') {
            return redirect()->route('master.vehicles.index')
                ->with('error', 'Kendaraan sedang dipinjam, tidak dapat dihapus.');
        }

        $vehicle->delete();

        return redirect()->route('master.vehicles.index')->with('success', 'Kendaraan berhasil dihapus.');
    }

    /**
     * Get vehicle loan history with filters (AJAX)
     */
    public function getLoanHistory(Request $request, Vehicle $vehicle)
    {
        $query = $vehicle->loanRequests()->with(['user', 'branch', 'approver']);

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('loan_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('loan_date', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('transaction_number', 'like', "%{$search}%")
                  ->orWhere('borrower_name', 'like', "%{$search}%")
                  ->orWhere('employee_id', 'like', "%{$search}%");
            });
        }

        $loanHistory = $query->orderBy('created_at', 'desc')->paginate(10);

        if ($request->wantsJson()) {
            return response()->json([
                'data' => $loanHistory->items(),
                'pagination' => [
                    'current_page' => $loanHistory->currentPage(),
                    'last_page' => $loanHistory->lastPage(),
                    'per_page' => $loanHistory->perPage(),
                    'total' => $loanHistory->total(),
                ]
            ]);
        }

        return view('master.vehicles.loan-history-partial', compact('loanHistory'));
    }

    /**
     * Export vehicle loan history to Excel
     */
    public function exportLoanHistory(Request $request, Vehicle $vehicle)
    {
        $filters = [
            'status' => $request->get('status'),
            'date_from' => $request->get('date_from'),
            'date_to' => $request->get('date_to'),
            'search' => $request->get('search')
        ];

        $filename = 'Riwayat_Peminjaman_' . $vehicle->license_plate . '_' . now()->format('Y-m-d_H-i-s') . '.xlsx';

        return Excel::download(new VehicleLoanHistoryExport($vehicle, $filters), $filename);
    }

    /**
     * Validate license plate via AJAX
     */
    public function validateLicensePlate(Request $request)
    {
        $licensePlate = $request->input('license_plate');
        $vehicleId = $request->input('vehicle_id'); // For edit scenarios

        $response = ['valid' => true, 'message' => ''];

        // Clean the license plate (remove spaces, convert to uppercase)
        $cleanLicensePlate = strtoupper(str_replace(' ', '', $licensePlate));

        // Check if empty
        if (empty($cleanLicensePlate)) {
            $response = [
                'valid' => false,
                'message' => 'Nomor polisi wajib diisi.'
            ];
            return response()->json($response);
        }

        // Check format (no spaces, only uppercase letters and numbers)
        if (!preg_match('/^[A-Z0-9]+$/', $cleanLicensePlate)) {
            $response = [
                'valid' => false,
                'message' => 'Nomor polisi tidak boleh mengandung spasi dan hanya boleh berisi huruf kapital dan angka.'
            ];
            return response()->json($response);
        }

        // Check length
        if (strlen($cleanLicensePlate) > 15) {
            $response = [
                'valid' => false,
                'message' => 'Nomor polisi maksimal 15 karakter.'
            ];
            return response()->json($response);
        }

        // Check uniqueness
        $exists = Vehicle::where('license_plate', $cleanLicensePlate);
        if ($vehicleId) {
            $exists->where('id', '!=', $vehicleId);
        }

        if ($exists->exists()) {
            $response = [
                'valid' => false,
                'message' => 'Nomor polisi sudah terdaftar. Silakan gunakan nomor polisi lain.'
            ];
        } else {
            $response = [
                'valid' => true,
                'message' => 'Nomor polisi tersedia.',
                'cleaned_value' => $cleanLicensePlate
            ];
        }

        return response()->json($response);
    }
}
