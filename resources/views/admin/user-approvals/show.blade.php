@extends('layouts.sneat')

@section('title', 'Detail User - ' . $user->name)

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold py-3 mb-0">
            <span class="text-muted fw-light">Admin / Persetujuan User /</span> Detail User
        </h4>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.user-approvals.index') }}" class="btn btn-outline-secondary">
                <i class="bx bx-arrow-back me-2"></i>
                Kembali
            </a>
            @if($user->approval_status === 'pending')
                <button type="button" class="btn btn-success" onclick="approveUser({{ $user->id }}, '{{ $user->name }}')">
                    <i class="bx bx-check me-2"></i>
                    Setujui
                </button>
                <button type="button" class="btn btn-danger" onclick="rejectUser({{ $user->id }}, '{{ $user->name }}')">
                    <i class="bx bx-x me-2"></i>
                    Tolak
                </button>
            @endif
        </div>
    </div>

    <div class="row">
        {{-- User Information Card --}}
        <div class="col-md-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-user me-2"></i>
                        Informasi User
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 text-center mb-4">
                            <div class="avatar avatar-xl mx-auto mb-3">
                                @if($user->avatar)
                                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" class="rounded-circle">
                                @else
                                    <span class="avatar-initial rounded-circle bg-label-primary" style="font-size: 2rem;">
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    </span>
                                @endif
                            </div>
                            <h5 class="mb-1">{{ $user->name }}</h5>
                            <small class="text-muted">{{ $user->employee_id }}</small>
                        </div>
                        <div class="col-md-9">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted">Nama Lengkap</label>
                                    <p class="mb-0">{{ $user->name }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted">ID Karyawan</label>
                                    <p class="mb-0">{{ $user->employee_id }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted">Email</label>
                                    <p class="mb-0">{{ $user->email }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted">Nomor Telepon</label>
                                    <p class="mb-0">{{ $user->phone ?: '-' }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted">Cabang</label>
                                    <p class="mb-0">
                                        <span class="badge bg-info">{{ $user->branch->name ?? '-' }}</span>
                                    </p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted">Role</label>
                                    <p class="mb-0">
                                        <span class="badge bg-primary">{{ ucfirst($user->role) }}</span>
                                    </p>
                                </div>
                            </div>
                        </div>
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
                        <label class="form-label text-muted">Status Persetujuan</label>
                        <div>
                            @switch($user->approval_status)
                                @case('pending')
                                    <span class="badge bg-warning fs-6">Menunggu Persetujuan</span>
                                    @break
                                @case('approved')
                                    <span class="badge bg-success fs-6">Disetujui</span>
                                    @break
                                @case('rejected')
                                    <span class="badge bg-danger fs-6">Ditolak</span>
                                    @break
                            @endswitch
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted">Status Aktif</label>
                        <div>
                            @if($user->is_active)
                                <span class="badge bg-success fs-6">Aktif</span>
                            @else
                                <span class="badge bg-secondary fs-6">Tidak Aktif</span>
                            @endif
                        </div>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <label class="form-label text-muted">Tanggal Registrasi</label>
                        <p class="mb-0">{{ $user->created_at->format('d/m/Y H:i') }}</p>
                        <small class="text-muted">{{ $user->created_at->diffForHumans() }}</small>
                    </div>

                    @if($user->approved_at)
                        <div class="mb-3">
                            <label class="form-label text-muted">Tanggal {{ $user->approval_status === 'approved' ? 'Disetujui' : 'Ditolak' }}</label>
                            <p class="mb-0">{{ $user->approved_at->format('d/m/Y H:i') }}</p>
                            <small class="text-muted">{{ $user->approved_at->diffForHumans() }}</small>
                        </div>

                        @if($user->approver)
                            <div class="mb-3">
                                <label class="form-label text-muted">{{ $user->approval_status === 'approved' ? 'Disetujui' : 'Ditolak' }} Oleh</label>
                                <p class="mb-0">{{ $user->approver->name }}</p>
                                <small class="text-muted">{{ $user->approver->email }}</small>
                            </div>
                        @endif
                    @endif

                    @if($user->approval_notes)
                        <div class="mb-3">
                            <label class="form-label text-muted">Catatan</label>
                            <div class="alert alert-info p-2 mb-0">
                                <small>{{ $user->approval_notes }}</small>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Activity History (if needed) --}}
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
                                    <h6 class="mb-0">Registrasi Akun</h6>
                                    <small class="text-muted">{{ $user->created_at->format('d/m/Y H:i') }}</small>
                                </div>
                                <p class="mb-0">User mendaftar dengan email {{ $user->email }}</p>
                            </div>
                        </div>

                        @if($user->approved_at)
                            <div class="timeline-item">
                                <div class="timeline-point {{ $user->approval_status === 'approved' ? 'timeline-point-success' : 'timeline-point-danger' }}"></div>
                                <div class="timeline-event">
                                    <div class="timeline-header mb-1">
                                        <h6 class="mb-0">{{ $user->approval_status === 'approved' ? 'Akun Disetujui' : 'Akun Ditolak' }}</h6>
                                        <small class="text-muted">{{ $user->approved_at->format('d/m/Y H:i') }}</small>
                                    </div>
                                    <p class="mb-0">
                                        {{ $user->approval_status === 'approved' ? 'Disetujui' : 'Ditolak' }} oleh {{ $user->approver->name ?? 'Admin' }}
                                        @if($user->approval_notes)
                                            <br><small class="text-muted">Catatan: {{ $user->approval_notes }}</small>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Approve Modal --}}
<div class="modal fade" id="approveModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Setujui User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="approveForm" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menyetujui user <strong id="approveUserName"></strong>?</p>
                    <div class="mb-3">
                        <label class="form-label">Catatan (Opsional)</label>
                        <textarea name="approval_notes" class="form-control" rows="3" placeholder="Tambahkan catatan persetujuan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Setujui</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Reject Modal --}}
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tolak User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="rejectForm" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menolak user <strong id="rejectUserName"></strong>?</p>
                    <div class="mb-3">
                        <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea name="approval_notes" class="form-control" rows="3" placeholder="Masukkan alasan penolakan..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak</button>
                </div>
            </form>
        </div>
    </div>
</div>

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
function approveUser(userId, userName) {
    document.getElementById('approveUserName').textContent = userName;
    document.getElementById('approveForm').action = `/admin/user-approvals/${userId}/approve`;
    new bootstrap.Modal(document.getElementById('approveModal')).show();
}

// Individual reject
function rejectUser(userId, userName) {
    document.getElementById('rejectUserName').textContent = userName;
    document.getElementById('rejectForm').action = `/admin/user-approvals/${userId}/reject`;
    new bootstrap.Modal(document.getElementById('rejectModal')).show();
}
</script>
@endpush
@endsection
