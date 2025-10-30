@extends('layouts.sneat')

@section('title', 'Detail Kendaraan - Peminjaman Test Drive')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Detail Kendaraan</h1>
    <div>
        <a href="{{ route('master.vehicles.edit', $vehicle) }}" class="btn btn-warning">
            <i class="fas fa-edit me-2"></i>
            Edit
        </a>
        <a href="{{ route('master.vehicles.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>
            Kembali
        </a>
    </div>
</div>

{{-- Current Status Alert --}}
@if($currentLoan)
    <div class="alert alert-warning d-flex align-items-center mb-4" role="alert">
        <i class="bx bx-info-circle fs-4 me-3"></i>
        <div>
            <h6 class="alert-heading mb-1">Kendaraan Sedang Dipinjam</h6>
            <p class="mb-0">
                Dipinjam oleh <strong>{{ $currentLoan->borrower_name }}</strong>
                ({{ $currentLoan->employee_id }}) sejak {{ $currentLoan->loan_date->format('d/m/Y') }}
                @if($currentLoan->return_date->isPast())
                    <span class="badge bg-danger ms-2">Terlambat {{ $currentLoan->return_date->diffInDays(now()) }} hari</span>
                @endif
            </p>
        </div>
    </div>
@elseif($overdueLoans->isNotEmpty())
    <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
        <i class="bx bx-error-circle fs-4 me-3"></i>
        <div>
            <h6 class="alert-heading mb-1">Kendaraan Terlambat Dikembalikan</h6>
            <p class="mb-0">
                Terdapat {{ $overdueLoans->count() }} peminjaman yang terlambat dikembalikan.
            </p>
        </div>
    </div>
@endif

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-light">
                <h5 class="mb-0">
                    <i class="bx bx-car me-2"></i>
                    Informasi Kendaraan
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold" style="width: 40%;">Tipe Kendaraan:</td>
                                <td>{{ $vehicle->vehicle_type }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Nomor Polisi:</td>
                                <td><span class="badge bg-primary fs-6">{{ $vehicle->license_plate }}</span></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Nomor Rangka:</td>
                                <td><code class="text-dark">{{ $vehicle->chassis_number }}</code></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Nomor Mesin:</td>
                                <td><code class="text-dark">{{ $vehicle->engine_number }}</code></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Warna:</td>
                                <td>
                                    <span class="badge bg-secondary">{{ $vehicle->color }}</span>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold" style="width: 40%;">Cabang:</td>
                                <td>
                                    <strong>{{ $vehicle->branch->name }}</strong>
                                    <small class="text-muted d-block">({{ $vehicle->branch->code }})</small>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Status Kendaraan:</td>
                                <td>
                                    @switch($vehicle->status)
                                        @case('available')
                                            <span class="badge bg-success">
                                                <i class="bx bx-check-circle me-1"></i>Tersedia
                                            </span>
                                            @break
                                        @case('borrowed')
                                            <span class="badge bg-warning">
                                                <i class="bx bx-time me-1"></i>Dipinjam
                                            </span>
                                            @break
                                        @case('maintenance')
                                            <span class="badge bg-danger">
                                                <i class="bx bx-wrench me-1"></i>Maintenance
                                            </span>
                                            @break
                                    @endswitch
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Status Aktif:</td>
                                <td>
                                    @if($vehicle->is_active)
                                        <span class="badge bg-success">
                                            <i class="bx bx-check me-1"></i>Aktif
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            <i class="bx bx-x me-1"></i>Tidak Aktif
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Dibuat:</td>
                                <td>
                                    <small class="text-muted">{{ $vehicle->created_at->format('d/m/Y H:i') }}</small>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Terakhir Update:</td>
                                <td>
                                    <small class="text-muted">{{ $vehicle->updated_at->format('d/m/Y H:i') }}</small>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                @if($vehicle->description)
                <div class="mt-3 p-3 bg-light rounded">
                    <h6 class="fw-bold mb-2">
                        <i class="bx bx-note me-2"></i>Deskripsi:
                    </h6>
                    <p class="text-muted mb-0">{{ $vehicle->description }}</p>
                </div>
                @endif
            </div>
        </div>

        {{-- Vehicle Statistics --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-light">
                <h6 class="mb-0">
                    <i class="bx bx-bar-chart me-2"></i>
                    Statistik Kendaraan
                </h6>
            </div>
            <div class="card-body py-3">
                <div class="row text-center g-3">
                    <div class="col-6 col-md-3">
                        <div class="stat-card border rounded p-3 h-100">
                            <div class="stat-icon text-primary mb-2">
                                <i class="bx bx-list-ul fs-4"></i>
                            </div>
                            <h4 class="text-primary mb-1">{{ $totalLoans }}</h4>
                            <small class="text-muted">Total Peminjaman</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-card border rounded p-3 h-100">
                            <div class="stat-icon text-success mb-2">
                                <i class="bx bx-check-circle fs-4"></i>
                            </div>
                            <h4 class="text-success mb-1">{{ $completedLoans }}</h4>
                            <small class="text-muted">Selesai</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-card border rounded p-3 h-100">
                            <div class="stat-icon text-info mb-2">
                                <i class="bx bx-trip fs-4"></i>
                            </div>
                            <h4 class="text-info mb-1">{{ number_format($totalDistance) }}</h4>
                            <small class="text-muted">Total KM</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-card border rounded p-3 h-100">
                            <div class="stat-icon text-warning mb-2">
                                <i class="bx bx-error-circle fs-4"></i>
                            </div>
                            <h4 class="text-warning mb-1">{{ $overdueLoans->count() }}</h4>
                            <small class="text-muted">Terlambat</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Maintenance Statistics --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-light">
                <h6 class="mb-0">
                    <i class="bx bx-wrench me-2"></i>
                    Statistik Maintenance
                </h6>
            </div>
            <div class="card-body py-3">
                <div class="row text-center g-3">
                    <div class="col-6 col-md-3">
                        <div class="stat-card border rounded p-3 h-100">
                            <div class="stat-icon text-primary mb-2">
                                <i class="bx bx-wrench fs-4"></i>
                            </div>
                            <h4 class="text-primary mb-1">{{ $totalMaintenances }}</h4>
                            <small class="text-muted">Total Maintenance</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-card border rounded p-3 h-100">
                            <div class="stat-icon text-success mb-2">
                                <i class="bx bx-check-circle fs-4"></i>
                            </div>
                            <h4 class="text-success mb-1">{{ $completedMaintenances }}</h4>
                            <small class="text-muted">Selesai</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-card border rounded p-3 h-100">
                            <div class="stat-icon text-info mb-2">
                                <i class="bx bx-money fs-4"></i>
                            </div>
                            <h4 class="text-info mb-1">{{ number_format($totalMaintenanceCost / 1000000, 1) }}M</h4>
                            <small class="text-muted">Total Biaya (Juta)</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-card border rounded p-3 h-100">
                            <div class="stat-icon text-warning mb-2">
                                <i class="bx bx-error-circle fs-4"></i>
                            </div>
                            <h4 class="text-warning mb-1">{{ $overdueMaintenances->count() }}</h4>
                            <small class="text-muted">Terlambat</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="sticky-top" style="top: 20px;">
            {{-- Current Maintenance Info --}}
            @if($currentMaintenance)
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-danger text-white">
                    <h6 class="mb-0">
                        <i class="bx bx-wrench me-2"></i>
                        Sedang Maintenance
                    </h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <h5 class="text-primary mb-1">{{ $currentMaintenance->title }}</h5>
                        <p class="text-muted mb-2 small">{{ $currentMaintenance->maintenance_number }}</p>
                        <span class="badge bg-{{ $currentMaintenance->status === 'scheduled' ? 'warning' : 'info' }}">
                            {{ $currentMaintenance->status === 'scheduled' ? 'Terjadwal' : 'Sedang Dikerjakan' }}
                        </span>
                    </div>

                    <div class="row text-center mb-3">
                        <div class="col-6">
                            <small class="text-muted d-block">Tanggal Jadwal</small>
                            <strong>{{ $currentMaintenance->scheduled_date->format('d/m/Y') }}</strong>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Prioritas</small>
                            <span class="badge bg-{{ $currentMaintenance->priority === 'urgent' ? 'danger' : ($currentMaintenance->priority === 'high' ? 'warning' : 'info') }}">
                                {{ ucfirst($currentMaintenance->priority) }}
                            </span>
                        </div>
                    </div>

                    @if($currentMaintenance->vendor_name)
                    <div class="mb-3">
                        <small class="text-muted">Vendor:</small>
                        <p class="mb-0 small">{{ $currentMaintenance->vendor_name }}</p>
                    </div>
                    @endif

                    <div class="d-grid gap-2">
                        <a href="{{ route('maintenances.show', $currentMaintenance) }}" class="btn btn-info btn-sm">
                            <i class="bx bx-show me-2"></i>Lihat Detail
                        </a>
                        @if($currentMaintenance->status === 'scheduled')
                            <form action="{{ route('maintenances.start', $currentMaintenance) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm w-100">
                                    <i class="bx bx-play me-2"></i>Mulai Maintenance
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            {{-- Current Loan Info --}}
            @if($currentLoan)
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-warning text-dark">
                    <h6 class="mb-0">
                        <i class="bx bx-user me-2"></i>
                        Sedang Dipinjam
                    </h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <h5 class="text-primary mb-1">{{ $currentLoan->borrower_name }}</h5>
                        <p class="text-muted mb-2 small">{{ $currentLoan->employee_id }}</p>
                        <a href="tel:{{ $currentLoan->phone }}" class="btn btn-sm btn-outline-primary">
                            <i class="bx bx-phone me-1"></i>{{ $currentLoan->phone }}
                        </a>
                    </div>

                    <div class="row text-center mb-3">
                        <div class="col-6">
                            <small class="text-muted d-block">Tanggal Pinjam</small>
                            <strong>{{ $currentLoan->loan_date->format('d/m/Y') }}</strong>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Tanggal Kembali</small>
                            <strong class="{{ $currentLoan->return_date->isPast() ? 'text-danger' : 'text-success' }}">
                                {{ $currentLoan->return_date->format('d/m/Y') }}
                            </strong>
                            @if($currentLoan->return_date->isPast())
                                <div class="badge bg-danger mt-1" style="font-size: 0.6rem;">
                                    Terlambat {{ $currentLoan->return_date->diffInDays(now()) }} hari
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Tujuan:</small>
                        <p class="mb-0 small">{{ $currentLoan->purpose }}</p>
                    </div>

                    <div class="d-grid gap-2">
                        <a href="{{ route('loans.show', $currentLoan) }}" class="btn btn-info btn-sm">
                            <i class="bx bx-show me-2"></i>Lihat Detail
                        </a>
                        @if($currentLoan->status === 'borrowed')
                            <a href="{{ route('returns.show', $currentLoan) }}" class="btn btn-success btn-sm">
                                <i class="bx bx-undo me-2"></i>Proses Pengembalian
                            </a>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            {{-- Vehicle Actions --}}
            <div class="card shadow-sm mb-3">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="bx bx-cog me-2"></i>
                        Aksi Kendaraan
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('master.vehicles.edit', $vehicle) }}" class="btn btn-warning btn-sm">
                            <i class="bx bx-edit me-2"></i>Edit Kendaraan
                        </a>

                        @if(!$currentLoan && $vehicle->status === 'available')
                            <a href="{{ route('loans.create') }}?vehicle_id={{ $vehicle->id }}" class="btn btn-success btn-sm">
                                <i class="bx bx-plus me-2"></i>Buat Peminjaman
                            </a>
                        @endif

                        <a href="{{ route('master.vehicles.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bx bx-arrow-back me-2"></i>Kembali ke Daftar
                        </a>

                        @if($vehicle->status !== 'borrowed')
                            <div class="border-top pt-2 mt-2">
                                <form action="{{ route('master.vehicles.destroy', $vehicle) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus kendaraan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm w-100">
                                        <i class="bx bx-trash me-2"></i>Hapus Kendaraan
                                    </button>
                                </form>
                            </div>
                        @else
                            <div class="border-top pt-2 mt-2">
                                <div class="alert alert-warning alert-sm mb-0">
                                    <i class="bx bx-info-circle me-2"></i>
                                    <small>Kendaraan sedang dipinjam, tidak dapat dihapus.</small>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Loan History Section - Full Width --}}
<div class="row mt-4">
    <div class="col-12">

        {{-- Loan History --}}
        <div class="card shadow-lg border-0">
            <div class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-white">
                    <i class="bx bx-history me-2"></i>
                    Riwayat Peminjaman Kendaraan
                </h5>
                <div class="d-flex gap-2 align-items-center">
                    <span class="badge bg-light text-dark">{{ $totalLoans }} Total</span>
                    @if($overdueLoans->count() > 0)
                        <span class="badge bg-warning">{{ $overdueLoans->count() }} Terlambat</span>
                    @endif
                    <button type="button" class="btn btn-success btn-sm" id="exportExcelBtn">
                        <i class="bx bx-download me-1"></i>
                        Export Excel
                    </button>
                </div>
            </div>

            {{-- Filter Form --}}
            <div class="card-body border-bottom bg-light">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0 text-muted">
                        <i class="bx bx-filter me-2"></i>
                        Filter & Pencarian
                    </h6>
                    <div class="d-flex gap-2">
                        <small class="text-muted align-self-center">
                            <i class="bx bx-info-circle me-1"></i>
                            Export akan menggunakan filter aktif
                        </small>
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="resetFilter">
                            <i class="bx bx-refresh me-1"></i>Reset
                        </button>
                    </div>
                </div>

                <form id="filterForm" class="row g-2">
                    <div class="col-lg-2 col-md-3">
                        <select name="status" class="form-select form-select-sm">
                            <option value="">Semua Status</option>
                            <option value="pending">Menunggu</option>
                            <option value="approved">Disetujui</option>
                            <option value="borrowed">Dipinjam</option>
                            <option value="returned">Dikembalikan</option>
                            <option value="rejected">Ditolak</option>
                            <option value="cancelled">Dibatalkan</option>
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-3">
                        <input type="date" name="date_from" class="form-control form-control-sm" placeholder="Dari Tanggal">
                    </div>
                    <div class="col-lg-2 col-md-3">
                        <input type="date" name="date_to" class="form-control form-control-sm" placeholder="Sampai Tanggal">
                    </div>
                    <div class="col-lg-4 col-md-3">
                        <div class="input-group input-group-sm">
                            <input type="text" name="search" class="form-control" placeholder="Cari transaksi, nama, atau ID...">
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-search"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <div class="text-muted small">
                            <i class="bx bx-info-circle me-1"></i>
                            <span id="filterInfo">Menampilkan semua data</span>
                        </div>
                    </div>
                </form>
            </div>
            <div class="card-body p-0" id="loanHistoryTable">
                @if($loanHistory->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>No. Transaksi</th>
                                    <th>Peminjam</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Tanggal Kembali</th>
                                    <th>Status</th>
                                    <th>KM</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($loanHistory as $loan)
                                    @php
                                        $isOverdue = $loan->return_date->isPast() && in_array($loan->status, ['approved', 'borrowed']);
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
                                                <span class="fw-semibold">{{ $loan->borrower_name }}</span>
                                                <small class="text-muted d-block">{{ $loan->employee_id }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <small class="text-muted">{{ $loan->loan_date->format('d/m/Y') }}</small>
                                        </td>
                                        <td>
                                            <small class="{{ $isOverdue ? 'text-danger fw-bold' : 'text-muted' }}">
                                                {{ $loan->return_date->format('d/m/Y') }}
                                                @if($isOverdue)
                                                    <i class="bx bx-error-circle text-danger ms-1"></i>
                                                @endif
                                            </small>
                                            @if($isOverdue)
                                                <span class="badge bg-danger d-block mt-1" style="font-size: 0.6rem;">
                                                    {{ $daysOverdue }} hari terlambat
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @switch($loan->status)
                                                @case('pending')
                                                    <span class="badge bg-warning">Menunggu</span>
                                                    @break
                                                @case('approved')
                                                    <span class="badge bg-success">Disetujui</span>
                                                    @break
                                                @case('borrowed')
                                                    <span class="badge bg-info">Dipinjam</span>
                                                    @break
                                                @case('returned')
                                                    <span class="badge bg-secondary">Dikembalikan</span>
                                                    @break
                                                @case('rejected')
                                                    <span class="badge bg-danger">Ditolak</span>
                                                    @break
                                                @case('cancelled')
                                                    <span class="badge bg-dark">Dibatalkan</span>
                                                    @break
                                            @endswitch
                                        </td>
                                        <td>
                                            @if($loan->distance_traveled)
                                                <span class="text-success fw-semibold">{{ number_format($loan->distance_traveled) }} km</span>
                                            @elseif($loan->initial_km)
                                                <small class="text-muted">{{ number_format($loan->initial_km) }} km</small>
                                            @else
                                                <small class="text-muted">-</small>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                    <i class="bx bx-dots-vertical-rounded"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <a class="dropdown-item" href="{{ route('loans.show', $loan) }}">
                                                            <i class="bx bx-show me-2"></i>
                                                            Lihat Detail
                                                        </a>
                                                    </li>
                                                    @if($loan->status === 'borrowed')
                                                        <li>
                                                            <a class="dropdown-item" href="{{ route('returns.show', $loan) }}">
                                                                <i class="bx bx-undo me-2"></i>
                                                                Proses Pengembalian
                                                            </a>
                                                        </li>
                                                    @endif
                                                    @if(in_array($loan->status, ['pending', 'approved']))
                                                        <li>
                                                            <a class="dropdown-item" href="{{ route('loans.print', $loan) }}" target="_blank">
                                                                <i class="bx bx-printer me-2"></i>
                                                                Cetak Form
                                                            </a>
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

                    {{-- Pagination --}}
                    @if($loanHistory->hasPages())
                        <div class="card-footer">
                            {{ $loanHistory->links() }}
                        </div>
                    @endif
                @else
                    <div class="text-center py-4">
                        <i class="bx bx-history text-muted" style="font-size: 3rem;"></i>
                        <h6 class="text-muted mt-2">Belum Ada Riwayat Peminjaman</h6>
                        <p class="text-muted">Kendaraan ini belum pernah dipinjam.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Maintenance History Section --}}
<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-gradient-warning text-dark d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-dark">
                    <i class="bx bx-wrench me-2"></i>
                    Riwayat Maintenance Kendaraan
                </h5>
                <div class="d-flex gap-2 align-items-center">
                    <span class="badge bg-light text-dark">{{ $totalMaintenances }} Total</span>
                    @if($overdueMaintenances->count() > 0)
                        <span class="badge bg-danger">{{ $overdueMaintenances->count() }} Terlambat</span>
                    @endif
                    <a href="{{ route('maintenances.create') }}?vehicle_id={{ $vehicle->id }}" class="btn btn-success btn-sm">
                        <i class="bx bx-plus me-1"></i>
                        Tambah Maintenance
                    </a>
                </div>
            </div>

            {{-- Maintenance History Table --}}
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No. Maintenance</th>
                                <th>Judul</th>
                                <th>Tipe</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Biaya</th>
                                <th>Vendor</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($maintenanceHistory as $maintenance)
                                <tr class="{{ $maintenance->isOverdue() ? 'table-warning' : '' }}">
                                    <td>
                                        <a href="{{ route('maintenances.show', $maintenance) }}" class="text-primary fw-semibold">
                                            {{ $maintenance->maintenance_number }}
                                        </a>
                                        @if($maintenance->isOverdue())
                                            <span class="badge bg-danger ms-1" style="font-size: 0.6rem;">Terlambat</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ $maintenance->title }}</strong>
                                            @if($maintenance->problem_description)
                                                <small class="text-muted d-block">{{ Str::limit($maintenance->problem_description, 50) }}</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>{!! $maintenance->type_badge !!}</td>
                                    <td>{!! $maintenance->status_badge !!}</td>
                                    <td>
                                        <small class="text-muted">Jadwal: {{ $maintenance->scheduled_date->format('d/m/Y') }}</small>
                                        @if($maintenance->start_date)
                                            <small class="text-success d-block">Mulai: {{ $maintenance->start_date->format('d/m/Y') }}</small>
                                        @endif
                                        @if($maintenance->completion_date)
                                            <small class="text-info d-block">Selesai: {{ $maintenance->completion_date->format('d/m/Y') }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($maintenance->cost_estimate)
                                            <span class="text-primary">Est: Rp {{ number_format($maintenance->cost_estimate, 0, ',', '.') }}</span>
                                        @endif
                                        @if($maintenance->actual_cost)
                                            <small class="text-success d-block">Aktual: Rp {{ number_format($maintenance->actual_cost, 0, ',', '.') }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($maintenance->vendor_name)
                                            <div>
                                                <strong>{{ $maintenance->vendor_name }}</strong>
                                                @if($maintenance->vendor_contact)
                                                    <small class="text-muted d-block">{{ $maintenance->vendor_contact }}</small>
                                                @endif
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
                                                    <a class="dropdown-item" href="{{ route('maintenances.show', $maintenance) }}">
                                                        <i class="bx bx-show me-2"></i>Lihat Detail
                                                    </a>
                                                </li>
                                                @if($maintenance->status !== 'completed')
                                                    <li>
                                                        <a class="dropdown-item" href="{{ route('maintenances.edit', $maintenance) }}">
                                                            <i class="bx bx-edit me-2"></i>Edit
                                                        </a>
                                                    </li>
                                                @endif
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <i class="bx bx-wrench text-muted" style="font-size: 3rem;"></i>
                                        <h6 class="text-muted mt-2">Belum Ada Maintenance</h6>
                                        <p class="text-muted">Kendaraan ini belum pernah menjalani maintenance.</p>
                                        <a href="{{ route('maintenances.create') }}?vehicle_id={{ $vehicle->id }}" class="btn btn-primary">
                                            <i class="bx bx-plus me-2"></i>Jadwalkan Maintenance Pertama
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.table-danger {
    --bs-table-bg: rgba(220, 53, 69, 0.1);
}

.alert-warning {
    border-left: 4px solid #ffc107;
}

.alert-danger {
    border-left: 4px solid #dc3545;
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

.border {
    border: 1px solid #dee2e6 !important;
}

.rounded {
    border-radius: 0.375rem !important;
}

.loading {
    opacity: 0.6;
    pointer-events: none;
    position: relative;
}

.loading::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 20px;
    height: 20px;
    margin: -10px 0 0 -10px;
    border: 2px solid #f3f3f3;
    border-top: 2px solid #3498db;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    z-index: 1000;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Enhanced Card Styling */
.shadow-lg {
    box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.175) !important;
}

.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
}

/* Statistics Cards */
.stat-card {
    transition: all 0.3s ease;
    background: #fff;
    border: 1px solid #e9ecef !important;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    border-color: #dee2e6 !important;
}

.stat-icon {
    opacity: 0.8;
}

/* Sticky Sidebar */
.sticky-top {
    z-index: 1020;
}

/* Card Improvements */
.card {
    border: 1px solid #e9ecef;
    border-radius: 0.5rem;
}

.card-header {
    border-bottom: 1px solid #e9ecef;
    background-color: #f8f9fa;
}

.card-header.bg-light {
    background-color: #f8f9fa !important;
}

/* Compact spacing */
.py-3 {
    padding-top: 1rem !important;
    padding-bottom: 1rem !important;
}

/* Table Enhancements */
.table-hover tbody tr:hover {
    background-color: rgba(0, 0, 0, 0.075);
    transform: scale(1.01);
    transition: all 0.2s ease;
}

/* Filter Form Styling */
.form-control-sm, .form-select-sm {
    border-radius: 0.375rem;
    border: 1px solid #dee2e6;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

.form-control-sm:focus, .form-select-sm:focus {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

/* Alert Enhancements */
.alert-sm {
    padding: 0.5rem 0.75rem;
    font-size: 0.875rem;
}

/* Badge Improvements */
.badge {
    font-weight: 500;
    letter-spacing: 0.025em;
}

/* Button Enhancements */
.btn-sm {
    border-radius: 0.375rem;
    font-weight: 500;
    transition: all 0.2s ease;
}

.btn-sm:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

/* Export Button */
#exportExcelBtn {
    background-color: #28a745;
    border-color: #28a745;
    color: white;
    font-size: 0.875rem;
    padding: 0.375rem 0.75rem;
}

#exportExcelBtn:hover {
    background-color: #218838;
    border-color: #1e7e34;
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(40, 167, 69, 0.3);
}

#exportExcelBtn:disabled {
    background-color: #6c757d;
    border-color: #6c757d;
    transform: none;
    box-shadow: none;
}

/* Card Header Gradient */
.card-header.bg-gradient-primary {
    border-bottom: none;
}

/* Responsive Improvements */
@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.875rem;
    }

    .btn-sm {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
    }

    .badge {
        font-size: 0.65rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterForm = document.getElementById('filterForm');
    const resetButton = document.getElementById('resetFilter');
    const historyContainer = document.querySelector('#loanHistoryTable');

    // Handle filter form submission
    if (filterForm) {
        filterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            loadLoanHistory();
        });

        // Auto-submit on select change
        filterForm.querySelectorAll('select, input[type="date"]').forEach(input => {
            input.addEventListener('change', function() {
                loadLoanHistory();
            });
        });
    }

    // Handle reset button
    if (resetButton) {
        resetButton.addEventListener('click', function() {
            filterForm.reset();
            updateFilterInfo();
            loadLoanHistory();
        });
    }

    // Update filter info
    function updateFilterInfo() {
        const filterInfo = document.getElementById('filterInfo');
        if (!filterInfo) return;

        const formData = new FormData(filterForm);
        let activeFilters = [];

        if (formData.get('status')) activeFilters.push('Status');
        if (formData.get('date_from')) activeFilters.push('Tanggal');
        if (formData.get('search')) activeFilters.push('Pencarian');

        if (activeFilters.length > 0) {
            filterInfo.textContent = `Filter aktif: ${activeFilters.join(', ')}`;
        } else {
            filterInfo.textContent = 'Menampilkan semua data';
        }
    }

    // Update filter info on form change
    if (filterForm) {
        filterForm.addEventListener('input', updateFilterInfo);
        filterForm.addEventListener('change', updateFilterInfo);
    }

    // Handle Excel export
    const exportBtn = document.getElementById('exportExcelBtn');
    if (exportBtn) {
        exportBtn.addEventListener('click', function() {
            const formData = new FormData(filterForm);
            const params = new URLSearchParams(formData);

            // Show loading state
            const originalText = exportBtn.innerHTML;
            exportBtn.innerHTML = '<i class="bx bx-loader-alt bx-spin me-1"></i>Mengunduh...';
            exportBtn.disabled = true;

            // Create download link
            const exportUrl = `{{ route('master.vehicles.export-loan-history', $vehicle) }}?${params}`;

            // Create temporary link and trigger download
            const link = document.createElement('a');
            link.href = exportUrl;
            link.download = '';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);

            // Reset button state after delay
            setTimeout(() => {
                exportBtn.innerHTML = originalText;
                exportBtn.disabled = false;
            }, 2000);
        });
    }

    function loadLoanHistory() {
        const formData = new FormData(filterForm);
        const params = new URLSearchParams(formData);

        // Show loading state
        if (historyContainer) {
            historyContainer.classList.add('loading');
        }

        fetch(`{{ route('master.vehicles.loan-history', $vehicle) }}?${params}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html'
            }
        })
        .then(response => response.text())
        .then(html => {
            if (historyContainer) {
                historyContainer.innerHTML = html;
                historyContainer.classList.remove('loading');
            }
        })
        .catch(error => {
            console.error('Error loading loan history:', error);
            if (historyContainer) {
                historyContainer.classList.remove('loading');
            }
        });
    }
});
</script>
@endsection
