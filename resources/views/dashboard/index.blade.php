@extends('layouts.sneat')

@section('title', 'Dashboard - Test Drive Management System')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Dashboard</h1>
    <div class="text-muted">
        <i class="fas fa-calendar me-1"></i>
        {{ now()->format('d F Y') }}
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Kendaraan Tersedia
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $availableVehicles }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-car fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Kendaraan Dipinjam
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $borrowedVehicles }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-key fa-2x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Menunggu Approval
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pendingApprovals }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clock fa-2x text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Peminjaman Aktif
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $activeLoanRequests }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-file-alt fa-2x text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Loan Requests -->
    <div class="col-lg-8 mb-4">
        <div class="card shadow">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Peminjaman Terbaru</h6>
                <a href="{{ route('loans.index') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-eye me-1"></i> Lihat Semua
                </a>
            </div>
            <div class="card-body">
                @if($recentLoanRequests->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No. Transaksi</th>
                                    <th>Peminjam</th>
                                    <th>Kendaraan</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentLoanRequests as $loan)
                                <tr>
                                    <td>
                                        <a href="{{ route('loans.show', $loan) }}" class="text-decoration-none">
                                            {{ $loan->transaction_number }}
                                        </a>
                                    </td>
                                    <td>{{ $loan->borrower_name }}</td>
                                    <td>
                                        {{ $loan->vehicle->vehicle_type }}
                                        <small class="text-muted d-block">{{ $loan->vehicle->license_plate }}</small>
                                    </td>
                                    <td>{{ $loan->loan_date->format('d/m/Y') }}</td>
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
                                            @case('borrowed')
                                                <span class="badge bg-info">Dipinjam</span>
                                                @break
                                            @case('returned')
                                                <span class="badge bg-secondary">Dikembalikan</span>
                                                @break
                                        @endswitch
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Belum ada data peminjaman</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Branch Statistics (for Admin/Holding only) -->
    <div class="col-lg-4 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    @if(auth()->user()->isAdmin() || auth()->user()->isHolding())
                        Statistik per Cabang
                    @else
                        Quick Actions
                    @endif
                </h6>
            </div>
            <div class="card-body">
                @if(auth()->user()->isAdmin() || auth()->user()->isHolding())
                    @if($branchStats->count() > 0)
                        @foreach($branchStats as $branch)
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <div class="font-weight-bold">{{ $branch->name }}</div>
                                <small class="text-muted">{{ $branch->code }}</small>
                            </div>
                            <div class="text-right">
                                <span class="badge bg-primary">{{ $branch->active_loans }} aktif</span>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-building fa-2x text-muted mb-2"></i>
                            <p class="text-muted mb-0">Belum ada data cabang</p>
                        </div>
                    @endif
                @else
                    <!-- Quick Actions for Branch Users -->
                    <div class="d-grid gap-2">
                        <a href="{{ route('loans.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>
                            Buat Peminjaman Baru
                        </a>
                        <a href="{{ route('loans.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-list me-2"></i>
                            Lihat Peminjaman Saya
                        </a>
                        @if(auth()->user()->isGA() || auth()->user()->isBranchManager())
                        <a href="{{ route('approvals.index') }}" class="btn btn-outline-success">
                            <i class="fas fa-check-circle me-2"></i>
                            Approval Center
                        </a>
                        @endif
                        <a href="{{ route('reports.index') }}" class="btn btn-outline-info">
                            <i class="fas fa-chart-bar me-2"></i>
                            Laporan
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
}
.border-left-warning {
    border-left: 0.25rem solid #f6c23e !important;
}
.border-left-info {
    border-left: 0.25rem solid #36b9cc !important;
}
.border-left-primary {
    border-left: 0.25rem solid #4e73df !important;
}
</style>
@endpush
@endsection
