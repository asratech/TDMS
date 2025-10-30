<?php

namespace App\Http\Controllers;

use App\Models\VehicleMaintenance;
use App\Models\Vehicle;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MaintenanceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = VehicleMaintenance::with(['vehicle', 'user', 'branch', 'completedBy']);

        // Filter by user role
        if (auth()->user()->role === 'user') {
            $query->where('branch_id', auth()->user()->branch_id);
        }

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('vehicle_id')) {
            $query->where('vehicle_id', $request->vehicle_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('scheduled_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('scheduled_date', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('maintenance_number', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%")
                  ->orWhere('vendor_name', 'like', "%{$search}%")
                  ->orWhereHas('vehicle', function($vq) use ($search) {
                      $vq->where('license_plate', 'like', "%{$search}%");
                  });
            });
        }

        $maintenances = $query->orderBy('scheduled_date', 'desc')
                             ->paginate(15)
                             ->appends($request->query());

        // Get vehicles for filter (all active vehicles for history viewing)
        $vehiclesQuery = Vehicle::where('is_active', true);
        if (auth()->user()->role === 'user') {
            $vehiclesQuery->where('branch_id', auth()->user()->branch_id);
        }
        $vehicles = $vehiclesQuery->get();

        // Statistics
        $stats = [
            'total' => VehicleMaintenance::count(),
            'scheduled' => VehicleMaintenance::where('status', 'scheduled')->count(),
            'in_progress' => VehicleMaintenance::where('status', 'in_progress')->count(),
            'completed' => VehicleMaintenance::where('status', 'completed')->count(),
            'overdue' => VehicleMaintenance::overdue()->count()
        ];

        return view('maintenances.index', compact('maintenances', 'vehicles', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Get branches based on user role
        $branchesQuery = Branch::where('is_active', true);
        if (auth()->user()->role === 'user') {
            $branchesQuery->where('id', auth()->user()->branch_id);
        }
        $branches = $branchesQuery->get();

        // Initially no vehicles (will be loaded via AJAX based on branch selection)
        $vehicles = collect();
        $maintenanceVehicles = collect();

        return view('maintenances.create', compact('branches', 'vehicles', 'maintenanceVehicles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'type' => 'required|in:scheduled,emergency,repair,inspection',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'scheduled_date' => 'required|date|after_or_equal:today',
            'priority' => 'required|in:low,medium,high,urgent',
            'cost_estimate' => 'nullable|numeric|min:0',
            'vendor_name' => 'nullable|string|max:255',
            'vendor_contact' => 'nullable|string|max:255',
            'current_km' => 'nullable|integer|min:0',
            'problem_description' => 'nullable|string',
            'notes' => 'nullable|string'
        ]);

        // Verify vehicle belongs to selected branch and is available
        $vehicle = Vehicle::where('id', $request->vehicle_id)
                         ->where('branch_id', $request->branch_id)
                         ->where('status', 'available')
                         ->where('is_active', true)
                         ->first();

        if (!$vehicle) {
            return back()->withErrors(['vehicle_id' => 'Kendaraan tidak tersedia atau tidak ditemukan.'])
                        ->withInput();
        }

        // Check user access to branch
        if (auth()->user()->role === 'user' && auth()->user()->branch_id != $request->branch_id) {
            return back()->withErrors(['branch_id' => 'Anda tidak memiliki akses ke cabang ini.'])
                        ->withInput();
        }

        $maintenance = VehicleMaintenance::create([
            'vehicle_id' => $request->vehicle_id,
            'user_id' => Auth::id(),
            'branch_id' => $request->branch_id,
            'type' => $request->type,
            'title' => $request->title,
            'description' => $request->description,
            'problem_description' => $request->problem_description,
            'scheduled_date' => $request->scheduled_date,
            'priority' => $request->priority,
            'cost_estimate' => $request->cost_estimate,
            'vendor_name' => $request->vendor_name,
            'vendor_contact' => $request->vendor_contact,
            'current_km' => $request->current_km,
            'notes' => $request->notes,
            'status' => 'scheduled'
        ]);

        return redirect()->route('maintenances.show', $maintenance)
                        ->with('success', 'Maintenance berhasil dijadwalkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(VehicleMaintenance $maintenance)
    {
        $maintenance->load(['vehicle', 'user', 'branch', 'completedBy']);

        return view('maintenances.show', compact('maintenance'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(VehicleMaintenance $maintenance)
    {
        // Get branches based on user role
        $branchesQuery = Branch::where('is_active', true);
        if (auth()->user()->role === 'user') {
            $branchesQuery->where('id', auth()->user()->branch_id);
        }
        $branches = $branchesQuery->get();

        // For edit, include current vehicle even if not available + available vehicles in the same branch
        $vehiclesQuery = Vehicle::where('is_active', true)
                               ->where('branch_id', $maintenance->branch_id)
                               ->where(function($query) use ($maintenance) {
                                   $query->where('status', 'available')
                                         ->orWhere('id', $maintenance->vehicle_id);
                               });
        $vehicles = $vehiclesQuery->get();

        return view('maintenances.edit', compact('maintenance', 'branches', 'vehicles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, VehicleMaintenance $maintenance)
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'type' => 'required|in:scheduled,emergency,repair,inspection',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'scheduled_date' => 'required|date',
            'priority' => 'required|in:low,medium,high,urgent',
            'cost_estimate' => 'nullable|numeric|min:0',
            'vendor_name' => 'nullable|string|max:255',
            'vendor_contact' => 'nullable|string|max:255',
            'current_km' => 'nullable|integer|min:0',
            'problem_description' => 'nullable|string',
            'notes' => 'nullable|string'
        ]);

        $maintenance->update($request->only([
            'vehicle_id', 'type', 'title', 'description', 'problem_description',
            'scheduled_date', 'priority', 'cost_estimate', 'vendor_name',
            'vendor_contact', 'current_km', 'notes'
        ]));

        return redirect()->route('maintenances.show', $maintenance)
                        ->with('success', 'Maintenance berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VehicleMaintenance $maintenance)
    {
        if ($maintenance->status === 'in_progress') {
            return back()->with('error', 'Tidak dapat menghapus maintenance yang sedang dikerjakan.');
        }

        $maintenance->delete();

        return redirect()->route('maintenances.index')
                        ->with('success', 'Maintenance berhasil dihapus.');
    }

    /**
     * Start maintenance
     */
    public function start(VehicleMaintenance $maintenance)
    {
        if ($maintenance->status !== 'scheduled') {
            return back()->with('error', 'Maintenance hanya bisa dimulai jika statusnya terjadwal.');
        }

        $maintenance->update([
            'status' => 'in_progress',
            'start_date' => now()->toDateString()
        ]);

        return back()->with('success', 'Maintenance telah dimulai.');
    }

    /**
     * Complete maintenance
     */
    public function complete(Request $request, VehicleMaintenance $maintenance)
    {
        $request->validate([
            'actual_cost' => 'nullable|numeric|min:0',
            'completion_notes' => 'required|string',
            'parts_used' => 'nullable|array',
            'is_warranty' => 'boolean',
            'warranty_until' => 'nullable|date|after:today'
        ]);

        $maintenance->update([
            'status' => 'completed',
            'completion_date' => now()->toDateString(),
            'actual_cost' => $request->actual_cost,
            'completion_notes' => $request->completion_notes,
            'parts_used' => $request->parts_used,
            'is_warranty' => $request->boolean('is_warranty'),
            'warranty_until' => $request->warranty_until,
            'completed_by' => Auth::id(),
            'completed_at' => now()
        ]);

        return back()->with('success', 'Maintenance telah diselesaikan.');
    }

    /**
     * Cancel maintenance
     */
    public function cancel(VehicleMaintenance $maintenance)
    {
        if ($maintenance->status === 'completed') {
            return back()->with('error', 'Tidak dapat membatalkan maintenance yang sudah selesai.');
        }

        $maintenance->update(['status' => 'cancelled']);

        return back()->with('success', 'Maintenance telah dibatalkan.');
    }

    /**
     * Get vehicles by branch for AJAX request
     */
    public function getVehiclesByBranch(Request $request)
    {
        $branchId = $request->get('branch_id');

        if (!$branchId) {
            return response()->json([
                'available' => [],
                'maintenance' => []
            ]);
        }

        // Check if user has access to this branch
        if (auth()->user()->role === 'user' && auth()->user()->branch_id != $branchId) {
            return response()->json([
                'available' => [],
                'maintenance' => []
            ], 403);
        }

        // Get available vehicles
        $availableVehicles = Vehicle::where('is_active', true)
                                  ->where('status', 'available')
                                  ->where('branch_id', $branchId)
                                  ->select('id', 'license_plate', 'vehicle_type')
                                  ->get();

        // Get vehicles in maintenance
        $maintenanceVehicles = Vehicle::where('is_active', true)
                                    ->where('status', 'maintenance')
                                    ->where('branch_id', $branchId)
                                    ->select('id', 'license_plate', 'vehicle_type')
                                    ->get();

        return response()->json([
            'available' => $availableVehicles,
            'maintenance' => $maintenanceVehicles
        ]);
    }
}
