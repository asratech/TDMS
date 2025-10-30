<?php

namespace App\Http\Controllers;

use App\Models\LoanRequest;
use App\Models\Approval;
use App\Events\VehicleBorrowed;
use App\Services\EmailNotificationService;
use App\Services\WhatsAppNotificationService;
use Illuminate\Http\Request;

class ApprovalController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Get loan requests that need approval based on user role
        $query = LoanRequest::with(['vehicle', 'branch', 'user', 'approvals.approver'])
            ->where('status', 'pending');

        // Filter based on user role and approval level
        if ($user->role === 'branch_manager') {
            // Branch manager only sees requests from their branch that haven't been approved by branch manager yet
            $query->where('branch_id', $user->branch_id)
                  ->whereDoesntHave('approvals', function($q) {
                      $q->where('approval_level', 'branch_manager')
                        ->where('status', 'approved');
                  });
        } elseif (in_array($user->role, ['ga', 'holding'])) {
            // GA/Holding sees requests that have been approved by branch manager but not by GA/Holding
            $query->whereHas('approvals', function($q) {
                      $q->where('approval_level', 'branch_manager')
                        ->where('status', 'approved');
                  })
                  ->whereDoesntHave('approvals', function($q) use ($user) {
                      $q->whereIn('approval_level', ['ga', 'holding'])
                        ->where('status', 'approved');
                  });
        }

        $pendingApprovals = $query->latest()->paginate(15);

        return view('approvals.index', compact('pendingApprovals'));
    }

    public function show(LoanRequest $approval)
    {
        $approval->load([
            'vehicle',
            'branch',
            'user',
            'vehiclePhotos',
            'approvals.approver'
        ]);

        return view('approvals.show', compact('approval'));
    }

    public function approve(Request $request, LoanRequest $loanRequest)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
            'notes' => 'nullable|string|max:500'
        ]);

        $user = auth()->user();
        $action = $request->action;
        $notes = $request->notes;

        // Determine approval level based on user role
        $approvalLevel = match($user->role) {
            'branch_manager' => 'branch_manager',
            'ga' => 'ga',
            'holding' => 'holding',
            default => null
        };

        if (!$approvalLevel) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk melakukan approval.');
        }

        // Check if user can approve this request
        if ($user->role === 'branch_manager' && $loanRequest->branch_id !== $user->branch_id) {
            return redirect()->back()->with('error', 'Anda hanya dapat approve peminjaman dari cabang Anda.');
        }

        // Find existing approval record or create new one
        $approval = Approval::where('loan_request_id', $loanRequest->id)
            ->where('approval_level', $approvalLevel)
            ->first();

        if ($approval) {
            // Update existing approval
            $approval->update([
                'approver_id' => $user->id,
                'status' => $action === 'approve' ? 'approved' : 'rejected',
                'notes' => $notes,
                'approved_at' => now()
            ]);
        } else {
            // Create new approval record
            Approval::create([
                'loan_request_id' => $loanRequest->id,
                'approval_type' => 'loan',
                'approval_level' => $approvalLevel,
                'approver_id' => $user->id,
                'status' => $action === 'approve' ? 'approved' : 'rejected',
                'notes' => $notes,
                'approved_at' => now()
            ]);
        }

        // Update loan request status if needed
        if ($action === 'reject') {
            $loanRequest->update(['status' => 'rejected']);
            $message = 'Peminjaman berhasil ditolak.';
        } else {
            // Check if all required approvals are complete
            $this->checkAndUpdateLoanStatus($loanRequest);
            $message = 'Peminjaman berhasil disetujui.';
        }

        // Send notifications
        try {
            // Send email notification
            $emailService = new EmailNotificationService();
            $emailService->sendApprovalNotification($loanRequest, $action, $user, $notes);

            // Send WhatsApp notification
            $whatsappService = new WhatsAppNotificationService();
            $whatsappService->sendApprovalNotification($loanRequest, $action, $user, $notes);
        } catch (\Exception $e) {
            \Log::error('Failed to send approval notifications: ' . $e->getMessage());
            // Don't fail the approval if notifications fail
        }

        return redirect()->route('approvals.index')->with('success', $message);
    }

    private function checkAndUpdateLoanStatus(LoanRequest $loanRequest)
    {
        // Check if branch manager has approved
        $branchManagerApproval = $loanRequest->approvals()
            ->where('approval_level', 'branch_manager')
            ->where('status', 'approved')
            ->exists();

        // If branch manager just approved, create GA/Holding approval record
        if ($branchManagerApproval) {
            $gaApprovalExists = $loanRequest->approvals()
                ->whereIn('approval_level', ['ga', 'holding'])
                ->exists();

            if (!$gaApprovalExists) {
                // Create approval record for GA/Holding level
                Approval::create([
                    'loan_request_id' => $loanRequest->id,
                    'approval_type' => 'loan',
                    'approval_level' => 'ga', // Default to GA, can be approved by GA or Holding
                    'approver_id' => null,
                    'status' => 'pending',
                    'notes' => null,
                    'approved_at' => null
                ]);
            }
        }

        // Check if GA or Holding has approved
        $finalApproval = $loanRequest->approvals()
            ->whereIn('approval_level', ['ga', 'holding'])
            ->where('status', 'approved')
            ->exists();

        // If both levels approved, mark as borrowed and update vehicle status
        if ($branchManagerApproval && $finalApproval) {
            $loanRequest->update([
                'status' => 'borrowed',
                'approved_at' => now(),
                'approved_by' => auth()->id()
            ]);

            // Update vehicle status to borrowed
            $loanRequest->vehicle->update(['status' => 'borrowed']);

            // Trigger event for notification creation
            event(new VehicleBorrowed($loanRequest));
        }
    }
}
