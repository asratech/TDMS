<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LoanRequest;
use App\Models\Branch;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class LoanApprovalController extends Controller
{
    public function index(Request $request)
    {
        $query = LoanRequest::with(['vehicle', 'user', 'branch', 'approver']);

        // Filter by approval status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            // Default to pending approvals
            $query->where('status', 'pending');
        }

        // Filter by branch
        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('loan_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('loan_date', '<=', $request->date_to);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('loan_number', 'like', "%{$search}%")
                  ->orWhere('purpose', 'like', "%{$search}%")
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

        $loans = $query->orderBy('created_at', 'desc')->paginate(20);
        $branches = Branch::where('is_active', true)->get();

        // Get statistics
        $statistics = $this->getStatistics($request);

        return view('admin.loan-approvals.index', compact('loans', 'branches', 'statistics'));
    }

    public function show(LoanRequest $loanRequest)
    {
        $loanRequest->load(['vehicle', 'user', 'branch', 'approver']);
        return view('admin.loan-approvals.show', compact('loanRequest'));
    }

    public function approve(Request $request, LoanRequest $loanRequest)
    {
        $request->validate([
            'approval_notes' => 'nullable|string|max:500'
        ]);

        // Check if loan is still pending
        if ($loanRequest->status !== 'pending') {
            return redirect()->back()
                           ->with('error', 'Peminjaman ini sudah diproses sebelumnya.');
        }

        // Check vehicle availability
        if ($loanRequest->vehicle->status !== 'available') {
            return redirect()->back()
                           ->with('error', 'Kendaraan tidak tersedia untuk dipinjam.');
        }

        // Update loan request
        $loanRequest->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'approval_notes' => $request->approval_notes
        ]);

        // Update vehicle status
        $loanRequest->vehicle->update([
            'status' => 'borrowed'
        ]);

        return redirect()->back()
                       ->with('success', "Peminjaman {$loanRequest->loan_number} berhasil disetujui.");
    }

    public function reject(Request $request, LoanRequest $loanRequest)
    {
        $request->validate([
            'approval_notes' => 'required|string|max:500'
        ]);

        // Check if loan is still pending
        if ($loanRequest->status !== 'pending') {
            return redirect()->back()
                           ->with('error', 'Peminjaman ini sudah diproses sebelumnya.');
        }

        $loanRequest->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'approval_notes' => $request->approval_notes
        ]);

        return redirect()->back()
                       ->with('success', "Peminjaman {$loanRequest->loan_number} berhasil ditolak.");
    }

    public function bulkApprove(Request $request)
    {
        $request->validate([
            'loan_ids' => 'required|array|min:1',
            'loan_ids.*' => 'exists:loan_requests,id',
            'approval_notes' => 'nullable|string|max:500'
        ]);

        $loans = LoanRequest::with('vehicle')
                           ->whereIn('id', $request->loan_ids)
                           ->where('status', 'pending')
                           ->get();

        if ($loans->isEmpty()) {
            return redirect()->back()
                           ->with('error', 'Tidak ada peminjaman dengan status pending yang dipilih.');
        }

        $successCount = 0;
        $errors = [];

        foreach ($loans as $loan) {
            try {
                // Check vehicle availability
                if ($loan->vehicle->status !== 'available') {
                    $errors[] = "Kendaraan {$loan->vehicle->license_plate} tidak tersedia.";
                    continue;
                }

                $loan->update([
                    'status' => 'approved',
                    'approved_by' => auth()->id(),
                    'approved_at' => now(),
                    'approval_notes' => $request->approval_notes
                ]);

                $loan->vehicle->update([
                    'status' => 'borrowed'
                ]);

                $successCount++;
            } catch (\Exception $e) {
                $errors[] = "Gagal menyetujui peminjaman {$loan->loan_number}: " . $e->getMessage();
            }
        }

        $message = "{$successCount} peminjaman berhasil disetujui secara massal.";
        if (!empty($errors)) {
            $message .= " Namun ada " . count($errors) . " peminjaman yang gagal diproses.";
        }

        return redirect()->back()
                       ->with('success', $message);
    }

    public function bulkReject(Request $request)
    {
        $request->validate([
            'loan_ids' => 'required|array|min:1',
            'loan_ids.*' => 'exists:loan_requests,id',
            'approval_notes' => 'required|string|max:500'
        ]);

        $loans = LoanRequest::whereIn('id', $request->loan_ids)
                           ->where('status', 'pending')
                           ->get();

        if ($loans->isEmpty()) {
            return redirect()->back()
                           ->with('error', 'Tidak ada peminjaman dengan status pending yang dipilih.');
        }

        $successCount = 0;
        foreach ($loans as $loan) {
            try {
                $loan->update([
                    'status' => 'rejected',
                    'approved_by' => auth()->id(),
                    'approved_at' => now(),
                    'approval_notes' => $request->approval_notes
                ]);
                $successCount++;
            } catch (\Exception $e) {
                // Log error but continue
            }
        }

        return redirect()->back()
                       ->with('success', "{$successCount} peminjaman berhasil ditolak secara massal.");
    }

    private function getStatistics($request)
    {
        $query = LoanRequest::query();

        // Apply same filters as main query
        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('loan_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('loan_date', '<=', $request->date_to);
        }

        // Role-based filtering
        $user = auth()->user();
        if (!$user->isAdmin() && !$user->isHolding()) {
            $query->where('branch_id', $user->branch_id);
        }

        return [
            'pending' => $query->where('status', 'pending')->count(),
            'approved' => $query->where('status', 'approved')->count(),
            'rejected' => $query->where('status', 'rejected')->count(),
            'active' => $query->where('status', 'active')->count(),
            'returned' => $query->where('status', 'returned')->count(),
        ];
    }
}
