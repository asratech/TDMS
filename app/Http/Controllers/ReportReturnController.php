<?php

namespace App\Http\Controllers;

use App\Models\LoanRequest;
use App\Models\Vehicle;
use App\Models\Branch;
use App\Models\User;
use App\Exports\ReturnReportExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class ReportReturnController extends Controller
{
    public function index(Request $request)
    {
        $query = LoanRequest::with(['vehicle', 'user', 'branch', 'approver'])
                           ->where('status', 'returned');

        // Apply filters
        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        if ($request->filled('vehicle_id')) {
            $query->where('vehicle_id', $request->vehicle_id);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('vehicle_condition')) {
            $query->where('vehicle_condition', $request->vehicle_condition);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('actual_return_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('actual_return_date', '<=', $request->date_to);
        }

        if ($request->filled('loan_date_from')) {
            $query->whereDate('loan_date', '>=', $request->loan_date_from);
        }

        if ($request->filled('loan_date_to')) {
            $query->whereDate('loan_date', '<=', $request->loan_date_to);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('loan_number', 'like', "%{$search}%")
                  ->orWhere('purpose', 'like', "%{$search}%")
                  ->orWhere('return_notes', 'like', "%{$search}%")
                  ->orWhereHas('vehicle', function($vehicleQuery) use ($search) {
                      $vehicleQuery->where('license_plate', 'like', "%{$search}%");
                  })
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Role-based filtering
        $user = auth()->user();
        if (!$user->isAdmin() && !$user->isHolding()) {
            $query->where('branch_id', $user->branch_id);
        }

        $returns = $query->orderBy('actual_return_date', 'desc')->paginate(20);

        // Get filter options
        $branches = Branch::where('is_active', true)->get();
        $vehicles = Vehicle::where('is_active', true)->get();
        $users = User::where('is_active', true)->get();

        // Get statistics
        $statistics = $this->getStatistics($request);

        return view('reports.returns.index', compact(
            'returns',
            'branches',
            'vehicles',
            'users',
            'statistics'
        ));
    }

    public function export(Request $request)
    {
        $filename = 'return_report_' . now()->format('Y-m-d_H-i-s') . '.xlsx';

        return Excel::download(new ReturnReportExport($request->all()), $filename);
    }

    private function getStatistics($request)
    {
        $query = LoanRequest::where('status', 'returned');

        // Apply same filters as main query
        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        if ($request->filled('vehicle_id')) {
            $query->where('vehicle_id', $request->vehicle_id);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('actual_return_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('actual_return_date', '<=', $request->date_to);
        }

        // Role-based filtering
        $user = auth()->user();
        if (!$user->isAdmin() && !$user->isHolding()) {
            $query->where('branch_id', $user->branch_id);
        }

        $total = $query->count();
        $onTime = $query->whereRaw('actual_return_date <= return_date')->count();
        $late = $query->whereRaw('actual_return_date > return_date')->count();

        $goodCondition = $query->where('vehicle_condition', 'good')->count();
        $damagedCondition = $query->where('vehicle_condition', 'damaged')->count();
        $needsRepair = $query->where('vehicle_condition', 'needs_repair')->count();

        // Calculate average loan duration
        $avgDuration = $query->selectRaw('AVG(DATEDIFF(actual_return_date, loan_date)) as avg_duration')
                           ->value('avg_duration') ?? 0;

        // Total distance traveled
        $totalDistance = $query->sum('distance_traveled') ?? 0;

        return [
            'total' => $total,
            'on_time' => $onTime,
            'late' => $late,
            'good_condition' => $goodCondition,
            'damaged_condition' => $damagedCondition,
            'needs_repair' => $needsRepair,
            'avg_duration' => round($avgDuration, 1),
            'total_distance' => $totalDistance
        ];
    }
}
