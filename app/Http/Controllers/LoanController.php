<?php

namespace App\Http\Controllers;

use App\Models\LoanRequest;
use App\Models\Vehicle;
use App\Models\Branch;
use App\Models\Approval;
use App\Events\VehicleBorrowed;
use App\Services\EmailNotificationService;
use App\Services\WhatsAppNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class LoanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = LoanRequest::with(['vehicle', 'branch', 'user']);

        // Filter based on user role - non-admin hanya lihat data cabang sendiri
        if (!$user->isAdmin() && !$user->isHolding()) {
            $query->where('branch_id', $user->branch_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by branch (hanya untuk admin/holding)
        if ($request->filled('branch_id') && ($user->isAdmin() || $user->isHolding())) {
            $query->where('branch_id', $request->branch_id);
        }

        // Filter by loan date range
        if ($request->filled('loan_date_from')) {
            $query->whereDate('loan_date', '>=', $request->loan_date_from);
        }
        if ($request->filled('loan_date_to')) {
            $query->whereDate('loan_date', '<=', $request->loan_date_to);
        }

        // Filter by return date range
        if ($request->filled('return_date_from')) {
            $query->whereDate('return_date', '>=', $request->return_date_from);
        }
        if ($request->filled('return_date_to')) {
            $query->whereDate('return_date', '<=', $request->return_date_to);
        }

        // Search by borrower name or vehicle
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('borrower_name', 'like', "%{$search}%")
                  ->orWhere('employee_id', 'like', "%{$search}%")
                  ->orWhereHas('vehicle', function($vq) use ($search) {
                      $vq->where('license_plate', 'like', "%{$search}%")
                        ->orWhere('brand', 'like', "%{$search}%")
                        ->orWhere('model', 'like', "%{$search}%");
                  });
            });
        }

        $loanRequests = $query->latest()->paginate(15)->withQueryString();

        // Get data for filter dropdowns
        $branches = [];
        if ($user->isAdmin() || $user->isHolding()) {
            $branches = \App\Models\Branch::orderBy('name')->get();
        }

        $statuses = [
            'pending' => 'Menunggu Approval',
            'approved' => 'Disetujui',
            'borrowed' => 'Dipinjam',
            'returned' => 'Dikembalikan',
            'rejected' => 'Ditolak',
            'cancelled' => 'Dibatalkan'
        ];

        return view('loans.index', compact('loanRequests', 'branches', 'statuses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = auth()->user();

        // Check if user has pending loan requests (awaiting approval)
        if (LoanRequest::userHasPendingLoan($user->id)) {
            $pendingLoans = LoanRequest::getUserPendingLoans($user->id);

            return view('loans.create-blocked', [
                'pending_loans' => $pendingLoans,
                'block_reason' => 'user_has_pending'
            ]);
        }

        // Check if user has unreturned vehicles
        if (LoanRequest::userHasUnreturnedVehicles($user->id)) {
            $userUnreturnedLoans = LoanRequest::getUserUnreturnedVehicles($user->id);

            return view('loans.create-blocked', [
                'unreturned_loans' => $userUnreturnedLoans,
                'block_reason' => 'user_has_unreturned'
            ]);
        }

        // Check for overdue vehicles in user's branch
        $overdueVehicles = LoanRequest::getOverdueVehiclesInBranch($user->branch_id);

        // Get all active branches for filter
        $branches = Branch::where('is_active', true)->orderBy('name')->get();

        // Get available vehicles for user's branch (default)
        $vehicles = Vehicle::available()
            ->where('branch_id', $user->branch_id)
            ->get();

        return view('loans.create', compact('vehicles', 'branches', 'overdueVehicles'));
    }

    /**
     * Get vehicles by branch for AJAX request
     */
    public function getVehiclesByBranch(Request $request)
    {
        $branchId = $request->get('branch_id');

        if (!$branchId) {
            return response()->json(['vehicles' => []]);
        }

        $vehicles = Vehicle::available()
            ->where('branch_id', $branchId)
            ->select('id', 'vehicle_type', 'license_plate', 'color')
            ->get();

        return response()->json(['vehicles' => $vehicles]);
    }

    /**
     * Get last KM after return for a vehicle
     */
    public function getVehicleLastKm(Request $request)
    {
        $vehicleId = $request->get('vehicle_id');

        if (!$vehicleId) {
            return response()->json(['last_km' => null]);
        }
        // Use master vehicles current_km for autofill
        $vehicle = \App\Models\Vehicle::find($vehicleId);
        $currentKm = $vehicle?->current_km ?? 0;

        return response()->json(['last_km' => $currentKm]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        // Block if user has pending loan request (awaiting approval)
        if (LoanRequest::userHasPendingLoan($user->id)) {
            return back()->withErrors([
                'user_validation' => 'Anda memiliki permintaan peminjaman yang belum disetujui. Tunggu persetujuan atau batalkan permintaan tersebut sebelum mengajukan peminjaman baru.'
            ])->withInput();
        }

        // Check if user has unreturned vehicles
        if (LoanRequest::userHasUnreturnedVehicles($user->id)) {
            return back()->withErrors([
                'user_validation' => 'Anda masih memiliki kendaraan yang belum dikembalikan. Harap kembalikan kendaraan terlebih dahulu sebelum mengajukan peminjaman baru.'
            ])->withInput();
        }

        $request->validate([
            'borrower_name' => 'required|string|max:255',
            'employee_id' => 'required|string|max:20',
            'phone' => 'required|string|max:20',
            'category' => 'required|in:test_drive,operasional',
            'purpose' => 'required|string',
            'loan_date_date' => 'required|date_format:d/m/Y',
            'loan_date_time' => 'required|date_format:H:i',
            'return_date_date' => 'required|date_format:d/m/Y',
            'return_date_time' => 'required|date_format:H:i',
            'initial_km' => 'required|integer|min:0',
            'vehicle_id' => 'required|exists:vehicles,id',
            'branch_id' => 'required|exists:branches,id',
        ]);

        // Gabungkan tanggal & jam menjadi datetime
        $loanDate = \Carbon\Carbon::createFromFormat(
            'd/m/Y H:i',
            $request->loan_date_date . ' ' . $request->loan_date_time
        );
        $returnDate = \Carbon\Carbon::createFromFormat(
            'd/m/Y H:i',
            $request->return_date_date . ' ' . $request->return_date_time
        );

        if ($loanDate->lt(now())) {
            return back()->withErrors([
                'loan_date' => 'Tanggal peminjaman tidak boleh lebih kecil dari waktu saat ini.',
            ])->withInput();
        }

        if ($returnDate->lt($loanDate)) {
            return back()->withErrors([
                'return_date' => 'Tanggal pengembalian harus sama atau setelah tanggal peminjaman.',
            ])->withInput();
        }

        // Check if vehicle is available
        $vehicle = Vehicle::findOrFail($request->vehicle_id);
        if (!$vehicle->isAvailable()) {
            return back()->withErrors(['vehicle_id' => 'Kendaraan tidak tersedia.']);
        }

        // Generate transaction number
        $transactionNumber = LoanRequest::generateTransactionNumber();

        // Use database transaction to ensure data consistency
        try {
            DB::beginTransaction();

            // Create loan request
            $loanRequest = LoanRequest::create([
                'transaction_number' => $transactionNumber,
                'borrower_name' => $request->borrower_name,
                'employee_id' => $request->employee_id,
                'phone' => $request->phone,
                'category' => $request->category,
                'purpose' => $request->purpose,
                'loan_date' => $loanDate,
                'return_date' => $returnDate,
                'initial_km' => $request->initial_km,
                'vehicle_id' => $request->vehicle_id,
                'branch_id' => $request->branch_id,
                'user_id' => auth()->id(),
                'status' => 'pending',
            ]);

            // Create initial approval record for branch manager
            Approval::create([
                'loan_request_id' => $loanRequest->id,
                'approval_type' => 'loan',
                'approval_level' => 'branch_manager',
                'approver_id' => null, // Will be filled when branch manager approves
                'status' => 'pending',
                'notes' => null,
                'approved_at' => null
            ]);

            Log::info('Loan request and approval record created successfully for ID: ' . $loanRequest->id);

            DB::commit();

            // Send notifications
            try {
                // Send email notification
                $emailService = new EmailNotificationService();
                $emailService->sendLoanRequestNotification($loanRequest);

                // Send WhatsApp notification
                $whatsappService = new WhatsAppNotificationService();
                $whatsappService->sendLoanRequestNotification($loanRequest);
            } catch (\Exception $e) {
                Log::error('Failed to send notifications: ' . $e->getMessage());
                // Don't fail the request if notifications fail
            }

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Failed to create loan request: ' . $e->getMessage());
            Log::error('Exception details: ' . $e->getTraceAsString());

            return back()->withErrors(['error' => 'Terjadi kesalahan saat membuat peminjaman. Silakan coba lagi.'])
                        ->withInput();
        }

        return redirect()->route('loans.show', $loanRequest)
            ->with('success', 'Peminjaman berhasil dibuat dengan nomor transaksi: ' . $transactionNumber);
    }

    /**
     * Display the specified resource.
     */
    public function show(LoanRequest $loan)
    {
        // Eager load return and its photos to support displaying return photos on detail page
        $loan->load([
            'vehicle',
            'branch',
            'user',
            'vehiclePhotos',
            'approvals.approver',
            'loanReturn.vehiclePhotos',
        ]);

        return view('loans.show', compact('loan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(LoanRequest $loan)
    {
        // Only allow editing if status is pending
        if ($loan->status !== 'pending') {
            return redirect()->route('loans.show', $loan)
                ->with('error', 'Peminjaman tidak dapat diedit.');
        }

        // Get all active branches for filter
        $branches = Branch::where('is_active', true)->orderBy('name')->get();

        // Get available vehicles for loan's branch
        $vehicles = Vehicle::available()
            ->where('branch_id', $loan->branch_id)
            ->get();

        return view('loans.edit', compact('loan', 'vehicles', 'branches'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, LoanRequest $loan)
    {
        // Basic implementation - will be expanded later
        return redirect()->route('loans.show', $loan)->with('success', 'Peminjaman berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LoanRequest $loan)
    {
        // Only allow deletion if status is pending
        if ($loan->status !== 'pending') {
            return redirect()->route('loans.index')
                ->with('error', 'Peminjaman tidak dapat dihapus.');
        }

        $loan->delete();

        return redirect()->route('loans.index')->with('success', 'Peminjaman berhasil dihapus.');
    }

    /**
     * Handle vehicle return
     */
    public function return(Request $request, LoanRequest $loan)
    {
        // Basic implementation - will be expanded later
        return redirect()->route('loans.show', $loan)->with('success', 'Kendaraan berhasil dikembalikan.');
    }

    /**
     * Print loan form
     */
    public function print(LoanRequest $loan)
    {
        // Allow printing for pending (Menunggu Approval) and approved (Disetujui) status only
        $allowedStatuses = ['pending', 'approved'];

        if (!in_array($loan->status, $allowedStatuses)) {
            $statusMessages = [
                'rejected' => 'Form tidak dapat dicetak karena peminjaman ditolak.',
                'borrowed' => 'Form tidak dapat dicetak karena kendaraan sedang dipinjam.',
                'returned' => 'Form tidak dapat dicetak karena peminjaman sudah selesai.',
                'cancelled' => 'Form tidak dapat dicetak karena peminjaman dibatalkan.'
            ];

            $message = $statusMessages[$loan->status] ?? 'Form hanya dapat dicetak untuk peminjaman yang menunggu approval atau sudah disetujui.';

            return redirect()->route('loans.show', $loan)
                ->with('error', $message);
        }

        $loan->load(['vehicle', 'branch', 'user']);

        $pdf = Pdf::loadView('loans.print', compact('loan'));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->stream('Form_Peminjaman_' . $loan->transaction_number . '.pdf');
    }
}
