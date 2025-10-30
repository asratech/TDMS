@extends('layouts.sneat')

@section('title', 'Pengembalian Kendaraan - Peminjaman Test Drive')

@push('styles')
<style>
.filter-card {
    border-left: 4px solid #696cff;
}

.filter-card .card-header {
    background-color: #f8f9fc;
    border-bottom: 1px solid #e3e6f0;
}

.badge-filter {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% {
        box-shadow: 0 0 0 0 rgba(255, 193, 7, 0.7);
    }
    70% {
        box-shadow: 0 0 0 10px rgba(255, 193, 7, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(255, 193, 7, 0);
    }
}

.active-filters .badge {
    font-size: 0.875rem;
    padding: 0.5em 0.75em;
}

.form-label {
    font-weight: 600;
    color: #566a7f;
}

.btn-filter {
    border-radius: 6px;
    font-weight: 500;
}

.filter-section {
    background: linear-gradient(135deg, #f8f9fc 0%, #ffffff 100%);
    border-radius: 8px;
    border: 1px solid #e3e6f0;
}
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-undo me-2"></i>
                    Pengembalian Kendaraan
                    @if(auth()->user()->isAdmin() || auth()->user()->isHolding())
                        <small class="text-muted">(Semua Cabang)</small>
                    @elseif(auth()->user()->isBranchManager() || auth()->user()->isGA())
                        <small class="text-muted">({{ auth()->user()->branch->name ?? 'Cabang Anda' }})</small>
                    @else
                        <small class="text-muted">(Peminjaman Anda)</small>
                    @endif
                </h5>
                <div class="d-flex gap-2">
                    <span class="badge bg-info">{{ $borrowedVehicles->total() }} Kendaraan</span>
                    @if(request()->hasAny(['start_date', 'end_date', 'date_filter']))
                        <span class="badge bg-warning badge-filter">
                            <i class="fas fa-filter me-1"></i>
                            Filtered
                        </span>
                    @endif
                    @if(auth()->user()->isAdmin() || auth()->user()->isHolding())
                        <span class="badge bg-success">Admin Access</span>
                    @elseif(auth()->user()->isBranchManager())
                        <span class="badge bg-warning">Branch Manager</span>
                    @elseif(auth()->user()->isGA())
                        <span class="badge bg-primary">GA</span>
                    @else
                        <span class="badge bg-secondary">User</span>
                    @endif
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Filter Section -->
                <div class="card mb-4 filter-card">
                    <div class="card-header">
                        <h6 class="mb-0">
                            <i class="fas fa-filter me-2"></i>
                            Filter Tanggal Pinjam
                        </h6>
                    </div>
                    <div class="card-body">
                        <form method="GET" action="{{ route('returns.index') }}" id="filterForm">
                            <div class="row g-3">
                                <!-- Quick Date Filters -->
                                <div class="col-md-4">
                                    <label for="date_filter" class="form-label">Filter Cepat</label>
                                    <select class="form-select" name="date_filter" id="date_filter">
                                        <option value="">Pilih Filter Cepat</option>
                                        <option value="today" {{ request('date_filter') == 'today' ? 'selected' : '' }}>Hari Ini</option>
                                        <option value="yesterday" {{ request('date_filter') == 'yesterday' ? 'selected' : '' }}>Kemarin</option>
                                        <option value="this_week" {{ request('date_filter') == 'this_week' ? 'selected' : '' }}>Minggu Ini</option>
                                        <option value="last_week" {{ request('date_filter') == 'last_week' ? 'selected' : '' }}>Minggu Lalu</option>
                                        <option value="this_month" {{ request('date_filter') == 'this_month' ? 'selected' : '' }}>Bulan Ini</option>
                                        <option value="last_month" {{ request('date_filter') == 'last_month' ? 'selected' : '' }}>Bulan Lalu</option>
                                    </select>
                                </div>

                                <!-- Custom Date Range -->
                                <div class="col-md-3">
                                    <label for="start_date" class="form-label">Tanggal Mulai</label>
                                    <input type="date" class="form-control" name="start_date" id="start_date"
                                           value="{{ request('start_date') }}">
                                </div>

                                <div class="col-md-3">
                                    <label for="end_date" class="form-label">Tanggal Akhir</label>
                                    <input type="date" class="form-control" name="end_date" id="end_date"
                                           value="{{ request('end_date') }}">
                                </div>

                                <!-- Action Buttons -->
                                <div class="col-md-2">
                                    <label class="form-label">&nbsp;</label>
                                    <div class="d-grid gap-2">
                                        <button type="submit" class="btn btn-primary btn-filter">
                                            <i class="fas fa-search me-1"></i>
                                            Filter
                                        </button>
                                        <a href="{{ route('returns.index') }}" class="btn btn-outline-secondary btn-filter">
                                            <i class="fas fa-times me-1"></i>
                                            Reset
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Active Filters Display -->
                            @if(request()->hasAny(['start_date', 'end_date', 'date_filter']))
                                <div class="mt-3 active-filters">
                                    <h6 class="text-muted mb-2">Filter Aktif:</h6>
                                    <div class="d-flex flex-wrap gap-2">
                                        @if(request('date_filter'))
                                            <span class="badge bg-primary">
                                                Filter Cepat:
                                                @switch(request('date_filter'))
                                                    @case('today') Hari Ini @break
                                                    @case('yesterday') Kemarin @break
                                                    @case('this_week') Minggu Ini @break
                                                    @case('last_week') Minggu Lalu @break
                                                    @case('this_month') Bulan Ini @break
                                                    @case('last_month') Bulan Lalu @break
                                                @endswitch
                                            </span>
                                        @endif
                                        @if(request('start_date'))
                                            <span class="badge bg-info">
                                                Dari: {{ \Carbon\Carbon::parse(request('start_date'))->format('d/m/Y') }}
                                            </span>
                                        @endif
                                        @if(request('end_date'))
                                            <span class="badge bg-info">
                                                Sampai: {{ \Carbon\Carbon::parse(request('end_date'))->format('d/m/Y') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </form>
                    </div>
                </div>

                @if($borrowedVehicles->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No. Transaksi</th>
                                    @if(auth()->user()->isAdmin() || auth()->user()->isHolding() || auth()->user()->isBranchManager() || auth()->user()->isGA())
                                        <th>Peminjam</th>
                                    @endif
                                    @if(auth()->user()->isAdmin() || auth()->user()->isHolding())
                                        <th>Cabang</th>
                                    @endif
                                    <th>Kendaraan</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Tanggal Kembali</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($borrowedVehicles as $loan)
                                <tr>
                                    <td>
                                        <strong>{{ $loan->transaction_number }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $loan->created_at->format('d/m/Y H:i') }}</small>
                                    </td>
                                    @if(auth()->user()->isAdmin() || auth()->user()->isHolding() || auth()->user()->isBranchManager() || auth()->user()->isGA())
                                        <td>
                                            <div>
                                                <strong>{{ $loan->borrower_name }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $loan->employee_id }}</small>
                                                @if(auth()->user()->isAdmin() || auth()->user()->isHolding())
                                                    <br>
                                                    <small class="text-info">Dibuat oleh: {{ $loan->user->name ?? 'N/A' }}</small>
                                                @endif
                                            </div>
                                        </td>
                                    @endif
                                    @if(auth()->user()->isAdmin() || auth()->user()->isHolding())
                                        <td>
                                            <span class="badge bg-primary">{{ $loan->branch?->name ?? 'Cabang Tidak Diset' }}</span>
                                        </td>
                                    @endif
                                    <td>
                                        <div>
                                            <strong>{{ $loan->vehicle?->vehicle_type ?? 'Kendaraan Tidak Diset' }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $loan->vehicle?->license_plate ?? 'N/A' }}</small>
                                        </div>
                                    </td>
                                    <td>{{ $loan->loan_date->format('d/m/Y') }}</td>
                                    <td>
                                        {{ $loan->return_date->format('d/m/Y') }}
                                        @if($loan->return_date->isPast())
                                            <br><span class="badge bg-danger">Terlambat</span>
                                        @elseif($loan->return_date->isToday())
                                            <br><span class="badge bg-warning">Hari Ini</span>
                                        @elseif($loan->return_date->isTomorrow())
                                            <br><span class="badge bg-info">Besok</span>
                                        @endif
                                    </td>
                                    <td>
                                        @switch($loan->status)
                                            @case('approved')
                                                <span class="badge bg-primary">Disetujui</span>
                                                @break
                                            @case('borrowed')
                                                <span class="badge bg-warning">Dipinjam</span>
                                                @break
                                            @case('returned')
                                                <span class="badge bg-success">Dikembalikan</span>
                                                @break
                                            @default
                                                <span class="badge bg-secondary">{{ ucfirst($loan->status) }}</span>
                                        @endswitch
                                    </td>
                                    <td>
                                        <div class="dropdown">
                                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                <i class="bx bx-dots-vertical-rounded"></i>
                                            </button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item" href="{{ route('returns.show', $loan) }}">
                                                    <i class="fas fa-eye me-2"></i> Detail
                                                </a>
                                                
                                                @if(in_array($loan->status, ['approved', 'borrowed']))
                                                    @php
                                                        $user = auth()->user();
                                                        $canProcessReturn = false;

                                                        if ($user->isAdmin() || $user->isHolding()) {
                                                            $canProcessReturn = true;
                                                        } elseif (($user->isBranchManager() || $user->isGA()) && $loan->branch_id === $user->branch_id) {
                                                            $canProcessReturn = true;
                                                        } elseif ($loan->user_id === $user->id) {
                                                            $canProcessReturn = true;
                                                        }
                                                    @endphp

                                                    @if($canProcessReturn)
                                                        <a class="dropdown-item text-success" href="{{ route('returns.create', $loan) }}">
                                                            <i class="fas fa-undo me-2"></i>
                                                            @if($loan->user_id === auth()->id())
                                                                Kembalikan
                                                            @else
                                                                Proses Pengembalian
                                                            @endif
                                                        </a>
                                                    @endif
                                                @endif

                                                @if($loan->status === 'returned')
                                                    @php
                                                        $user = auth()->user();
                                                        $canEdit = false;
                                                        $canDelete = false;

                                                        if ($user->isAdmin() || $user->isHolding()) {
                                                            $canEdit = true;
                                                            $canDelete = true;
                                                        } elseif (($user->isBranchManager() || $user->isGA()) && $loan->branch_id === $user->branch_id) {
                                                            $canEdit = true;
                                                        }
                                                    @endphp

                                                    @if($canEdit)
                                                        <div class="dropdown-divider"></div>
                                                        <a class="dropdown-item" href="{{ route('returns.edit', $loan) }}">
                                                            <i class="fas fa-edit me-2"></i> Edit
                                                        </a>
                                                    @endif

                                                    @if($canDelete)
                                                        <form action="{{ route('returns.destroy', $loan) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="dropdown-item text-danger"
                                                                    onclick="return confirm('Yakin ingin menghapus data pengembalian ini? Status akan kembali ke dipinjam.')">
                                                                <i class="fas fa-trash me-2"></i> Hapus
                                                            </button>
                                                        </form>
                                                    @endif
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if($borrowedVehicles->hasPages())
                        <div class="d-flex justify-content-center mt-4">
                            {{ $borrowedVehicles->links() }}
                        </div>
                    @endif
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-undo fa-4x text-muted mb-3"></i>
                        <h5 class="text-muted">Tidak ada kendaraan yang perlu dikembalikan</h5>
                        <p class="text-muted">
                            @if(request()->hasAny(['start_date', 'end_date', 'date_filter']))
                                Tidak ada kendaraan yang perlu dikembalikan pada periode yang dipilih.
                                <br>
                                Coba ubah filter tanggal atau reset filter untuk melihat semua data.
                            @else
                                @if(auth()->user()->isAdmin() || auth()->user()->isHolding())
                                    Tidak ada kendaraan yang sedang dipinjam di seluruh sistem.
                                @elseif(auth()->user()->isBranchManager() || auth()->user()->isGA())
                                    Tidak ada kendaraan yang sedang dipinjam di cabang {{ auth()->user()->branch->name ?? 'Anda' }}.
                                @else
                                    Anda tidak memiliki kendaraan yang sedang dipinjam.
                                @endif
                            @endif
                        </p>
                        <div class="d-flex justify-content-center gap-2">
                            @if(request()->hasAny(['start_date', 'end_date', 'date_filter']))
                                <a href="{{ route('returns.index') }}" class="btn btn-outline-primary">
                                    <i class="fas fa-times me-1"></i>
                                    Reset Filter
                                </a>
                            @endif
                            <a href="{{ route('loans.index') }}" class="btn btn-primary">
                                <i class="fas fa-car-side me-1"></i>
                                Lihat Daftar Peminjaman
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Quick Stats Cards -->
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card bg-warning bg-opacity-10 border-warning">
            <div class="card-body text-center">
                <i class="fas fa-clock fa-2x text-warning mb-2"></i>
                <h6 class="text-warning">Dipinjam</h6>
                <h4 class="text-warning mb-0">{{ $borrowedVehicles->where('status', 'borrowed')->count() }}</h4>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-danger bg-opacity-10 border-danger">
            <div class="card-body text-center">
                <i class="fas fa-exclamation-triangle fa-2x text-danger mb-2"></i>
                <h6 class="text-danger">Terlambat</h6>
                <h4 class="text-danger mb-0">{{ $borrowedVehicles->filter(function($loan) { return $loan->return_date->isPast() && $loan->status === 'borrowed'; })->count() }}</h4>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-info bg-opacity-10 border-info">
            <div class="card-body text-center">
                <i class="fas fa-calendar-day fa-2x text-info mb-2"></i>
                <h6 class="text-info">Hari Ini</h6>
                <h4 class="text-info mb-0">{{ $borrowedVehicles->filter(function($loan) { return $loan->return_date->isToday() && $loan->status === 'borrowed'; })->count() }}</h4>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-success bg-opacity-10 border-success">
            <div class="card-body text-center">
                <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                <h6 class="text-success">Dikembalikan</h6>
                <h4 class="text-success mb-0">{{ $borrowedVehicles->where('status', 'returned')->count() }}</h4>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const dateFilterSelect = document.getElementById('date_filter');
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    const filterForm = document.getElementById('filterForm');

    // Handle quick date filter selection
    dateFilterSelect.addEventListener('change', function() {
        if (this.value) {
            // Clear custom date inputs when quick filter is selected
            startDateInput.value = '';
            endDateInput.value = '';

            // Auto-submit form when quick filter is selected
            filterForm.submit();
        }
    });

    // Handle custom date input changes
    function handleCustomDateChange() {
        if (startDateInput.value || endDateInput.value) {
            // Clear quick filter when custom dates are used
            dateFilterSelect.value = '';
        }
    }

    startDateInput.addEventListener('change', handleCustomDateChange);
    endDateInput.addEventListener('change', handleCustomDateChange);

    // Validate date range
    startDateInput.addEventListener('change', function() {
        if (this.value && endDateInput.value) {
            if (new Date(this.value) > new Date(endDateInput.value)) {
                alert('Tanggal mulai tidak boleh lebih besar dari tanggal akhir');
                this.value = '';
            }
        }
    });

    endDateInput.addEventListener('change', function() {
        if (this.value && startDateInput.value) {
            if (new Date(this.value) < new Date(startDateInput.value)) {
                alert('Tanggal akhir tidak boleh lebih kecil dari tanggal mulai');
                this.value = '';
            }
        }
    });

    // Set max date to today for both inputs
    const today = new Date().toISOString().split('T')[0];
    startDateInput.setAttribute('max', today);
    endDateInput.setAttribute('max', today);
});
</script>
@endpush
