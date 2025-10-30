@extends('layouts.sneat')

@section('title', 'Persetujuan Peminjaman')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold py-3 mb-0">
            <span class="text-muted fw-light">Admin /</span> Persetujuan Peminjaman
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
        <div class="col-md-2 mb-3">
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
        <div class="col-md-2 mb-3">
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
        <div class="col-md-2 mb-3">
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
        <div class="col-md-2 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <div class="avatar mx-auto mb-2">
                        <span class="avatar-initial rounded bg-label-primary">
                            <i class="bx bx-car fs-4"></i>
                        </span>
                    </div>
                    <h4 class="mb-1">{{ $statistics['active'] }}</h4>
                    <small class="text-muted">Sedang Dipinjam</small>
                </div>
            </div>
        </div>
        <div class="col-md-2 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <div class="avatar mx-auto mb-2">
                        <span class="avatar-initial rounded bg-label-info">
                            <i class="bx bx-undo fs-4"></i>
                        </span>
                    </div>
                    <h4 class="mb-1">{{ $statistics['returned'] }}</h4>
                    <small class="text-muted">Dikembalikan</small>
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
            <form method="GET" action="{{ route('admin.loan-approvals.index') }}" class="row g-3">
                <div class="col-md-2">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu</option>
                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Sedang Dipinjam</option>
                        <option value="returned" {{ request('status') === 'returned' ? 'selected' : '' }}>Dikembalikan</option>
                    </select>
                </div>
                <div class="col-md-2">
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
                <div class="col-md-2">
                    <label class="form-label">Tanggal Dari</label>
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Tanggal Sampai</label>
                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Pencarian</label>
                    <input type="text" name="search" class="form-control" placeholder="Cari nomor, tujuan, peminjam, plat..." value="{{ request('search') }}">
                </div>
                <div class="col-md-1">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bx bx-search"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Loan Approval Table --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Daftar Peminjaman</h5>
            <span class="badge bg-primary">{{ $loans->total() }} Total</span>
        </div>
        <div class="card-body p-0">
            @if($loans->count() > 0)
                <form id="bulkActionForm">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>
                                        <input type="checkbox" id="selectAll" class="form-check-input">
                                        <small class="text-muted d-block" style="font-size: 0.7rem;">Pilih Pending</small>
                                    </th>
                                    <th>Nomor Peminjaman</th>
                                    <th>Kendaraan</th>
                                    <th>Peminjam</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Status</th>
                                    <th>Disetujui Oleh</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($loans as $loan)
                                    <tr>
                                        <td>
                                            @if($loan->status === 'pending')
                                                <input type="checkbox" name="loan_ids[]" value="{{ $loan->id }}" class="form-check-input loan-checkbox">
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.loan-approvals.show', $loan) }}" class="text-primary fw-semibold">
                                                {{ $loan->loan_number }}
                                            </a>
                                            <small class="text-muted d-block">{{ $loan->created_at->format('d/m/Y H:i') }}</small>
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $loan->vehicle->license_plate }}</strong>
                                                <small class="text-muted d-block">{{ $loan->vehicle->vehicle_type }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $loan->user->name }}</strong>
                                                <small class="text-muted d-block">{{ $loan->branch->name }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $loan->loan_date->format('d/m/Y') }}</strong>
                                                <small class="text-muted d-block">s/d {{ $loan->return_date->format('d/m/Y') }}</small>
                                                <small class="text-info d-block">{{ $loan->loan_date->diffInDays($loan->return_date) + 1 }} hari</small>
                                            </div>
                                        </td>
                                        <td>
                                            @switch($loan->status)
                                                @case('pending')
                                                    <span class="badge bg-warning">Menunggu</span>
                                                    @break
                                                @case('approved')
                                                    <span class="badge bg-success">Disetujui</span>
                                                    @break
                                                @case('rejected')
                                                    <span class="badge bg-danger">Ditolak</span>
                                                    @break
                                                @case('active')
                                                    <span class="badge bg-primary">Sedang Dipinjam</span>
                                                    @break
                                                @case('returned')
                                                    <span class="badge bg-info">Dikembalikan</span>
                                                    @break
                                            @endswitch
                                        </td>
                                        <td>
                                            @if($loan->approver)
                                                <div>
                                                    <strong>{{ $loan->approver->name }}</strong>
                                                    <small class="text-muted d-block">{{ $loan->approved_at->format('d/m/Y H:i') }}</small>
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
                                                        <a class="dropdown-item" href="{{ route('admin.loan-approvals.show', $loan) }}">
                                                            <i class="bx bx-show me-2"></i>Lihat Detail
                                                        </a>
                                                    </li>
                                                    @if($loan->status === 'pending')
                                                        <li>
                                                            <button type="button" class="dropdown-item text-success" 
                                                                    onclick="approveLoan({{ $loan->id }}, '{{ $loan->loan_number }}')">
                                                                <i class="bx bx-check me-2"></i>Setujui
                                                            </button>
                                                        </li>
                                                        <li>
                                                            <button type="button" class="dropdown-item text-danger" 
                                                                    onclick="rejectLoan({{ $loan->id }}, '{{ $loan->loan_number }}')">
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
                @if($loans->hasPages())
                    <div class="card-footer">
                        {{ $loans->appends(request()->query())->links() }}
                    </div>
                @endif
            @else
                <div class="text-center py-4">
                    <i class="bx bx-car text-muted" style="font-size: 3rem;"></i>
                    <h6 class="text-muted mt-2">Tidak Ada Peminjaman</h6>
                    <p class="text-muted">Tidak ada peminjaman yang sesuai dengan filter yang dipilih.</p>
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
                <h5 class="modal-title">Setujui Peminjaman</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="approveForm" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menyetujui peminjaman <strong id="approveLoanNumber"></strong>?</p>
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
                <h5 class="modal-title">Tolak Peminjaman</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="rejectForm" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menolak peminjaman <strong id="rejectLoanNumber"></strong>?</p>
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
                <h5 class="modal-title">Setujui Peminjaman Massal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="bulkApproveForm" method="POST" action="{{ route('admin.loan-approvals.bulk-approve') }}">
                @csrf
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menyetujui <strong id="bulkApproveCount">0</strong> peminjaman yang dipilih?</p>
                    <div class="mb-3">
                        <label class="form-label">Catatan (Opsional)</label>
                        <textarea name="approval_notes" class="form-control" rows="3" placeholder="Tambahkan catatan persetujuan massal..."></textarea>
                    </div>
                    <div id="bulkApproveLoanList" class="mb-3">
                        <!-- Loan list will be populated by JavaScript -->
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
                <h5 class="modal-title">Tolak Peminjaman Massal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="bulkRejectForm" method="POST" action="{{ route('admin.loan-approvals.bulk-reject') }}">
                @csrf
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menolak <strong id="bulkRejectCount">0</strong> peminjaman yang dipilih?</p>
                    <div class="mb-3">
                        <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea name="approval_notes" class="form-control" rows="3" placeholder="Masukkan alasan penolakan massal..." required></textarea>
                    </div>
                    <div id="bulkRejectLoanList" class="mb-3">
                        <!-- Loan list will be populated by JavaScript -->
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
        const checkboxes = document.querySelectorAll('.loan-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateBulkActionButtons();
    });

    // Individual checkbox change
    document.querySelectorAll('.loan-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            updateSelectAllState();
            updateBulkActionButtons();
        });
    });

    // Update select all state based on individual checkboxes
    function updateSelectAllState() {
        const checkboxes = document.querySelectorAll('.loan-checkbox');
        const selectAllCheckbox = document.getElementById('selectAll');
        const checkedCount = document.querySelectorAll('.loan-checkbox:checked').length;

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
        const checkedBoxes = document.querySelectorAll('.loan-checkbox:checked');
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
        const checkedBoxes = document.querySelectorAll('.loan-checkbox:checked');

        if (checkedBoxes.length === 0) {
            alert('Pilih minimal satu peminjaman untuk disetujui.');
            return;
        }

        // Update count
        document.getElementById('bulkApproveCount').textContent = checkedBoxes.length;

        // Clear previous loan IDs
        const existingInputs = document.querySelectorAll('#bulkApproveForm input[name="loan_ids[]"]');
        existingInputs.forEach(input => input.remove());

        // Create loan list and hidden inputs
        let loanListHtml = '<div class="alert alert-info"><strong>Peminjaman yang akan disetujui:</strong><ul class="mb-0 mt-2">';
        checkedBoxes.forEach(checkbox => {
            const loanId = checkbox.value;
            const loanRow = checkbox.closest('tr');
            const loanNumber = loanRow.querySelector('a').textContent.trim();
            const vehiclePlate = loanRow.querySelectorAll('strong')[1].textContent;
            const userName = loanRow.querySelectorAll('strong')[2].textContent;

            // Add to list
            loanListHtml += `<li>${loanNumber} - ${vehiclePlate} (${userName})</li>`;

            // Add hidden input
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'loan_ids[]';
            hiddenInput.value = loanId;
            document.getElementById('bulkApproveForm').appendChild(hiddenInput);
        });
        loanListHtml += '</ul></div>';

        document.getElementById('bulkApproveLoanList').innerHTML = loanListHtml;
    });

    // Bulk reject modal
    document.querySelector('button[data-bs-target="#bulkRejectModal"]').addEventListener('click', function() {
        const checkedBoxes = document.querySelectorAll('.loan-checkbox:checked');

        if (checkedBoxes.length === 0) {
            alert('Pilih minimal satu peminjaman untuk ditolak.');
            return;
        }

        // Update count
        document.getElementById('bulkRejectCount').textContent = checkedBoxes.length;

        // Clear previous loan IDs
        const existingInputs = document.querySelectorAll('#bulkRejectForm input[name="loan_ids[]"]');
        existingInputs.forEach(input => input.remove());

        // Create loan list and hidden inputs
        let loanListHtml = '<div class="alert alert-warning"><strong>Peminjaman yang akan ditolak:</strong><ul class="mb-0 mt-2">';
        checkedBoxes.forEach(checkbox => {
            const loanId = checkbox.value;
            const loanRow = checkbox.closest('tr');
            const loanNumber = loanRow.querySelector('a').textContent.trim();
            const vehiclePlate = loanRow.querySelectorAll('strong')[1].textContent;
            const userName = loanRow.querySelectorAll('strong')[2].textContent;

            // Add to list
            loanListHtml += `<li>${loanNumber} - ${vehiclePlate} (${userName})</li>`;

            // Add hidden input
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'loan_ids[]';
            hiddenInput.value = loanId;
            document.getElementById('bulkRejectForm').appendChild(hiddenInput);
        });
        loanListHtml += '</ul></div>';

        document.getElementById('bulkRejectLoanList').innerHTML = loanListHtml;
    });

    // Initial state
    updateBulkActionButtons();
});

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
