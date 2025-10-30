@extends('layouts.sneat')

@section('title', 'Laporan Pengembalian Kendaraan')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold py-3 mb-0">
            <span class="text-muted fw-light">Laporan /</span> Pengembalian Kendaraan
        </h4>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-success" id="exportExcel">
                <i class="bx bx-download me-2"></i>
                Export Excel
            </button>
            <button type="button" class="btn btn-outline-secondary" id="resetFilters">
                <i class="bx bx-refresh me-2"></i>
                Reset Filter
            </button>
        </div>
    </div>

    {{-- Statistics Cards --}}
    <div class="row mb-4">
        <div class="col-lg-2 col-md-4 col-6 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <div class="avatar mx-auto mb-2">
                        <span class="avatar-initial rounded bg-label-primary">
                            <i class="bx bx-undo fs-4"></i>
                        </span>
                    </div>
                    <h4 class="mb-1">{{ $statistics['total'] }}</h4>
                    <small class="text-muted">Total Pengembalian</small>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 col-6 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <div class="avatar mx-auto mb-2">
                        <span class="avatar-initial rounded bg-label-success">
                            <i class="bx bx-check fs-4"></i>
                        </span>
                    </div>
                    <h4 class="mb-1">{{ $statistics['on_time'] }}</h4>
                    <small class="text-muted">Tepat Waktu</small>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 col-6 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <div class="avatar mx-auto mb-2">
                        <span class="avatar-initial rounded bg-label-danger">
                            <i class="bx bx-time fs-4"></i>
                        </span>
                    </div>
                    <h4 class="mb-1">{{ $statistics['late'] }}</h4>
                    <small class="text-muted">Terlambat</small>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 col-6 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <div class="avatar mx-auto mb-2">
                        <span class="avatar-initial rounded bg-label-info">
                            <i class="bx bx-shield-check fs-4"></i>
                        </span>
                    </div>
                    <h4 class="mb-1">{{ $statistics['good_condition'] }}</h4>
                    <small class="text-muted">Kondisi Baik</small>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 col-6 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <div class="avatar mx-auto mb-2">
                        <span class="avatar-initial rounded bg-label-warning">
                            <i class="bx bx-error fs-4"></i>
                        </span>
                    </div>
                    <h4 class="mb-1">{{ $statistics['damaged_condition'] + $statistics['needs_repair'] }}</h4>
                    <small class="text-muted">Perlu Perbaikan</small>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 col-6 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <div class="avatar mx-auto mb-2">
                        <span class="avatar-initial rounded bg-label-dark">
                            <i class="bx bx-trip fs-4"></i>
                        </span>
                    </div>
                    <h4 class="mb-1">{{ number_format($statistics['total_distance']) }}</h4>
                    <small class="text-muted">Total KM</small>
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
            <form method="GET" action="{{ route('reports.returns.index') }}" id="filterForm" class="row g-3">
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
                    <label class="form-label">Kendaraan</label>
                    <select name="vehicle_id" class="form-select">
                        <option value="">Semua Kendaraan</option>
                        @foreach($vehicles as $vehicle)
                            <option value="{{ $vehicle->id }}" {{ request('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                {{ $vehicle->license_plate }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Peminjam</label>
                    <select name="user_id" class="form-select">
                        <option value="">Semua Peminjam</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Kondisi Kembali</label>
                    <select name="vehicle_condition" class="form-select">
                        <option value="">Semua Kondisi</option>
                        <option value="good" {{ request('vehicle_condition') === 'good' ? 'selected' : '' }}>Baik</option>
                        <option value="damaged" {{ request('vehicle_condition') === 'damaged' ? 'selected' : '' }}>Rusak</option>
                        <option value="needs_repair" {{ request('vehicle_condition') === 'needs_repair' ? 'selected' : '' }}>Perlu Perbaikan</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Tanggal Kembali Dari</label>
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Tanggal Kembali Sampai</label>
                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Tanggal Pinjam Dari</label>
                    <input type="date" name="loan_date_from" class="form-control" value="{{ request('loan_date_from') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Tanggal Pinjam Sampai</label>
                    <input type="date" name="loan_date_to" class="form-control" value="{{ request('loan_date_to') }}">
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

    {{-- Return Report Table --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Laporan Pengembalian</h5>
            <span class="badge bg-primary">{{ $returns->total() }} Total</span>
        </div>
        <div class="card-body p-0">
            @if($returns->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>No. Peminjaman</th>
                                <th>Kendaraan</th>
                                <th>Peminjam</th>
                                <th>Tujuan</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Kondisi</th>
                                <th>Jarak</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($returns as $return)
                                @php
                                    $isLate = $return->actual_return_date && $return->return_date && $return->actual_return_date->gt($return->return_date);
                                    $duration = $return->actual_return_date && $return->loan_date ? $return->actual_return_date->diffInDays($return->loan_date) : 0;
                                @endphp
                                <tr class="{{ $isLate ? 'table-warning' : '' }}">
                                    <td>
                                        <a href="{{ route('loans.show', $return) }}" class="text-primary fw-semibold">
                                            {{ $return->loan_number }}
                                        </a>
                                        @if($isLate)
                                            <span class="badge bg-danger ms-1" style="font-size: 0.6rem;">Terlambat</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ $return->vehicle->license_plate }}</strong>
                                            <small class="text-muted d-block">{{ $return->vehicle->vehicle_type }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ $return->user->name }}</strong>
                                            <small class="text-muted d-block">{{ $return->branch->name }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ Str::limit($return->purpose, 30) }}</strong>
                                        </div>
                                    </td>
                                    <td>
                                        <small class="text-muted">Pinjam: {{ $return->loan_date ? $return->loan_date->format('d/m/Y') : '-' }}</small>
                                        <small class="text-info d-block">Rencana: {{ $return->return_date ? $return->return_date->format('d/m/Y') : '-' }}</small>
                                        <small class="text-success d-block">Kembali: {{ $return->actual_return_date ? $return->actual_return_date->format('d/m/Y H:i') : '-' }}</small>
                                        <small class="text-primary d-block">Durasi: {{ $duration }} hari</small>
                                    </td>
                                    <td>
                                        @if($isLate)
                                            <span class="badge bg-danger">Terlambat</span>
                                        @else
                                            <span class="badge bg-success">Tepat Waktu</span>
                                        @endif
                                    </td>
                                    <td>
                                        @switch($return->vehicle_condition)
                                            @case('good')
                                                <span class="badge bg-success">Baik</span>
                                                @break
                                            @case('damaged')
                                                <span class="badge bg-danger">Rusak</span>
                                                @break
                                            @case('needs_repair')
                                                <span class="badge bg-warning">Perlu Perbaikan</span>
                                                @break
                                            @default
                                                <span class="badge bg-secondary">-</span>
                                        @endswitch
                                    </td>
                                    <td>
                                        <strong>{{ number_format($return->distance_traveled ?? 0) }} KM</strong>
                                    </td>
                                    <td>
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                <i class="bx bx-dots-vertical-rounded"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('loans.show', $return) }}">
                                                        <i class="bx bx-show me-2"></i>Lihat Detail
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('returns.show', $return) }}">
                                                        <i class="bx bx-undo me-2"></i>Detail Pengembalian
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                {{-- Pagination --}}
                @if($returns->hasPages())
                    <div class="card-footer">
                        {{ $returns->appends(request()->query())->links() }}
                    </div>
                @endif
            @else
                <div class="text-center py-4">
                    <i class="bx bx-search text-muted" style="font-size: 3rem;"></i>
                    <h6 class="text-muted mt-2">Tidak Ada Data</h6>
                    <p class="text-muted">Tidak ada data pengembalian yang sesuai dengan filter yang dipilih.</p>
                    <button type="button" class="btn btn-outline-primary" id="resetFilters">
                        <i class="bx bx-refresh me-2"></i>Reset Filter
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Export Excel functionality
    document.getElementById('exportExcel').addEventListener('click', function() {
        const form = document.getElementById('filterForm');
        const formData = new FormData(form);
        const params = new URLSearchParams(formData);
        
        // Show loading
        this.innerHTML = '<i class="bx bx-loader-alt bx-spin me-2"></i>Mengunduh...';
        this.disabled = true;
        
        // Create download URL
        const exportUrl = '{{ route("reports.returns.export") }}?' + params.toString();
        
        // Create temporary link and trigger download
        const link = document.createElement('a');
        link.href = exportUrl;
        link.download = '';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        
        // Reset button
        setTimeout(() => {
            this.innerHTML = '<i class="bx bx-download me-2"></i>Export Excel';
            this.disabled = false;
        }, 2000);
    });

    // Reset filters functionality
    document.getElementById('resetFilters').addEventListener('click', function() {
        window.location.href = '{{ route("reports.returns.index") }}';
    });

    // Auto submit on filter change
    const filterSelects = document.querySelectorAll('#filterForm select, #filterForm input[type="date"]');
    filterSelects.forEach(select => {
        select.addEventListener('change', function() {
            document.getElementById('filterForm').submit();
        });
    });
});
</script>
@endpush
@endsection
