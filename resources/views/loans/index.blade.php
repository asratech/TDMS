@extends('layouts.sneat')

@section('title', 'Daftar Peminjaman - Peminjaman Test Drive')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-car-side me-2"></i>
                    Daftar Peminjaman
                </h5>
                <a href="{{ route('loans.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>
                    Buat Peminjaman Baru
                </a>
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

                <!-- Filter Form -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="mb-0">
                            <i class="bx bx-filter me-2"></i>
                            Filter Peminjaman
                        </h6>
                    </div>
                    <div class="card-body">
                        <form method="GET" action="{{ route('loans.index') }}" class="row g-3">
                            <!-- Search -->
                            <div class="col-md-3">
                                <label class="form-label">Cari</label>
                                <input type="text" class="form-control" name="search"
                                       value="{{ request('search') }}"
                                       placeholder="Nama peminjam, NIK, plat nomor...">
                            </div>

                            <!-- Status Filter -->
                            <div class="col-md-2">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status">
                                    <option value="">Semua Status</option>
                                    @foreach($statuses as $value => $label)
                                        <option value="{{ $value }}" {{ request('status') == $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Branch Filter (only for admin/holding) -->
                            @if(auth()->user()->isAdmin() || auth()->user()->isHolding())
                            <div class="col-md-2">
                                <label class="form-label">Cabang</label>
                                <select class="form-select" name="branch_id">
                                    <option value="">Semua Cabang</option>
                                    @foreach($branches as $branch)
                                        <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                                            {{ $branch->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @endif

                            <!-- Loan Date Range -->
                            <div class="col-md-2">
                                <label class="form-label">Tgl Pinjam Dari</label>
                                <input type="date" class="form-control" name="loan_date_from"
                                       value="{{ request('loan_date_from') }}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Tgl Pinjam Sampai</label>
                                <input type="date" class="form-control" name="loan_date_to"
                                       value="{{ request('loan_date_to') }}">
                            </div>

                            <!-- Return Date Range -->
                            <div class="col-md-2">
                                <label class="form-label">Tgl Kembali Dari</label>
                                <input type="date" class="form-control" name="return_date_from"
                                       value="{{ request('return_date_from') }}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Tgl Kembali Sampai</label>
                                <input type="date" class="form-control" name="return_date_to"
                                       value="{{ request('return_date_to') }}">
                            </div>

                            <!-- Filter Actions -->
                            <div class="col-md-12">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bx bx-search me-1"></i>Filter
                                    </button>
                                    <a href="{{ route('loans.index') }}" class="btn btn-outline-secondary">
                                        <i class="bx bx-refresh me-1"></i>Reset
                                    </a>
                                    @if(request()->hasAny(['search', 'status', 'branch_id', 'loan_date_from', 'loan_date_to', 'return_date_from', 'return_date_to']))
                                        <span class="badge bg-info align-self-center ms-2">
                                            Filter aktif
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Results Info -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h6 class="mb-0">
                            Hasil Pencarian: {{ $loanRequests->total() }} peminjaman
                            @if(request()->hasAny(['search', 'status', 'branch_id', 'loan_date_from', 'loan_date_to', 'return_date_from', 'return_date_to']))
                                <span class="text-muted">(dengan filter)</span>
                            @endif
                        </h6>
                        @if(!auth()->user()->isAdmin() && !auth()->user()->isHolding())
                            <small class="text-muted">
                                <i class="bx bx-info-circle me-1"></i>
                                Menampilkan data cabang {{ auth()->user()->branch->name ?? 'Anda' }}
                            </small>
                        @endif
                    </div>
                    <div>
                        @if(request()->hasAny(['search', 'status', 'branch_id', 'loan_date_from', 'loan_date_to', 'return_date_from', 'return_date_to']))
                            <a href="{{ route('loans.index') }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bx bx-x me-1"></i>Hapus Filter
                            </a>
                        @endif
                    </div>
                </div>

                @if($loanRequests->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>No. Transaksi</th>
                                <th>Peminjam</th>
                                <th>Kendaraan</th>
                                @if(auth()->user()->isAdmin() || auth()->user()->isHolding())
                                    <th>Cabang</th>
                                @endif
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                                <th>Status</th>
                                <th width="120">Aksi</th>
                            </tr>
                        </thead>
                    <tbody>
                        @foreach($loanRequests as $loan)
                        <tr>
                            <td>
                                <a href="{{ route('loans.show', $loan) }}" class="text-decoration-none fw-bold">
                                    {{ $loan->transaction_number }}
                                </a>
                                <small class="text-muted d-block">{{ $loan->created_at->format('d/m/Y H:i') }}</small>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <span class="avatar-initial rounded bg-label-primary">
                                            <i class="bx bx-user"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">{{ $loan->borrower_name }}</h6>
                                        <small class="text-muted">{{ $loan->employee_id }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <span class="avatar-initial rounded bg-label-info">
                                            <i class="bx bx-car"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">{{ $loan->vehicle?->license_plate ?? 'N/A' }}</h6>
                                        <small class="text-muted">{{ $loan->vehicle?->brand ?? '' }} {{ $loan->vehicle?->model ?? '' }}</small>
                                    </div>
                                </div>
                            </td>
                            @if(auth()->user()->isAdmin() || auth()->user()->isHolding())
                            <td>
                                <span class="badge bg-label-secondary">{{ $loan->branch?->name ?? 'N/A' }}</span>
                            </td>
                            @endif
                            <td>
                                <small class="text-muted">{{ $loan->loan_date->format('d/m/Y') }}</small>
                            </td>
                            <td>
                                @php
                                    $returnDate = $loan->return_date;
                                    $isOverdue = $returnDate && $returnDate->isPast() && in_array($loan->status, ['approved', 'borrowed']);
                                @endphp
                                <small class="{{ $isOverdue ? 'text-danger fw-bold' : 'text-muted' }}">
                                    {{ $returnDate->format('d/m/Y') }}
                                    @if($isOverdue)
                                        <i class="bx bx-error-circle text-danger ms-1"></i>
                                    @endif
                                </small>
                            </td>
                            <td>
                                @switch($loan->status)
                                    @case('pending')
                                        <span class="badge bg-warning">Menunggu Approval</span>
                                        @break
                                    @case('approved')
                                        <span class="badge bg-success">Disetujui</span>
                                        @break
                                    @case('rejected')
                                        <span class="badge bg-danger">Ditolak</span>
                                        @break
                                    @case('borrowed')
                                        <span class="badge bg-info">Sedang Dipinjam</span>
                                        @break
                                    @case('returned')
                                        <span class="badge bg-secondary">Dikembalikan</span>
                                        @break
                                @endswitch
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="{{ route('loans.show', $loan) }}">
                                            <i class="fas fa-eye me-2"></i> Detail
                                        </a>

                                        @if(in_array($loan->status, ['pending', 'approved']))
                                            <a class="dropdown-item" href="{{ route('loans.print', $loan) }}" target="_blank">
                                                <i class="fas fa-print me-2"></i> Print
                                            </a>
                                        @endif

                                        @if($loan->status === 'borrowed')
                                            <button type="button" class="dropdown-item"
                                                    data-bs-toggle="modal" data-bs-target="#returnModal{{ $loan->id }}">
                                                <i class="fas fa-undo me-2"></i> Kembalikan
                                            </button>
                                        @endif

                                        @if($loan->status === 'pending')
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="{{ route('loans.edit', $loan) }}">
                                                <i class="fas fa-edit me-2"></i> Edit
                                            </a>
                                            <form action="{{ route('loans.destroy', $loan) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger"
                                                        onclick="return confirm('Yakin ingin menghapus peminjaman ini?')">
                                                    <i class="fas fa-trash me-2"></i> Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
                    <!-- Pagination -->
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <div>
                            <small class="text-muted">
                                Menampilkan {{ $loanRequests->firstItem() ?? 0 }} - {{ $loanRequests->lastItem() ?? 0 }}
                                dari {{ $loanRequests->total() }} data
                            </small>
                        </div>
                        <div>
                            {{ $loanRequests->links() }}
                        </div>
                    </div>
                @else
                    <div class="text-center py-5">
                        <div class="avatar avatar-xl mx-auto mb-3">
                            <span class="avatar-initial rounded-circle bg-label-secondary">
                                <i class="bx bx-search" style="font-size: 2rem;"></i>
                            </span>
                        </div>
                        @if(request()->hasAny(['search', 'status', 'branch_id', 'loan_date_from', 'loan_date_to', 'return_date_from', 'return_date_to']))
                            <h5 class="text-muted">Tidak ada data yang sesuai dengan filter</h5>
                            <p class="text-muted mb-3">Coba ubah kriteria pencarian atau hapus filter untuk melihat semua data.</p>
                            <a href="{{ route('loans.index') }}" class="btn btn-outline-primary">
                                <i class="bx bx-refresh me-1"></i>Hapus Filter
                            </a>
                        @else
                            <h5 class="text-muted">Belum ada data peminjaman</h5>
                            <p class="text-muted mb-3">Klik tombol "Buat Peminjaman Baru" untuk memulai.</p>
                            <a href="{{ route('loans.create') }}" class="btn btn-primary">
                                <i class="bx bx-plus me-1"></i>Buat Peminjaman Baru
                            </a>
                        @endif
                    </div>
                @endif
    </div>
</div>

<!-- Return Modals -->
@foreach($loanRequests as $loan)
    @if($loan->status === 'borrowed')
    <div class="modal fade" id="returnModal{{ $loan->id }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Kembalikan Kendaraan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('loans.return', $loan) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <p>Yakin ingin mengembalikan kendaraan <strong>{{ $loan->vehicle->vehicle_type }} ({{ $loan->vehicle->license_plate }})</strong>?</p>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Anda akan diarahkan ke form pengembalian untuk melengkapi data.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Ya, Kembalikan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
@endforeach
@endsection
