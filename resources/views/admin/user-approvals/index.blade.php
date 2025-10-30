@extends('layouts.sneat')

@section('title', 'Persetujuan User')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold py-3 mb-0">
            <span class="text-muted fw-light">Admin /</span> Persetujuan User
        </h4>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#bulkApproveModal">
                <i class="bx bx-check me-2"></i>
                Setujui Massal
            </button>
            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#bulkRejectModal">
                <i class="bx bx-x me-2"></i>
                Tolak Massal
            </button>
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

    {{-- Statistics Cards --}}
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <div class="avatar mx-auto mb-2">
                        <span class="avatar-initial rounded bg-label-warning">
                            <i class="bx bx-time fs-4"></i>
                        </span>
                    </div>
                    <h4 class="mb-1">{{ $statistics['pending'] }}</h4>
                    <small class="text-muted">Menunggu Persetujuan</small>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <div class="avatar mx-auto mb-2">
                        <span class="avatar-initial rounded bg-label-success">
                            <i class="bx bx-check fs-4"></i>
                        </span>
                    </div>
                    <h4 class="mb-1">{{ $statistics['approved'] }}</h4>
                    <small class="text-muted">Disetujui</small>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <div class="avatar mx-auto mb-2">
                        <span class="avatar-initial rounded bg-label-danger">
                            <i class="bx bx-x fs-4"></i>
                        </span>
                    </div>
                    <h4 class="mb-1">{{ $statistics['rejected'] }}</h4>
                    <small class="text-muted">Ditolak</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter Card --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="bx bx-filter me-2"></i>
                Filter & Pencarian
            </h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.user-approvals.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu</option>
                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Cabang</label>
                    <select name="branch_id" class="form-select">
                        <option value="">Semua Cabang</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                                {{ $branch->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Pencarian</label>
                    <input type="text" name="search" class="form-control" placeholder="Cari nama, email, ID karyawan..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bx bx-search"></i> Cari
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- User Approval Table --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Daftar User</h5>
            <span class="badge bg-primary">{{ $users->total() }} Total</span>
        </div>
        <div class="card-body p-0">
            @if($users->count() > 0)
                <form id="bulkActionForm">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>
                                        <input type="checkbox" id="selectAll" class="form-check-input">
                                        <small class="text-muted d-block" style="font-size: 0.7rem;">Pilih Pending</small>
                                    </th>
                                    <th>User</th>
                                    <th>Cabang</th>
                                    <th>Status</th>
                                    <th>Tanggal Daftar</th>
                                    <th>Disetujui Oleh</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                    <tr>
                                        <td>
                                            @if($user->approval_status === 'pending')
                                                <input type="checkbox" name="user_ids[]" value="{{ $user->id }}" class="form-check-input user-checkbox">
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar me-3">
                                                    @if($user->avatar)
                                                        <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" class="rounded-circle">
                                                    @else
                                                        <span class="avatar-initial rounded-circle bg-label-primary">
                                                            {{ strtoupper(substr($user->name, 0, 2)) }}
                                                        </span>
                                                    @endif
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">{{ $user->name }}</h6>
                                                    <small class="text-muted">{{ $user->email }}</small>
                                                    <small class="text-muted d-block">ID: {{ $user->employee_id }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $user->branch->name ?? '-' }}</span>
                                        </td>
                                        <td>
                                            @switch($user->approval_status)
                                                @case('pending')
                                                    <span class="badge bg-warning">Menunggu</span>
                                                    @break
                                                @case('approved')
                                                    <span class="badge bg-success">Disetujui</span>
                                                    @break
                                                @case('rejected')
                                                    <span class="badge bg-danger">Ditolak</span>
                                                    @break
                                            @endswitch
                                        </td>
                                        <td>
                                            <small>{{ $user->created_at->format('d/m/Y H:i') }}</small>
                                            <small class="text-muted d-block">{{ $user->created_at->diffForHumans() }}</small>
                                        </td>
                                        <td>
                                            @if($user->approver)
                                                <div>
                                                    <strong>{{ $user->approver->name }}</strong>
                                                    <small class="text-muted d-block">{{ $user->approved_at->format('d/m/Y H:i') }}</small>
                                                </div>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                    <i class="bx bx-dots-vertical-rounded"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <a class="dropdown-item" href="{{ route('admin.user-approvals.show', $user) }}">
                                                            <i class="bx bx-show me-2"></i>Lihat Detail
                                                        </a>
                                                    </li>
                                                    @if($user->approval_status === 'pending')
                                                        <li>
                                                            <button type="button" class="dropdown-item text-success" 
                                                                    onclick="approveUser({{ $user->id }}, '{{ $user->name }}')">
                                                                <i class="bx bx-check me-2"></i>Setujui
                                                            </button>
                                                        </li>
                                                        <li>
                                                            <button type="button" class="dropdown-item text-danger" 
                                                                    onclick="rejectUser({{ $user->id }}, '{{ $user->name }}')">
                                                                <i class="bx bx-x me-2"></i>Tolak
                                                            </button>
                                                        </li>
                                                    @endif
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </form>
                
                {{-- Pagination --}}
                @if($users->hasPages())
                    <div class="card-footer">
                        {{ $users->appends(request()->query())->links() }}
                    </div>
                @endif
            @else
                <div class="text-center py-4">
                    <i class="bx bx-user-check text-muted" style="font-size: 3rem;"></i>
                    <h6 class="text-muted mt-2">Tidak Ada User</h6>
                    <p class="text-muted">Tidak ada user yang sesuai dengan filter yang dipilih.</p>
                </div>
            @endif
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

{{-- Bulk Approve Modal --}}
<div class="modal fade" id="bulkApproveModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Setujui User Massal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="bulkApproveForm" method="POST" action="{{ route('admin.user-approvals.bulk-approve') }}">
                @csrf
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menyetujui <strong id="bulkApproveCount">0</strong> user yang dipilih?</p>
                    <div class="mb-3">
                        <label class="form-label">Catatan (Opsional)</label>
                        <textarea name="approval_notes" class="form-control" rows="3" placeholder="Tambahkan catatan persetujuan massal..."></textarea>
                    </div>
                    <div id="bulkApproveUserList" class="mb-3">
                        <!-- User list will be populated by JavaScript -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Setujui Semua</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Bulk Reject Modal --}}
<div class="modal fade" id="bulkRejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tolak User Massal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="bulkRejectForm" method="POST" action="{{ route('admin.user-approvals.bulk-reject') }}">
                @csrf
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menolak <strong id="bulkRejectCount">0</strong> user yang dipilih?</p>
                    <div class="mb-3">
                        <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea name="approval_notes" class="form-control" rows="3" placeholder="Masukkan alasan penolakan massal..." required></textarea>
                    </div>
                    <div id="bulkRejectUserList" class="mb-3">
                        <!-- User list will be populated by JavaScript -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak Semua</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Select all functionality
    document.getElementById('selectAll').addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('.user-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateBulkActionButtons();
    });

    // Individual checkbox change
    document.querySelectorAll('.user-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            updateSelectAllState();
            updateBulkActionButtons();
        });
    });

    // Update select all state based on individual checkboxes
    function updateSelectAllState() {
        const checkboxes = document.querySelectorAll('.user-checkbox');
        const selectAllCheckbox = document.getElementById('selectAll');
        const checkedCount = document.querySelectorAll('.user-checkbox:checked').length;

        if (checkedCount === 0) {
            selectAllCheckbox.indeterminate = false;
            selectAllCheckbox.checked = false;
        } else if (checkedCount === checkboxes.length) {
            selectAllCheckbox.indeterminate = false;
            selectAllCheckbox.checked = true;
        } else {
            selectAllCheckbox.indeterminate = true;
            selectAllCheckbox.checked = false;
        }
    }

    // Update bulk action buttons state
    function updateBulkActionButtons() {
        const checkedBoxes = document.querySelectorAll('.user-checkbox:checked');
        const bulkApproveBtn = document.querySelector('button[data-bs-target="#bulkApproveModal"]');
        const bulkRejectBtn = document.querySelector('button[data-bs-target="#bulkRejectModal"]');

        if (checkedBoxes.length > 0) {
            bulkApproveBtn.disabled = false;
            bulkRejectBtn.disabled = false;
            bulkApproveBtn.innerHTML = `<i class="bx bx-check me-2"></i>Setujui Massal (${checkedBoxes.length})`;
            bulkRejectBtn.innerHTML = `<i class="bx bx-x me-2"></i>Tolak Massal (${checkedBoxes.length})`;
        } else {
            bulkApproveBtn.disabled = true;
            bulkRejectBtn.disabled = true;
            bulkApproveBtn.innerHTML = '<i class="bx bx-check me-2"></i>Setujui Massal';
            bulkRejectBtn.innerHTML = '<i class="bx bx-x me-2"></i>Tolak Massal';
        }
    }

    // Bulk approve modal
    document.querySelector('button[data-bs-target="#bulkApproveModal"]').addEventListener('click', function() {
        const checkedBoxes = document.querySelectorAll('.user-checkbox:checked');

        if (checkedBoxes.length === 0) {
            alert('Pilih minimal satu user untuk disetujui.');
            return;
        }

        // Update count
        document.getElementById('bulkApproveCount').textContent = checkedBoxes.length;

        // Clear previous user IDs
        const existingInputs = document.querySelectorAll('#bulkApproveForm input[name="user_ids[]"]');
        existingInputs.forEach(input => input.remove());

        // Create user list and hidden inputs
        let userListHtml = '<div class="alert alert-info"><strong>User yang akan disetujui:</strong><ul class="mb-0 mt-2">';
        checkedBoxes.forEach(checkbox => {
            const userId = checkbox.value;
            const userRow = checkbox.closest('tr');
            const userName = userRow.querySelector('h6').textContent;
            const userEmail = userRow.querySelector('small').textContent;

            // Add to list
            userListHtml += `<li>${userName} (${userEmail})</li>`;

            // Add hidden input
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'user_ids[]';
            hiddenInput.value = userId;
            document.getElementById('bulkApproveForm').appendChild(hiddenInput);
        });
        userListHtml += '</ul></div>';

        document.getElementById('bulkApproveUserList').innerHTML = userListHtml;
    });

    // Bulk reject modal
    document.querySelector('button[data-bs-target="#bulkRejectModal"]').addEventListener('click', function() {
        const checkedBoxes = document.querySelectorAll('.user-checkbox:checked');

        if (checkedBoxes.length === 0) {
            alert('Pilih minimal satu user untuk ditolak.');
            return;
        }

        // Update count
        document.getElementById('bulkRejectCount').textContent = checkedBoxes.length;

        // Clear previous user IDs
        const existingInputs = document.querySelectorAll('#bulkRejectForm input[name="user_ids[]"]');
        existingInputs.forEach(input => input.remove());

        // Create user list and hidden inputs
        let userListHtml = '<div class="alert alert-warning"><strong>User yang akan ditolak:</strong><ul class="mb-0 mt-2">';
        checkedBoxes.forEach(checkbox => {
            const userId = checkbox.value;
            const userRow = checkbox.closest('tr');
            const userName = userRow.querySelector('h6').textContent;
            const userEmail = userRow.querySelector('small').textContent;

            // Add to list
            userListHtml += `<li>${userName} (${userEmail})</li>`;

            // Add hidden input
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'user_ids[]';
            hiddenInput.value = userId;
            document.getElementById('bulkRejectForm').appendChild(hiddenInput);
        });
        userListHtml += '</ul></div>';

        document.getElementById('bulkRejectUserList').innerHTML = userListHtml;
    });

    // Initial state
    updateBulkActionButtons();
});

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

@push('styles')
<style>
.user-checkbox:disabled {
    opacity: 0.3;
    cursor: not-allowed;
}

.table-hover tbody tr:hover {
    background-color: rgba(0, 0, 0, 0.02);
}

.btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.alert ul {
    padding-left: 1.2rem;
}

.alert ul li {
    margin-bottom: 0.25rem;
}

/* Checkbox styling */
.form-check-input:checked {
    background-color: #696cff;
    border-color: #696cff;
}

.form-check-input:indeterminate {
    background-color: #696cff;
    border-color: #696cff;
}

/* Badge styling */
.badge {
    font-size: 0.75rem;
}

/* Avatar styling */
.avatar-initial {
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
}

/* Modal styling */
.modal-header {
    border-bottom: 1px solid #e7eaf3;
}

.modal-footer {
    border-top: 1px solid #e7eaf3;
}

/* Button group spacing */
.btn + .btn {
    margin-left: 0.5rem;
}

/* Table responsive improvements */
@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.875rem;
    }

    .btn-sm {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
    }
}
</style>
@endpush

@endsection
