@extends('layouts.sneat')

@section('title', 'Detail Peminjaman - ' . $loanRequest->loan_number)

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold py-3 mb-0">
            <span class="text-muted fw-light">Admin / Persetujuan Peminjaman /</span> Detail Peminjaman
        </h4>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.loan-approvals.index') }}" class="btn btn-outline-secondary">
                <i class="bx bx-arrow-back me-2"></i>
                Kembali
            </a>
            @if($loanRequest->status === 'pending')
                <button type="button" class="btn btn-success" onclick="approveLoan({{ $loanRequest->id }}, '{{ $loanRequest->loan_number }}')">
                    <i class="bx bx-check me-2"></i>
                    Setujui
                </button>
                <button type="button" class="btn btn-danger" onclick="rejectLoan({{ $loanRequest->id }}, '{{ $loanRequest->loan_number }}')">
                    <i class="bx bx-x me-2"></i>
                    Tolak
                </button>
            @endif
        </div>
    </div>

    {{-- Alert Messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        {{-- Loan Information Card --}}
        <div class="col-md-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-car me-2"></i>
                        Informasi Peminjaman
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Nomor Peminjaman</label>
                            <p class="mb-0 fw-bold">{{ $loanRequest->loan_number }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Status</label>
                            <div>
                                @switch($loanRequest->status)
                                    @case('pending')
                                        <span class="badge bg-warning fs-6">Menunggu Persetujuan</span>
                                        @break
                                    @case('approved')
                                        <span class="badge bg-success fs-6">Disetujui</span>
                                        @break
                                    @case('rejected')
                                        <span class="badge bg-danger fs-6">Ditolak</span>
                                        @break
                                    @case('active')
                                        <span class="badge bg-primary fs-6">Sedang Dipinjam</span>
                                        @break
                                    @case('returned')
                                        <span class="badge bg-info fs-6">Dikembalikan</span>
                                        @break
                                @endswitch
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Kendaraan</label>
                            <p class="mb-0">
                                <strong>{{ $loanRequest->vehicle->license_plate }}</strong><br>
                                <small class="text-muted">{{ $loanRequest->vehicle->vehicle_type }} - {{ $loanRequest->vehicle->color }}</small>
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Peminjam</label>
                            <p class="mb-0">
                                <strong>{{ $loanRequest->user->name }}</strong><br>
                                <small class="text-muted">{{ $loanRequest->user->email }}</small>
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Cabang</label>
                            <p class="mb-0">
                                <span class="badge bg-info">{{ $loanRequest->branch->name }}</span>
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Tujuan Peminjaman</label>
                            <p class="mb-0">{{ $loanRequest->purpose }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Tanggal Pinjam</label>
                            <p class="mb-0">{{ $loanRequest->loan_date->format('d/m/Y') }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Tanggal Kembali</label>
                            <p class="mb-0">{{ $loanRequest->return_date->format('d/m/Y') }}</p>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label text-muted">Durasi Peminjaman</label>
                            <p class="mb-0">
                                <span class="badge bg-primary">{{ $loanRequest->loan_date->diffInDays($loanRequest->return_date) + 1 }} hari</span>
                            </p>
                        </div>
                        @if($loanRequest->notes)
                            <div class="col-md-12 mb-3">
                                <label class="form-label text-muted">Catatan Peminjam</label>
                                <div class="alert alert-light p-2 mb-0">
                                    <small>{{ $loanRequest->notes }}</small>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Status & Timeline Card --}}
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-time me-2"></i>
                        Status & Timeline
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label text-muted">Tanggal Pengajuan</label>
                        <p class="mb-0">{{ $loanRequest->created_at->format('d/m/Y H:i') }}</p>
                        <small class="text-muted">{{ $loanRequest->created_at->diffForHumans() }}</small>
                    </div>

                    @if($loanRequest->approved_at)
                        <div class="mb-3">
                            <label class="form-label text-muted">Tanggal {{ $loanRequest->status === 'approved' || $loanRequest->status === 'active' || $loanRequest->status === 'returned' ? 'Disetujui' : 'Ditolak' }}</label>
                            <p class="mb-0">{{ $loanRequest->approved_at->format('d/m/Y H:i') }}</p>
                            <small class="text-muted">{{ $loanRequest->approved_at->diffForHumans() }}</small>
                        </div>

                        @if($loanRequest->approver)
                            <div class="mb-3">
                                <label class="form-label text-muted">{{ $loanRequest->status === 'approved' || $loanRequest->status === 'active' || $loanRequest->status === 'returned' ? 'Disetujui' : 'Ditolak' }} Oleh</label>
                                <p class="mb-0">{{ $loanRequest->approver->name }}</p>
                                <small class="text-muted">{{ $loanRequest->approver->email }}</small>
                            </div>
                        @endif
                    @endif

                    @if($loanRequest->approval_notes)
                        <div class="mb-3">
                            <label class="form-label text-muted">Catatan Approval</label>
                            <div class="alert alert-info p-2 mb-0">
                                <small>{{ $loanRequest->approval_notes }}</small>
                            </div>
                        </div>
                    @endif

                    {{-- Vehicle Status --}}
                    <hr>
                    <div class="mb-3">
                        <label class="form-label text-muted">Status Kendaraan</label>
                        <div>
                            @switch($loanRequest->vehicle->status)
                                @case('available')
                                    <span class="badge bg-success">Tersedia</span>
                                    @break
                                @case('borrowed')
                                    <span class="badge bg-warning">Dipinjam</span>
                                    @break
                                @case('maintenance')
                                    <span class="badge bg-danger">Maintenance</span>
                                    @break
                            @endswitch
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Activity Timeline --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-history me-2"></i>
                        Riwayat Aktivitas
                    </h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-point timeline-point-primary"></div>
                            <div class="timeline-event">
                                <div class="timeline-header mb-1">
                                    <h6 class="mb-0">Pengajuan Peminjaman</h6>
                                    <small class="text-muted">{{ $loanRequest->created_at->format('d/m/Y H:i') }}</small>
                                </div>
                                <p class="mb-0">Peminjaman diajukan oleh {{ $loanRequest->user->name }}</p>
                            </div>
                        </div>

                        @if($loanRequest->approved_at)
                            <div class="timeline-item">
                                <div class="timeline-point {{ in_array($loanRequest->status, ['approved', 'active', 'returned']) ? 'timeline-point-success' : 'timeline-point-danger' }}"></div>
                                <div class="timeline-event">
                                    <div class="timeline-header mb-1">
                                        <h6 class="mb-0">{{ in_array($loanRequest->status, ['approved', 'active', 'returned']) ? 'Peminjaman Disetujui' : 'Peminjaman Ditolak' }}</h6>
                                        <small class="text-muted">{{ $loanRequest->approved_at->format('d/m/Y H:i') }}</small>
                                    </div>
                                    <p class="mb-0">
                                        {{ in_array($loanRequest->status, ['approved', 'active', 'returned']) ? 'Disetujui' : 'Ditolak' }} oleh {{ $loanRequest->approver->name ?? 'Admin' }}
                                        @if($loanRequest->approval_notes)
                                            <br><small class="text-muted">Catatan: {{ $loanRequest->approval_notes }}</small>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        @endif

                        @if($loanRequest->status === 'active')
                            <div class="timeline-item">
                                <div class="timeline-point timeline-point-warning"></div>
                                <div class="timeline-event">
                                    <div class="timeline-header mb-1">
                                        <h6 class="mb-0">Kendaraan Sedang Dipinjam</h6>
                                        <small class="text-muted">{{ $loanRequest->loan_date->format('d/m/Y') }}</small>
                                    </div>
                                    <p class="mb-0">Kendaraan sedang digunakan oleh peminjam</p>
                                </div>
                            </div>
                        @endif

                        @if($loanRequest->status === 'returned')
                            <div class="timeline-item">
                                <div class="timeline-point timeline-point-info"></div>
                                <div class="timeline-event">
                                    <div class="timeline-header mb-1">
                                        <h6 class="mb-0">Kendaraan Dikembalikan</h6>
                                        <small class="text-muted">{{ $loanRequest->actual_return_date ? $loanRequest->actual_return_date->format('d/m/Y H:i') : '-' }}</small>
                                    </div>
                                    <p class="mb-0">Kendaraan telah dikembalikan oleh peminjam</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Include modals from index page --}}
@include('admin.loan-approvals.modals')

@push('styles')
<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline-item {
    position: relative;
    padding-bottom: 20px;
}

.timeline-item:not(:last-child)::before {
    content: '';
    position: absolute;
    left: -21px;
    top: 20px;
    height: calc(100% - 10px);
    width: 2px;
    background-color: #e7eaf3;
}

.timeline-point {
    position: absolute;
    left: -25px;
    top: 5px;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background-color: #696cff;
}

.timeline-point-primary {
    background-color: #696cff;
}

.timeline-point-success {
    background-color: #71dd37;
}

.timeline-point-danger {
    background-color: #ff3e1d;
}

.timeline-point-warning {
    background-color: #ffab00;
}

.timeline-point-info {
    background-color: #03c3ec;
}

.timeline-event {
    background-color: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    border-left: 3px solid #696cff;
}
</style>
@endpush

@push('scripts')
<script>
// Individual approve
function approveLoan(loanId, loanNumber) {
    document.getElementById('approveLoanNumber').textContent = loanNumber;
    document.getElementById('approveForm').action = `/admin/loan-approvals/${loanId}/approve`;
    new bootstrap.Modal(document.getElementById('approveModal')).show();
}

// Individual reject
function rejectLoan(loanId, loanNumber) {
    document.getElementById('rejectLoanNumber').textContent = loanNumber;
    document.getElementById('rejectForm').action = `/admin/loan-approvals/${loanId}/reject`;
    new bootstrap.Modal(document.getElementById('rejectModal')).show();
}
</script>
@endpush

@endsection
