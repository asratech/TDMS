<?php

namespace App\Http\Controllers;

use App\Models\LoanRequest;
use App\Models\Branch;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Get branches based on user role
        if ($user->isAdmin() || $user->isHolding()) {
            $branches = Branch::where('is_active', true)->get();
        } else {
            $branches = Branch::where('id', $user->branch_id)->where('is_active', true)->get();
        }

        // Default statistics
        $totalVehicles = Vehicle::count();
        $availableVehicles = Vehicle::where('status', 'available')->count();
        $borrowedVehicles = Vehicle::where('status', 'borrowed')->count();
        $maintenanceVehicles = Vehicle::where('status', 'maintenance')->count();

        return view('reports.index', compact(
            'branches',
            'totalVehicles',
            'availableVehicles',
            'borrowedVehicles',
            'maintenanceVehicles'
        ));
    }

    public function vehicleStatus(Request $request)
    {
        $user = auth()->user();
        $branchId = $request->branch_id;

        // Build query based on user role
        $query = Vehicle::with('branch');

        if (!$user->isAdmin() && !$user->isHolding()) {
            $query->where('branch_id', $user->branch_id);
        } elseif ($branchId) {
            $query->where('branch_id', $branchId);
        }

        $vehicles = $query->get();

        // Group by status
        $vehiclesByStatus = $vehicles->groupBy('status');

        $data = [
            'available' => $vehiclesByStatus->get('available', collect()),
            'borrowed' => $vehiclesByStatus->get('borrowed', collect()),
            'maintenance' => $vehiclesByStatus->get('maintenance', collect()),
        ];

        $branches = $user->isAdmin() || $user->isHolding()
            ? Branch::where('is_active', true)->get()
            : Branch::where('id', $user->branch_id)->get();

        return view('reports.vehicle-status', compact('data', 'branches', 'branchId'));
    }

    public function loanReport(Request $request)
    {
        $user = auth()->user();
        $branchId = $request->branch_id;
        $startDate = $request->start_date ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->end_date ? Carbon::parse($request->end_date) : Carbon::now()->endOfMonth();

        // Build query based on user role
        $query = LoanRequest::with(['vehicle', 'branch', 'user'])
            ->whereBetween('loan_date', [$startDate, $endDate]);

        if (!$user->isAdmin() && !$user->isHolding()) {
            $query->where('branch_id', $user->branch_id);
        } elseif ($branchId) {
            $query->where('branch_id', $branchId);
        }

        $loans = $query->orderBy('loan_date', 'desc')->get();

        // Statistics
        $stats = [
            'total' => $loans->count(),
            'pending' => $loans->where('status', 'pending')->count(),
            'approved' => $loans->where('status', 'approved')->count(),
            'borrowed' => $loans->where('status', 'borrowed')->count(),
            'returned' => $loans->where('status', 'returned')->count(),
            'rejected' => $loans->where('status', 'rejected')->count(),
        ];

        $branches = $user->isAdmin() || $user->isHolding()
            ? Branch::where('is_active', true)->get()
            : Branch::where('id', $user->branch_id)->get();

        return view('reports.loan-report', compact(
            'loans',
            'stats',
            'branches',
            'branchId',
            'startDate',
            'endDate'
        ));
    }

    public function exportVehicleStatus(Request $request)
    {
        $user = auth()->user();
        $branchId = $request->branch_id;

        $query = Vehicle::with('branch');

        if (!$user->isAdmin() && !$user->isHolding()) {
            $query->where('branch_id', $user->branch_id);
        } elseif ($branchId) {
            $query->where('branch_id', $branchId);
        }

        $vehicles = $query->get();

        $filename = 'laporan_status_kendaraan_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($vehicles) {
            $file = fopen('php://output', 'w');

            // Add BOM for UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // Header
            fputcsv($file, [
                'No',
                'Tipe Kendaraan',
                'Nomor Polisi',
                'Nomor Rangka',
                'Nomor Mesin',
                'Warna',
                'Status',
                'Cabang',
                'Tanggal Update'
            ]);

            // Data
            foreach ($vehicles as $index => $vehicle) {
                fputcsv($file, [
                    $index + 1,
                    $vehicle->vehicle_type,
                    $vehicle->license_plate,
                    $vehicle->chassis_number,
                    $vehicle->engine_number,
                    $vehicle->color,
                    ucfirst($vehicle->status),
                    $vehicle->branch->name ?? '-',
                    $vehicle->updated_at->format('d/m/Y H:i')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportLoanReport(Request $request)
    {
        $user = auth()->user();
        $branchId = $request->branch_id;
        $startDate = $request->start_date ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->end_date ? Carbon::parse($request->end_date) : Carbon::now()->endOfMonth();

        $query = LoanRequest::with(['vehicle', 'branch', 'user'])
            ->whereBetween('loan_date', [$startDate, $endDate]);

        if (!$user->isAdmin() && !$user->isHolding()) {
            $query->where('branch_id', $user->branch_id);
        } elseif ($branchId) {
            $query->where('branch_id', $branchId);
        }

        $loans = $query->orderBy('loan_date', 'desc')->get();

        $filename = 'laporan_peminjaman_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($loans) {
            $file = fopen('php://output', 'w');

            // Add BOM for UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // Header
            fputcsv($file, [
                'No',
                'No. Transaksi',
                'Peminjam',
                'NIK',
                'Kendaraan',
                'Nomor Polisi',
                'Tanggal Pinjam',
                'Tanggal Kembali',
                'Tujuan',
                'Status',
                'Cabang',
                'Tanggal Dibuat'
            ]);

            // Data
            foreach ($loans as $index => $loan) {
                fputcsv($file, [
                    $index + 1,
                    $loan->transaction_number,
                    $loan->borrower_name,
                    $loan->employee_id,
                    $loan->vehicle->vehicle_type ?? '-',
                    $loan->vehicle->license_plate ?? '-',
                    $loan->loan_date->format('d/m/Y'),
                    $loan->return_date->format('d/m/Y'),
                    $loan->purpose,
                    ucfirst($loan->status),
                    $loan->branch->name ?? '-',
                    $loan->created_at->format('d/m/Y H:i')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
