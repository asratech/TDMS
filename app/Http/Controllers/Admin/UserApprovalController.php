<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Branch;
use Illuminate\Http\Request;

class UserApprovalController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with(['branch', 'approver']);

        // Filter by approval status
        if ($request->filled('status')) {
            $query->where('approval_status', $request->status);
        } else {
            // Default to pending users
            $query->where('approval_status', 'pending');
        }

        // Filter by branch
        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('employee_id', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(20);
        $branches = Branch::where('is_active', true)->get();

        // Get statistics
        $statistics = [
            'pending' => User::where('approval_status', 'pending')->count(),
            'approved' => User::where('approval_status', 'approved')->count(),
            'rejected' => User::where('approval_status', 'rejected')->count(),
        ];

        return view('admin.user-approvals.index', compact('users', 'branches', 'statistics'));
    }

    public function show(User $user)
    {
        $user->load(['branch', 'approver']);
        return view('admin.user-approvals.show', compact('user'));
    }

    public function approve(Request $request, User $user)
    {
        $request->validate([
            'approval_notes' => 'nullable|string|max:500'
        ]);

        $user->update([
            'approval_status' => 'approved',
            'is_active' => true,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'approval_notes' => $request->approval_notes
        ]);

        return redirect()->back()
                       ->with('success', "User {$user->name} berhasil disetujui dan diaktifkan.");
    }

    public function reject(Request $request, User $user)
    {
        $request->validate([
            'approval_notes' => 'required|string|max:500'
        ]);

        $user->update([
            'approval_status' => 'rejected',
            'is_active' => false,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'approval_notes' => $request->approval_notes
        ]);

        return redirect()->back()
                       ->with('success', "User {$user->name} berhasil ditolak.");
    }

    public function bulkApprove(Request $request)
    {
        $request->validate([
            'user_ids' => 'required|array|min:1',
            'user_ids.*' => 'exists:users,id',
            'approval_notes' => 'nullable|string|max:500'
        ], [
            'user_ids.required' => 'Pilih minimal satu user untuk disetujui.',
            'user_ids.min' => 'Pilih minimal satu user untuk disetujui.',
        ]);

        $users = User::whereIn('id', $request->user_ids)
                    ->where('approval_status', 'pending')
                    ->get();

        if ($users->isEmpty()) {
            return redirect()->back()
                           ->with('error', 'Tidak ada user dengan status pending yang dipilih.');
        }

        $successCount = 0;
        $errors = [];

        foreach ($users as $user) {
            try {
                $user->update([
                    'approval_status' => 'approved',
                    'is_active' => true,
                    'approved_by' => auth()->id(),
                    'approved_at' => now(),
                    'approval_notes' => $request->approval_notes
                ]);
                $successCount++;
            } catch (\Exception $e) {
                $errors[] = "Gagal menyetujui user {$user->name}: " . $e->getMessage();
            }
        }

        $message = "{$successCount} user berhasil disetujui secara massal.";
        if (!empty($errors)) {
            $message .= " Namun ada " . count($errors) . " user yang gagal diproses.";
        }

        return redirect()->back()
                       ->with('success', $message);
    }

    public function bulkReject(Request $request)
    {
        $request->validate([
            'user_ids' => 'required|array|min:1',
            'user_ids.*' => 'exists:users,id',
            'approval_notes' => 'required|string|max:500'
        ], [
            'user_ids.required' => 'Pilih minimal satu user untuk ditolak.',
            'user_ids.min' => 'Pilih minimal satu user untuk ditolak.',
            'approval_notes.required' => 'Alasan penolakan wajib diisi.',
        ]);

        $users = User::whereIn('id', $request->user_ids)
                    ->where('approval_status', 'pending')
                    ->get();

        if ($users->isEmpty()) {
            return redirect()->back()
                           ->with('error', 'Tidak ada user dengan status pending yang dipilih.');
        }

        $successCount = 0;
        $errors = [];

        foreach ($users as $user) {
            try {
                $user->update([
                    'approval_status' => 'rejected',
                    'is_active' => false,
                    'approved_by' => auth()->id(),
                    'approved_at' => now(),
                    'approval_notes' => $request->approval_notes
                ]);
                $successCount++;
            } catch (\Exception $e) {
                $errors[] = "Gagal menolak user {$user->name}: " . $e->getMessage();
            }
        }

        $message = "{$successCount} user berhasil ditolak secara massal.";
        if (!empty($errors)) {
            $message .= " Namun ada " . count($errors) . " user yang gagal diproses.";
        }

        return redirect()->back()
                       ->with('success', $message);
    }
}
