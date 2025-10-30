<?php

namespace App\Http\Controllers;

use App\Models\VehicleMaintenance;
use App\Models\Vehicle;
use App\Models\Branch;
use App\Exports\MaintenanceReportExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class ReportMaintenanceController extends Controller
{
    public function index(Request $request)
    {
        $query = VehicleMaintenance::with(['vehicle', 'user', 'completedBy', 'branch']);

        // Apply filters
        if ($request->filled('branch_id')) {
            $query->whereHas('vehicle', function($q) use ($request) {
                $q->where('branch_id', $request->branch_id);
            });
        }

        if ($request->filled('vehicle_id')) {
            $query->where('vehicle_id', $request->vehicle_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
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
                  ->orWhereHas('vehicle', function($vehicleQuery) use ($search) {
                      $vehicleQuery->where('license_plate', 'like', "%{$search}%");
                  });
            });
        }

        // Role-based filtering
        $user = auth()->user();
        if (!$user->isAdmin() && !$user->isHolding()) {
            $query->whereHas('vehicle', function($q) use ($user) {
                $q->where('branch_id', $user->branch_id);
            });
        }

        $maintenances = $query->orderBy('scheduled_date', 'desc')->paginate(20);

        // Get filter options
        $branches = Branch::where('is_active', true)->get();
        $vehicles = Vehicle::where('is_active', true)->get();

        // Get statistics
        $statistics = $this->getStatistics($request);

        return view('reports.maintenance.index', compact(
            'maintenances',
            'branches',
            'vehicles',
            'statistics'
        ));
    }

    public function export(Request $request)
    {
        $filename = 'maintenance_report_' . now()->format('Y-m-d_H-i-s') . '.xlsx';

        return Excel::download(new MaintenanceReportExport($request->all()), $filename);
    }

    private function getStatistics($request)
    {
        $query = VehicleMaintenance::with(['vehicle']);

        // Apply same filters as main query
        if ($request->filled('branch_id')) {
            $query->whereHas('vehicle', function($q) use ($request) {
                $q->where('branch_id', $request->branch_id);
            });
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

        // Role-based filtering
        $user = auth()->user();
        if (!$user->isAdmin() && !$user->isHolding()) {
            $query->whereHas('vehicle', function($q) use ($user) {
                $q->where('branch_id', $user->branch_id);
            });
        }

        $total = $query->count();
        $scheduled = $query->where('status', 'scheduled')->count();
        $inProgress = $query->where('status', 'in_progress')->count();
        $completed = $query->where('status', 'completed')->count();
        $cancelled = $query->where('status', 'cancelled')->count();

        $totalCost = $query->where('status', 'completed')->sum('actual_cost') ?? 0;
        $averageCost = $completed > 0 ? $totalCost / $completed : 0;

        // Overdue maintenances
        $overdue = VehicleMaintenance::where('scheduled_date', '<', now())
                                   ->where('status', 'scheduled')
                                   ->count();

        return [
            'total' => $total,
            'scheduled' => $scheduled,
            'in_progress' => $inProgress,
            'completed' => $completed,
            'cancelled' => $cancelled,
            'overdue' => $overdue,
            'total_cost' => $totalCost,
            'average_cost' => $averageCost
        ];
    }
}
