@extends('layouts.sneat')

@section('title', 'Laporan - Peminjaman Test Drive')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Dashboard Laporan</h5>
            </div>
            <div class="card-body">
                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-lg-3 col-md-6 col-6 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="card-title d-flex align-items-start justify-content-between">
                                    <div class="avatar flex-shrink-0">
                                        <img src="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/assets/img/icons/unicons/chart-success.png" alt="chart success" class="rounded" />
                                    </div>
                                </div>
                                <span class="fw-semibold d-block mb-1">Total Kendaraan</span>
                                <h3 class="card-title mb-2">{{ $totalVehicles }}</h3>
                                <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> Semua Unit</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-6 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="card-title d-flex align-items-start justify-content-between">
                                    <div class="avatar flex-shrink-0">
                                        <img src="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/assets/img/icons/unicons/wallet-info.png" alt="Credit Card" class="rounded" />
                                    </div>
                                </div>
                                <span>Kendaraan Ready</span>
                                <h3 class="card-title text-nowrap mb-1">{{ $availableVehicles }}</h3>
                                <small class="text-success fw-semibold"><i class="bx bx-check-circle"></i> Tersedia</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-6 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="card-title d-flex align-items-start justify-content-between">
                                    <div class="avatar flex-shrink-0">
                                        <img src="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/assets/img/icons/unicons/paypal.png" alt="Credit Card" class="rounded" />
                                    </div>
                                </div>
                                <span class="d-block mb-1">Kendaraan Dipinjam</span>
                                <h3 class="card-title text-nowrap mb-2">{{ $borrowedVehicles }}</h3>
                                <small class="text-warning fw-semibold"><i class="bx bx-time"></i> Sedang Dipinjam</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-6 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="card-title d-flex align-items-start justify-content-between">
                                    <div class="avatar flex-shrink-0">
                                        <img src="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/assets/img/icons/unicons/cc-primary.png" alt="Credit Card" class="rounded" />
                                    </div>
                                </div>
                                <span class="fw-semibold d-block mb-1">Maintenance</span>
                                <h3 class="card-title mb-2">{{ $maintenanceVehicles }}</h3>
                                <small class="text-danger fw-semibold"><i class="bx bx-wrench"></i> Dalam Perbaikan</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Report Menu Cards -->
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="avatar me-3">
                                        <span class="avatar-initial rounded bg-label-primary">
                                            <i class="bx bx-car bx-sm"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <h5 class="mb-0">Laporan Status Kendaraan</h5>
                                        <small class="text-muted">Lihat status kendaraan ready, dipinjam, dan maintenance</small>
                                    </div>
                                </div>
                                <p class="mb-3">
                                    Laporan lengkap status semua kendaraan berdasarkan cabang dengan detail informasi kendaraan.
                                </p>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('reports.vehicle-status') }}" class="btn btn-primary">
                                        <i class="bx bx-show me-1"></i>
                                        Lihat Laporan
                                    </a>
                                    <a href="{{ route('reports.export.vehicle-status') }}" class="btn btn-outline-primary">
                                        <i class="bx bx-download me-1"></i>
                                        Export CSV
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="avatar me-3">
                                        <span class="avatar-initial rounded bg-label-success">
                                            <i class="bx bx-file bx-sm"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <h5 class="mb-0">Laporan Peminjaman</h5>
                                        <small class="text-muted">Laporan peminjaman berdasarkan cabang dan periode tanggal</small>
                                    </div>
                                </div>
                                <p class="mb-3">
                                    Laporan detail peminjaman kendaraan dengan filter cabang dan range tanggal yang dapat disesuaikan.
                                </p>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('reports.loan-report') }}" class="btn btn-success">
                                        <i class="bx bx-show me-1"></i>
                                        Lihat Laporan
                                    </a>
                                    <a href="{{ route('reports.export.loan-report') }}" class="btn btn-outline-success">
                                        <i class="bx bx-download me-1"></i>
                                        Export CSV
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="avatar me-3">
                                        <span class="avatar-initial rounded bg-label-warning">
                                            <i class="bx bx-wrench bx-sm"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <h5 class="mb-0">Laporan Maintenance</h5>
                                        <small class="text-muted">Laporan maintenance kendaraan dengan filter lengkap</small>
                                    </div>
                                </div>
                                <p class="mb-3">
                                    Laporan detail maintenance kendaraan dengan filter status, tipe, prioritas, dan periode tanggal.
                                </p>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('reports.maintenance.index') }}" class="btn btn-warning">
                                        <i class="bx bx-show me-1"></i>
                                        Lihat Laporan
                                    </a>
                                    <a href="{{ route('reports.maintenance.export') }}" class="btn btn-outline-warning">
                                        <i class="bx bx-download me-1"></i>
                                        Export Excel
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="avatar me-3">
                                        <span class="avatar-initial rounded bg-label-info">
                                            <i class="bx bx-undo bx-sm"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <h5 class="mb-0">Laporan Pengembalian</h5>
                                        <small class="text-muted">Laporan pengembalian kendaraan dengan analisis keterlambatan</small>
                                    </div>
                                </div>
                                <p class="mb-3">
                                    Laporan detail pengembalian kendaraan dengan filter kondisi, keterlambatan, dan periode tanggal.
                                </p>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('reports.returns.index') }}" class="btn btn-info">
                                        <i class="bx bx-show me-1"></i>
                                        Lihat Laporan
                                    </a>
                                    <a href="{{ route('reports.returns.export') }}" class="btn btn-outline-info">
                                        <i class="bx bx-download me-1"></i>
                                        Export Excel
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Info -->
                <div class="row">
                    <div class="col-12">
                        <div class="card bg-primary">
                            <div class="card-body text-white">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <h5 class="text-white mb-2">Fitur Laporan</h5>
                                        <p class="mb-0">
                                            Sistem laporan menyediakan data real-time dengan filter berdasarkan cabang dan periode tanggal.
                                            Semua laporan dapat di-export ke format CSV untuk analisis lebih lanjut.
                                        </p>
                                    </div>
                                    <div class="col-md-4 text-center">
                                        <i class="bx bx-bar-chart-alt-2" style="font-size: 4rem; opacity: 0.3;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
