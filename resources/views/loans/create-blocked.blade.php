@extends('layouts.sneat')

@section('title', 'Peminjaman Kendaraan - Diblokir')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Peminjaman Kendaraan /</span> Pengajuan Diblokir
    </h4>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex align-items-center">
                    <h5 class="mb-0">
                        <i class="bx bx-block text-danger me-2"></i>
                        Pengajuan Peminjaman Tidak Dapat Dilanjutkan
                    </h5>
                </div>
                <div class="card-body">
                    @if($block_reason === 'user_has_unreturned')
                        <div class="alert alert-danger d-flex align-items-center" role="alert">
                            <i class="bx bx-error-circle fs-4 me-3"></i>
                            <div>
                                <h6 class="alert-heading mb-1">Kendaraan Belum Dikembalikan</h6>
                                <p class="mb-0">
                                    Anda masih memiliki <strong>{{ $unreturned_loans->count() }}</strong> kendaraan yang belum dikembalikan. 
                                    Harap kembalikan semua kendaraan terlebih dahulu sebelum mengajukan peminjaman baru.
                                </p>
                            </div>
                        </div>

                        <div class="card mt-4">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="bx bx-list-ul me-2"></i>
                                    Daftar Kendaraan yang Belum Dikembalikan
                                </h6>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>No. Transaksi</th>
                                                <th>Kendaraan</th>
                                                <th>Cabang</th>
                                                <th>Tanggal Pinjam</th>
                                                <th>Tanggal Kembali</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($unreturned_loans as $loan)
                                                @php
                                                    $isOverdue = $loan->return_date->isPast();
                                                    $daysOverdue = $isOverdue ? $loan->return_date->diffInDays(now()) : 0;
                                                @endphp
                                                <tr class="{{ $isOverdue ? 'table-danger' : '' }}">
                                                    <td>
                                                        <a href="{{ route('loans.show', $loan) }}" class="text-primary fw-semibold">
                                                            {{ $loan->transaction_number }}
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="fw-semibold">{{ $loan->vehicle->vehicle_type }}</span>
                                                            <small class="text-muted d-block">{{ $loan->vehicle->license_plate }}</small>
                                                        </div>
                                                    </td>
                                                    <td>{{ $loan->branch->name }}</td>
                                                    <td>
                                                        <small class="text-muted">{{ $loan->loan_date->format('d/m/Y') }}</small>
                                                    </td>
                                                    <td>
                                                        <small class="{{ $isOverdue ? 'text-danger fw-bold' : 'text-muted' }}">
                                                            {{ $loan->return_date->format('d/m/Y') }}
                                                            @if($isOverdue)
                                                                <i class="bx bx-error-circle text-danger ms-1"></i>
                                                                <span class="badge bg-danger ms-1">{{ $daysOverdue }} hari terlambat</span>
                                                            @endif
                                                        </small>
                                                    </td>
                                                    <td>
                                                        @switch($loan->status)
                                                            @case('approved')
                                                                <span class="badge bg-success">Disetujui</span>
                                                                @break
                                                            @case('borrowed')
                                                                <span class="badge bg-info">Sedang Dipinjam</span>
                                                                @break
                                                        @endswitch
                                                    </td>
                                                    <td>
                                                        @if($loan->status === 'borrowed')
                                                            <a href="{{ route('returns.show', $loan) }}" class="btn btn-sm btn-outline-primary">
                                                                <i class="bx bx-undo me-1"></i>
                                                                Kembalikan
                                                            </a>
                                                        @else
                                                            <a href="{{ route('loans.show', $loan) }}" class="btn btn-sm btn-outline-info">
                                                                <i class="bx bx-show me-1"></i>
                                                                Lihat Detail
                                                            </a>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <div class="alert alert-info">
                                <i class="bx bx-info-circle me-2"></i>
                                <strong>Catatan:</strong> Setelah semua kendaraan dikembalikan, Anda dapat mengajukan peminjaman kendaraan baru.
                            </div>
                        </div>
                    @endif

                    @if($block_reason === 'user_has_pending')
                        <div class="alert alert-warning d-flex align-items-center" role="alert">
                            <i class="bx bx-time fs-4 me-3"></i>
                            <div>
                                <h6 class="alert-heading mb-1">Menunggu Persetujuan</h6>
                                <p class="mb-0">
                                    Anda memiliki <strong>{{ $pending_loans->count() }}</strong> pengajuan peminjaman yang <strong>belum disetujui</strong>.
                                    Harap tunggu proses persetujuan atau batalkan pengajuan sebelum membuat peminjaman baru.
                                </p>
                            </div>
                        </div>

                        <div class="card mt-4">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="bx bx-list-ul me-2"></i>
                                    Daftar Pengajuan Menunggu Persetujuan
                                </h6>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>No. Transaksi</th>
                                                <th>Kendaraan</th>
                                                <th>Cabang</th>
                                                <th>Tanggal Pinjam</th>
                                                <th>Tanggal Kembali</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($pending_loans as $loan)
                                                <tr>
                                                    <td>
                                                        <a href="{{ route('loans.show', $loan) }}" class="text-primary fw-semibold">
                                                            {{ $loan->transaction_number }}
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="fw-semibold">{{ $loan->vehicle->vehicle_type }}</span>
                                                            <small class="text-muted d-block">{{ $loan->vehicle->license_plate }}</small>
                                                        </div>
                                                    </td>
                                                    <td>{{ $loan->branch->name }}</td>
                                                    <td>
                                                        <small class="text-muted">{{ $loan->loan_date->format('d/m/Y') }}</small>
                                                    </td>
                                                    <td>
                                                        <small class="text-muted">{{ $loan->return_date->format('d/m/Y') }}</small>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-warning text-dark">Menunggu Approval</span>
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('loans.show', $loan) }}" class="btn btn-sm btn-outline-info">
                                                            <i class="bx bx-show me-1"></i>
                                                            Lihat Detail
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <div class="alert alert-info">
                                <i class="bx bx-info-circle me-2"></i>
                                <strong>Catatan:</strong> Jika pengajuan ditolak atau dibatalkan, Anda dapat mengajukan peminjaman baru kembali.
                            </div>
                        </div>
                    @endif
                        <div class="card mt-4">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="bx bx-list-ul me-2"></i>
                                    Daftar Kendaraan yang Belum Dikembalikan
                                </h6>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>No. Transaksi</th>
                                                <th>Kendaraan</th>
                                                <th>Cabang</th>
                                                <th>Tanggal Pinjam</th>
                                                <th>Tanggal Kembali</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($unreturned_loans as $loan)
                                                @php
                                                    $isOverdue = $loan->return_date->isPast();
                                                    $daysOverdue = $isOverdue ? $loan->return_date->diffInDays(now()) : 0;
                                                @endphp
                                                <tr class="{{ $isOverdue ? 'table-danger' : '' }}">
                                                    <td>
                                                        <a href="{{ route('loans.show', $loan) }}" class="text-primary fw-semibold">
                                                            {{ $loan->transaction_number }}
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <span class="fw-semibold">{{ $loan->vehicle->vehicle_type }}</span>
                                                            <small class="text-muted d-block">{{ $loan->vehicle->license_plate }}</small>
                                                        </div>
                                                    </td>
                                                    <td>{{ $loan->branch->name }}</td>
                                                    <td>
                                                        <small class="text-muted">{{ $loan->loan_date->format('d/m/Y') }}</small>
                                                    </td>
                                                    <td>
                                                        <small class="{{ $isOverdue ? 'text-danger fw-bold' : 'text-muted' }}">
                                                            {{ $loan->return_date->format('d/m/Y') }}
                                                            @if($isOverdue)
                                                                <i class="bx bx-error-circle text-danger ms-1"></i>
                                                                <span class="badge bg-danger ms-1">{{ $daysOverdue }} hari terlambat</span>
                                                            @endif
                                                        </small>
                                                    </td>
                                                    <td>
                                                        @switch($loan->status)
                                                            @case('approved')
                                                                <span class="badge bg-success">Disetujui</span>
                                                                @break
                                                            @case('borrowed')
                                                                <span class="badge bg-info">Sedang Dipinjam</span>
                                                                @break
                                                        @endswitch
                                                    </td>
                                                    <td>
                                                        @if($loan->status === 'borrowed')
                                                            <a href="{{ route('returns.show', $loan) }}" class="btn btn-sm btn-outline-primary">
                                                                <i class="bx bx-undo me-1"></i>
                                                                Kembalikan
                                                            </a>
                                                        @else
                                                            <a href="{{ route('loans.show', $loan) }}" class="btn btn-sm btn-outline-info">
                                                                <i class="bx bx-show me-1"></i>
                                                                Lihat Detail
                                                            </a>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <div class="alert alert-info">
                                <i class="bx bx-info-circle me-2"></i>
                                <strong>Catatan:</strong> Setelah semua kendaraan dikembalikan, Anda dapat mengajukan peminjaman kendaraan baru.
                            </div>
                        </div>
                    

                    <div class="mt-4 d-flex gap-2">
                        <a href="{{ route('loans.index') }}" class="btn btn-outline-secondary">
                            <i class="bx bx-arrow-back me-2"></i>
                            Kembali ke Daftar Peminjaman
                        </a>
                        
                        @if($block_reason === 'user_has_unreturned' && $unreturned_loans->where('status', 'borrowed')->isNotEmpty())
                            <a href="{{ route('returns.index') }}" class="btn btn-primary">
                                <i class="bx bx-undo me-2"></i>
                                Proses Pengembalian
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.table-danger {
    --bs-table-bg: rgba(220, 53, 69, 0.1);
}

.alert-danger {
    border-left: 4px solid #dc3545;
}

.alert-info {
    border-left: 4px solid #0dcaf0;
}

.alert-warning {
    border-left: 4px solid #ffc107;
}

.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
}

.card-header {
    background-color: #f8f9fa;
    border-bottom: 1px solid rgba(0, 0, 0, 0.125);
}

.table-hover tbody tr:hover {
    background-color: rgba(0, 0, 0, 0.075);
}

.fw-semibold {
    font-weight: 600;
}

.text-primary {
    text-decoration: none;
}

.text-primary:hover {
    text-decoration: underline;
}

.badge {
    font-size: 0.75rem;
}

.btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}

.alert-heading {
    color: inherit;
    font-weight: 600;
}
</style>
@endsection
