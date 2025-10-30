@extends('layouts.sneat')

@section('title', 'Approval Center - Peminjaman Test Drive')

@push('styles')
<style>
.approval-card {
    transition: all 0.3s ease;
    border-left: 4px solid #e9ecef;
}

.approval-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.approval-card.pending {
    border-left-color: #ffc107;
}

.approval-card.approved {
    border-left-color: #28a745;
}

.approval-card.rejected {
    border-left-color: #dc3545;
}

.approval-level {
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.approval-actions .btn {
    border-radius: 6px;
    font-weight: 500;
    padding: 0.375rem 0.75rem;
}

.vehicle-info {
    background: #f8f9fa;
    border-radius: 6px;
    padding: 0.5rem;
    margin-top: 0.5rem;
}

.borrower-info {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.borrower-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 600;
    font-size: 0.875rem;
}

.status-timeline {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-top: 0.5rem;
}

.timeline-step {
    display: flex;
    align-items: center;
    gap: 0.25rem;
    font-size: 0.75rem;
}

.timeline-step.completed {
    color: #28a745;
}

.timeline-step.current {
    color: #ffc107;
    font-weight: 600;
}

.timeline-step.pending {
    color: #6c757d;
}
</style>
@endpush

@section('content')
<!-- Header Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card bg-primary bg-gradient text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="text-white mb-1">
                            <i class="fas fa-clipboard-check me-2"></i>
                            Approval Center
                        </h4>
                        <p class="text-white-50 mb-0">
                            @if(auth()->user()->role === 'branch_manager')
                                Approval Level 1 - {{ auth()->user()->branch?->name ?? 'Cabang Tidak Diset' }}
                            @else
                                Approval Level 2 - Final Approval
                            @endif
                        </p>
                    </div>
                    <div class="text-end">
                        <div class="approval-level text-white mb-1">{{ ucfirst(auth()->user()->role) }}</div>
                        <span class="badge bg-white text-primary">{{ $pendingApprovals->total() }} Pending</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Alerts -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
<!-- Content Section -->
@if($pendingApprovals->count() > 0)
    <div class="row">
        @foreach($pendingApprovals as $loan)
            @php
                // Get approval status
                $branchApproval = $loan->approvals->where('approval_level', 'branch_manager')->first();
                $finalApproval = $loan->approvals->whereIn('approval_level', ['ga', 'holding'])->first();

                // Determine card status
                $cardStatus = 'pending';
                if ($branchApproval && $branchApproval->status === 'approved' && $finalApproval && $finalApproval->status === 'approved') {
                    $cardStatus = 'approved';
                } elseif (($branchApproval && $branchApproval->status === 'rejected') || ($finalApproval && $finalApproval->status === 'rejected')) {
                    $cardStatus = 'rejected';
                }

                // Check if current user can approve
                $canApprove = false;
                if (auth()->user()->role === 'branch_manager') {
                    $canApprove = !$branchApproval || $branchApproval->status === 'pending';
                } elseif (in_array(auth()->user()->role, ['ga', 'holding'])) {
                    $canApprove = $branchApproval && $branchApproval->status === 'approved' &&
                                 (!$finalApproval || $finalApproval->status === 'pending');
                }
            @endphp

            <div class="col-lg-6 col-xl-4 mb-4">
                <div class="card approval-card {{ $cardStatus }} h-100">
                    <div class="card-body">
                        <!-- Header -->
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h6 class="card-title mb-1">{{ $loan->transaction_number }}</h6>
                                <small class="text-muted">{{ $loan->created_at->format('d M Y, H:i') }}</small>
                            </div>
                            <div class="dropdown">
                                <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="{{ route('loans.show', $loan) }}">
                                        <i class="fas fa-eye me-2"></i> Detail
                                    </a>
                                    @if($canApprove)
                                        <div class="dropdown-divider"></div>
                                        <button type="button" class="dropdown-item text-success"
                                                data-bs-toggle="modal" data-bs-target="#approveModal{{ $loan->id }}">
                                            <i class="fas fa-check me-2"></i> Setujui
                                        </button>
                                        <button type="button" class="dropdown-item text-danger"
                                                data-bs-toggle="modal" data-bs-target="#rejectModal{{ $loan->id }}">
                                            <i class="fas fa-times me-2"></i> Tolak
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Borrower Info -->
                        <div class="borrower-info mb-3">
                            <div class="borrower-avatar">
                                {{ strtoupper(substr($loan->borrower_name, 0, 2)) }}
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $loan->borrower_name }}</div>
                                <small class="text-muted">{{ $loan->employee_id }}</small>
                            </div>
                        </div>

                        <!-- Vehicle & Branch Info -->
                        <div class="vehicle-info">
                            <div class="row g-2">
                                <div class="col-6">
                                    <small class="text-muted d-block">Kendaraan</small>
                                    <div class="fw-semibold">{{ $loan->vehicle?->vehicle_type ?? 'N/A' }}</div>
                                    <small class="text-muted">{{ $loan->vehicle?->license_plate ?? 'N/A' }}</small>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Cabang</small>
                                    <div class="fw-semibold">{{ $loan->branch?->name ?? 'N/A' }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Dates -->
                        <div class="row g-2 mt-2">
                            <div class="col-6">
                                <small class="text-muted d-block">Tanggal Pinjam</small>
                                <div class="fw-semibold">{{ $loan->loan_date->format('d M Y') }}</div>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block">Tanggal Kembali</small>
                                <div class="fw-semibold">{{ $loan->return_date->format('d M Y') }}</div>
                            </div>
                        </div>

                        <!-- Approval Timeline -->
                        <div class="status-timeline">
                            <div class="timeline-step {{ $branchApproval && $branchApproval->status === 'approved' ? 'completed' : (auth()->user()->role === 'branch_manager' ? 'current' : 'pending') }}">
                                <i class="fas fa-user-tie"></i>
                                <span>Branch Manager</span>
                            </div>
                            <i class="fas fa-arrow-right text-muted"></i>
                            <div class="timeline-step {{ $finalApproval && $finalApproval->status === 'approved' ? 'completed' : (in_array(auth()->user()->role, ['ga', 'holding']) && $branchApproval && $branchApproval->status === 'approved' ? 'current' : 'pending') }}">
                                <i class="fas fa-user-check"></i>
                                <span>GA/Holding</span>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        @if($canApprove)
                            <div class="approval-actions mt-3 d-grid gap-2">
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-success"
                                            data-bs-toggle="modal" data-bs-target="#approveModal{{ $loan->id }}">
                                        <i class="fas fa-check me-1"></i> Setujui
                                    </button>
                                    <button type="button" class="btn btn-outline-danger"
                                            data-bs-toggle="modal" data-bs-target="#rejectModal{{ $loan->id }}">
                                        <i class="fas fa-times me-1"></i> Tolak
                                    </button>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Approval Modals for this loan -->
            @if($canApprove)
                <!-- Approve Modal -->
                <div class="modal fade" id="approveModal{{ $loan->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">
                                    <i class="fas fa-check text-success me-2"></i>
                                    Setujui Peminjaman
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form action="{{ route('approvals.approve', $loan) }}" method="POST">
                                @csrf
                                <input type="hidden" name="action" value="approve">
                                <div class="modal-body">
                                    <div class="alert alert-info">
                                        <h6 class="mb-2">Detail Peminjaman:</h6>
                                        <ul class="mb-0">
                                            <li><strong>Nomor:</strong> {{ $loan->transaction_number }}</li>
                                            <li><strong>Peminjam:</strong> {{ $loan->borrower_name }} ({{ $loan->employee_id }})</li>
                                            <li><strong>Cabang:</strong> {{ $loan->branch?->name ?? 'Cabang Tidak Diset' }}</li>
                                            <li><strong>Kendaraan:</strong> {{ $loan->vehicle?->vehicle_type ?? 'N/A' }} - {{ $loan->vehicle?->license_plate ?? 'N/A' }}</li>
                                            <li><strong>Tanggal:</strong> {{ $loan->loan_date->format('d/m/Y') }} - {{ $loan->return_date->format('d/m/Y') }}</li>
                                            <li><strong>Tujuan:</strong> {{ $loan->purpose }}</li>
                                        </ul>
                                    </div>

                                    <div class="mb-3">
                                        <label for="approve_notes{{ $loan->id }}" class="form-label">Catatan Approval</label>
                                        <textarea class="form-control" id="approve_notes{{ $loan->id }}" name="notes" rows="3"
                                                  placeholder="Tambahkan catatan untuk approval ini..."></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-check me-1"></i> Setujui
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Reject Modal -->
                <div class="modal fade" id="rejectModal{{ $loan->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">
                                    <i class="fas fa-times text-danger me-2"></i>
                                    Tolak Peminjaman
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form action="{{ route('approvals.approve', $loan) }}" method="POST">
                                @csrf
                                <input type="hidden" name="action" value="reject">
                                <div class="modal-body">
                                    <div class="alert alert-warning">
                                        <h6 class="mb-2">Detail Peminjaman:</h6>
                                        <ul class="mb-0">
                                            <li><strong>Nomor:</strong> {{ $loan->transaction_number }}</li>
                                            <li><strong>Peminjam:</strong> {{ $loan->borrower_name }} ({{ $loan->employee_id }})</li>
                                            <li><strong>Cabang:</strong> {{ $loan->branch?->name ?? 'Cabang Tidak Diset' }}</li>
                                            <li><strong>Kendaraan:</strong> {{ $loan->vehicle?->vehicle_type ?? 'N/A' }} - {{ $loan->vehicle?->license_plate ?? 'N/A' }}</li>
                                            <li><strong>Tanggal:</strong> {{ $loan->loan_date->format('d/m/Y') }} - {{ $loan->return_date->format('d/m/Y') }}</li>
                                            <li><strong>Tujuan:</strong> {{ $loan->purpose }}</li>
                                        </ul>
                                    </div>

                                    <div class="mb-3">
                                        <label for="reject_reason{{ $loan->id }}" class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                                        <textarea class="form-control" id="reject_reason{{ $loan->id }}" name="reason" rows="3"
                                                  placeholder="Jelaskan alasan penolakan..." required></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-times me-1"></i> Tolak
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    </div>

    <!-- Pagination -->
    @if($pendingApprovals->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $pendingApprovals->links() }}
        </div>
    @endif
@else
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-clipboard-check fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">Tidak ada peminjaman yang perlu di-approve</h5>
                    <p class="text-muted">
                        @if(auth()->user()->role === 'branch_manager')
                            Semua peminjaman dari cabang Anda sudah di-approve atau tidak ada yang pending.
                        @else
                            Semua peminjaman sudah mendapat approval final atau tidak ada yang pending.
                        @endif
                    </p>
                    <a href="{{ route('loans.index') }}" class="btn btn-primary">
                        <i class="fas fa-car-side me-1"></i>
                        Lihat Daftar Peminjaman
                    </a>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection
