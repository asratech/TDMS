@extends('layouts.sneat')

@section('title', 'Dashboard - Peminjaman Test Drive')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Welcome Section -->
    <div class="row">
        <div class="col-lg-8 mb-4 order-0">
            <div class="card">
                <div class="d-flex align-items-end row">
                    <div class="col-sm-7">
                        <div class="card-body">
                            <h5 class="card-title text-primary">👋 Halo, {{ auth()->user()->name }}!</h5>
                            <p class="mb-4">
                                Selamat Datang di Test Drive Management System (TDMS)<br><br>
                                Anda login sebagai: <span class="fw-bold">{{ ucfirst(auth()->user()->role) }}</span>
                                @if(auth()->user()->branch)<br>
                                    Cabang: <span class="fw-bold">{{ auth()->user()->branch->name }}</span>
                                @endif
                            </p>
                            <a href="{{ route('loans.create') }}" class="btn btn-sm btn-outline-primary">
                                <i class="bx bx-plus me-1"></i>Buat Peminjaman Baru
                            </a>
                        </div>
                    </div>
                    <div class="col-sm-5 text-center text-sm-left">
                        <div class="card-body pb-0 px-0 px-md-4">
                            <img src="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/assets/img/illustrations/man-with-laptop-light.png"
                                 height="140" alt="View Badge User"
                                 data-app-dark-img="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/assets/img/illustrations/man-with-laptop-dark.png"
                                 data-app-light-img="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/assets/img/illustrations/man-with-laptop-light.png" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="col-lg-4 col-md-4 order-1">
            <div class="row">
                <div class="col-12 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between">
                                <div class="avatar flex-shrink-0">
                                    <img src="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/assets/img/icons/unicons/chart-success.png" alt="chart success" class="rounded" />
                                </div>
                            </div>
                            <span class="fw-semibold d-block mb-1">Total Peminjaman</span>
                            <h3 class="card-title mb-2">{{ $totalLoans ?? 0 }}</h3>
                            <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> Semua waktu</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Second Row - Stats Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 col-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <img src="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/assets/img/icons/unicons/wallet-info.png" alt="Credit Card" class="rounded" />
                        </div>
                    </div>
                    <span>Menunggu Approval</span>
                    <h3 class="card-title text-nowrap mb-1">{{ $pendingApprovals ?? 0 }}</h3>
                    <small class="text-warning fw-semibold"><i class="bx bx-time"></i> Perlu tindakan</small>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <img src="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/assets/img/icons/unicons/paypal.png" alt="Available Vehicles" class="rounded" />
                        </div>
                    </div>
                    <span class="d-block mb-1">Kendaraan Tersedia</span>
                    <h3 class="card-title text-nowrap mb-2">{{ $availableVehicles ?? 0 }}</h3>
                    <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> Siap Dipinjam</small>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <img src="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/assets/img/icons/unicons/cc-primary.png" alt="Total Vehicles" class="rounded" />
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Total Kendaraan</span>
                    <h3 class="card-title mb-2">{{ $totalVehicles ?? 0 }}</h3>
                    <small class="text-info fw-semibold"><i class="bx bx-up-arrow-alt"></i> Unit</small>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <img src="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/assets/img/icons/unicons/chart.png" alt="Borrowed Vehicles" class="rounded" />
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Sedang Dipinjam</span>
                    <h3 class="card-title mb-2">{{ $borrowedVehicles ?? 0 }}</h3>
                    <small class="text-primary fw-semibold"><i class="bx bx-car"></i> Kendaraan</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Dashboard Content -->
    <div class="row">
        <!-- Kendaraan Dipinjam -->
        <div class="col-12 col-lg-8 order-2 order-md-3 order-lg-2 mb-4">
            <div class="card">
                <div class="row row-bordered g-0">
                    <div class="col-md-8">
                        <h5 class="card-header m-0 me-2 pb-3">
                            <i class="bx bx-car me-2"></i>Kendaraan Sedang Dipinjam
                        </h5>
                        <div class="px-2">
                            @if($borrowedNotReturnedVehicles->count() > 0)
                                @foreach($borrowedNotReturnedVehicles->take(3) as $loan)
                                @php
                                    $returnDate = $loan->return_date ? \Carbon\Carbon::parse($loan->return_date) : null;
                                    $isOverdue = $returnDate && $returnDate->isPast();
                                @endphp
                                <div class="d-flex justify-content-between align-items-center mb-3 p-3 border rounded {{ $isOverdue ? 'border-danger' : 'border-warning' }}">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar flex-shrink-0 me-3">
                                            <span class="avatar-initial rounded bg-label-primary">
                                                <i class="bx bx-car"></i>
                                            </span>
                                        </div>
                                        <div>
                                            <h6 class="mb-0">{{ $loan->vehicle->license_plate ?? '-' }}</h6>
                                            <small class="text-muted">{{ $loan->borrower_name }}</small>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        @if($isOverdue)
                                            <span class="badge bg-danger">Terlambat</span>
                                        @else
                                            <span class="badge bg-warning">Dipinjam</span>
                                        @endif
                                        <div class="mt-1">
                                            <small class="text-muted">Kembali: {{ $returnDate ? $returnDate->format('d/m/Y') : '-' }}</small>
                                        </div>
                                    </div>
                                </div>
                                @endforeach

                                @if($borrowedNotReturnedVehicles->count() > 3)
                                <div class="text-center">
                                    <a href="{{ route('loans.index', ['status' => 'borrowed']) }}" class="btn btn-sm btn-outline-primary">
                                        Lihat Semua ({{ $borrowedNotReturnedVehicles->count() }} kendaraan)
                                    </a>
                                </div>
                                @endif
                            @else
                                <div class="text-center py-4">
                                    <i class="bx bx-check-circle text-success" style="font-size: 3rem;"></i>
                                    <h6 class="mt-2">Semua Kendaraan Tersedia</h6>
                                    <p class="text-muted">Tidak ada kendaraan yang sedang dipinjam</p>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card-body">
                            <div class="text-center">
                                <h3 class="card-title mb-2">{{ $borrowedNotReturnedVehicles->count() }}</h3>
                                <span class="d-block mb-1">Kendaraan Dipinjam</span>
                                @if(auth()->user()->isAdmin() || auth()->user()->isHolding())
                                    <small class="text-muted">Semua Cabang</small>
                                @else
                                    <small class="text-muted">{{ auth()->user()->branch->name ?? 'Cabang Anda' }}</small>
                                @endif
                            </div>

                            <div class="mt-4">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Tersedia</span>
                                    <span class="fw-semibold">{{ $availableVehicles ?? 0 }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Dipinjam</span>
                                    <span class="fw-semibold">{{ $borrowedVehicles ?? 0 }}</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Total</span>
                                    <span class="fw-semibold">{{ $totalVehicles ?? 0 }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-12 col-md-8 col-lg-4 order-3 order-md-2">
            <div class="row">
                <!-- Recent Activity -->
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h5 class="card-title m-0 me-2">Peminjaman Terbaru</h5>
                        </div>
                        <div class="card-body">
                            <ul class="p-0 m-0">
                                @if(isset($recentLoans) && $recentLoans->count() > 0)
                                    @foreach($recentLoans->take(3) as $loan)
                                    <li class="d-flex mb-4 pb-1">
                                        <div class="avatar flex-shrink-0 me-3">
                                            <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-car"></i></span>
                                        </div>
                                        <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                            <div class="me-2">
                                                <h6 class="mb-0">{{ $loan->vehicle->license_plate ?? 'N/A' }}</h6>
                                                <small class="text-muted">{{ $loan->borrower_name ?? 'N/A' }}</small>
                                            </div>
                                            <div class="user-progress">
                                                @if($loan->status === 'pending')
                                                    <span class="badge bg-warning">Pending</span>
                                                @elseif($loan->status === 'approved')
                                                    <span class="badge bg-success">Approved</span>
                                                @elseif($loan->status === 'borrowed')
                                                    <span class="badge bg-info">Dipinjam</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ ucfirst($loan->status ?? 'unknown') }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </li>
                                    @endforeach
                                @else
                                    <li class="text-center text-muted py-3">
                                        <i class="bx bx-info-circle"></i> Belum ada peminjaman
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


