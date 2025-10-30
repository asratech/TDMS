<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\LoanRequest;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Get statistics based on user role
        if ($user->isAdmin() || $user->isHolding()) {
            // Admin and Holding can see all data
            $availableVehicles = Vehicle::available()->count();
            $borrowedVehicles = Vehicle::where('status', 'borrowed')->count();
            $pendingApprovals = LoanRequest::where('status', 'pending')->count();
            $activeLoanRequests = LoanRequest::where('status', 'borrowed')->count();

            $recentLoanRequests = LoanRequest::with(['vehicle', 'branch', 'user'])
                ->latest()
                ->take(10)
                ->get();

            $branchStats = Branch::withCount([
                'loanRequests as active_loans' => function ($query) {
                    $query->where('status', 'borrowed');
                }
            ])->get();

        } else {
            // Branch users can only see their branch data
            $branchId = $user->branch_id;

            $availableVehicles = Vehicle::available()->where('branch_id', $branchId)->count();
            $borrowedVehicles = Vehicle::where('status', 'borrowed')->where('branch_id', $branchId)->count();
            $pendingApprovals = LoanRequest::where('status', 'pending')->where('branch_id', $branchId)->count();
            $activeLoanRequests = LoanRequest::where('status', 'borrowed')->where('branch_id', $branchId)->count();

            $recentLoanRequests = LoanRequest::with(['vehicle', 'branch', 'user'])
                ->where('branch_id', $branchId)
                ->latest()
                ->take(10)
                ->get();

            $branchStats = collect(); // Empty for branch users
        }

        // Additional stats for Sneat dashboard
        $totalLoans = LoanRequest::count();
        $totalVehicles = Vehicle::count();
        $activeUsers = User::where('is_active', true)->count();

        // Monthly statistics
        $thisMonthLoans = LoanRequest::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();

        $lastMonthLoans = LoanRequest::whereMonth('created_at', Carbon::now()->subMonth()->month)
            ->whereYear('created_at', Carbon::now()->subMonth()->year)
            ->count();

        // Recent loans for dashboard
        $recentLoans = LoanRequest::with(['vehicle', 'user'])
            ->latest()
            ->limit(5)
            ->get();

        // Kendaraan yang dipinjam namun belum dikembalikan (per cabang sesuai user)
        if ($user->isAdmin() || $user->isHolding()) {
            // Admin and Holding can see all branches
            $borrowedNotReturnedVehicles = LoanRequest::with(['vehicle', 'branch', 'user'])
                ->where('status', 'borrowed')
                ->orderBy('loan_date', 'asc')
                ->get();
        } else {
            // Branch users can only see their branch data
            $borrowedNotReturnedVehicles = LoanRequest::with(['vehicle', 'branch', 'user'])
                ->where('status', 'borrowed')
                ->where('branch_id', $user->branch_id)
                ->orderBy('loan_date', 'asc')
                ->get();
        }

        // Mock recent activities
        $recentActivities = collect([
            (object) [
                'user' => $user,
                'action' => 'Login',
                'description' => 'User login ke sistem',
                'created_at' => Carbon::now()
            ]
        ]);

        return view('dashboard', compact(
            'availableVehicles',
            'borrowedVehicles',
            'pendingApprovals',
            'activeLoanRequests',
            'recentLoanRequests',
            'branchStats',
            'totalLoans',
            'totalVehicles',
            'activeUsers',
            'thisMonthLoans',
            'lastMonthLoans',
            'recentLoans',
            'recentActivities',
            'borrowedNotReturnedVehicles'
        ));
    }
}
