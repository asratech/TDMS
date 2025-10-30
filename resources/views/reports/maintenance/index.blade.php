@extends('layouts.sneat')

@section('title', 'Laporan Maintenance Kendaraan')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold py-3 mb-0">
            <span class="text-muted fw-light">Laporan /</span> Maintenance Kendaraan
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
                            <i class="bx bx-wrench fs-4"></i>
                        </span>
                    </div>
                    <h4 class="mb-1">{{ $statistics['total'] }}</h4>
                    <small class="text-muted">Total</small>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 col-6 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <div class="avatar mx-auto mb-2">
                        <span class="avatar-initial rounded bg-label-warning">
                            <i class="bx bx-time fs-4"></i>
                        </span>
                    </div>
                    <h4 class="mb-1">{{ $statistics['scheduled'] }}</h4>
                    <small class="text-muted">Terjadwal</small>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 col-6 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <div class="avatar mx-auto mb-2">
                        <span class="avatar-initial rounded bg-label-info">
                            <i class="bx bx-play fs-4"></i>
                        </span>
                    </div>
                    <h4 class="mb-1">{{ $statistics['in_progress'] }}</h4>
                    <small class="text-muted">Dikerjakan</small>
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
                    <h4 class="mb-1">{{ $statistics['completed'] }}</h4>
                    <small class="text-muted">Selesai</small>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 col-6 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <div class="avatar mx-auto mb-2">
                        <span class="avatar-initial rounded bg-label-danger">
                            <i class="bx bx-x fs-4"></i>
                        </span>
                    </div>
                    <h4 class="mb-1">{{ $statistics['overdue'] }}</h4>
                    <small class="text-muted">Terlambat</small>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 col-6 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <div class="avatar mx-auto mb-2">
                        <span class="avatar-initial rounded bg-label-dark">
                            <i class="bx bx-money fs-4"></i>
                        </span>
                    </div>
                    <h4 class="mb-1">{{ number_format($statistics['total_cost'] / 1000000, 1) }}M</h4>
                    <small class="text-muted">Total Biaya</small>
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
            <form method="GET" action="{{ route('reports.maintenance.index') }}" id="filterForm" class="row g-3">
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
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="scheduled" {{ request('status') === 'scheduled' ? 'selected' : '' }}>Terjadwal</option>
                        <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>Dikerjakan</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Tipe</label>
                    <select name="type" class="form-select">
                        <option value="">Semua Tipe</option>
                        <option value="scheduled" {{ request('type') === 'scheduled' ? 'selected' : '' }}>Terjadwal</option>
                        <option value="emergency" {{ request('type') === 'emergency' ? 'selected' : '' }}>Darurat</option>
                        <option value="repair" {{ request('type') === 'repair' ? 'selected' : '' }}>Perbaikan</option>
                        <option value="inspection" {{ request('type') === 'inspection' ? 'selected' : '' }}>Inspeksi</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Prioritas</label>
                    <select name="priority" class="form-select">
                        <option value="">Semua Prioritas</option>
                        <option value="low" {{ request('priority') === 'low' ? 'selected' : '' }}>Rendah</option>
                        <option value="medium" {{ request('priority') === 'medium' ? 'selected' : '' }}>Sedang</option>
                        <option value="high" {{ request('priority') === 'high' ? 'selected' : '' }}>Tinggi</option>
                        <option value="urgent" {{ request('priority') === 'urgent' ? 'selected' : '' }}>Mendesak</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Sampai Tanggal</label>
                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Pencarian</label>
                    <input type="text" name="search" class="form-control" placeholder="Cari nomor, judul, vendor, plat..." value="{{ request('search') }}">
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

    {{-- Maintenance Report Table --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Laporan Maintenance</h5>
            <span class="badge bg-primary">{{ $maintenances->total() }} Total</span>
        </div>
        <div class="card-body p-0">
            @if($maintenances->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>No. Maintenance</th>
                                <th>Kendaraan</th>
                                <th>Judul</th>
                                <th>Tipe</th>
                                <th>Status</th>
                                <th>Prioritas</th>
                                <th>Tanggal</th>
                                <th>Biaya</th>
                                <th>Vendor</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($maintenances as $maintenance)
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
                                            <strong>{{ $maintenance->vehicle->license_plate }}</strong>
                                            <small class="text-muted d-block">{{ $maintenance->vehicle->vehicle_type }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ $maintenance->title }}</strong>
                                            @if($maintenance->problem_description)
                                                <small class="text-muted d-block">{{ Str::limit($maintenance->problem_description, 40) }}</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>{!! $maintenance->type_badge !!}</td>
                                    <td>{!! $maintenance->status_badge !!}</td>
                                    <td>{!! $maintenance->priority_badge !!}</td>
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
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                {{-- Pagination --}}
                @if($maintenances->hasPages())
                    <div class="card-footer">
                        {{ $maintenances->appends(request()->query())->links() }}
                    </div>
                @endif
            @else
                <div class="text-center py-4">
                    <i class="bx bx-search text-muted" style="font-size: 3rem;"></i>
                    <h6 class="text-muted mt-2">Tidak Ada Data</h6>
                    <p class="text-muted">Tidak ada data maintenance yang sesuai dengan filter yang dipilih.</p>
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
        const exportUrl = '{{ route("reports.maintenance.export") }}?' + params.toString();
        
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
        window.location.href = '{{ route("reports.maintenance.index") }}';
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
