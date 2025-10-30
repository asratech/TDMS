@extends('layouts.sneat')

@section('title', 'Maintenance Kendaraan')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold py-3 mb-0">
            <span class="text-muted fw-light">Maintenance /</span> Daftar Maintenance
        </h4>
        <a href="{{ route('maintenances.create') }}" class="btn btn-primary">
            <i class="bx bx-plus me-2"></i>
            Tambah Maintenance
        </a>
    </div>

    {{-- Statistics Cards --}}
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 col-sm-6 mb-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div class="card-info">
                            <p class="card-text">Total</p>
                            <div class="d-flex align-items-end mb-2">
                                <h4 class="card-title mb-0 me-2">{{ $stats['total'] }}</h4>
                            </div>
                        </div>
                        <div class="card-icon">
                            <span class="badge bg-label-primary rounded p-2">
                                <i class="bx bx-wrench bx-sm"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 mb-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div class="card-info">
                            <p class="card-text">Terjadwal</p>
                            <div class="d-flex align-items-end mb-2">
                                <h4 class="card-title mb-0 me-2">{{ $stats['scheduled'] }}</h4>
                            </div>
                        </div>
                        <div class="card-icon">
                            <span class="badge bg-label-warning rounded p-2">
                                <i class="bx bx-calendar bx-sm"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 mb-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div class="card-info">
                            <p class="card-text">On-Progress</p>
                            <div class="d-flex align-items-end mb-2">
                                <h4 class="card-title mb-0 me-2">{{ $stats['in_progress'] }}</h4>
                            </div>
                        </div>
                        <div class="card-icon">
                            <span class="badge bg-label-info rounded p-2">
                                <i class="bx bx-cog bx-sm"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 mb-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div class="card-info">
                            <p class="card-text">Terlambat</p>
                            <div class="d-flex align-items-end mb-2">
                                <h4 class="card-title mb-0 me-2 text-danger">{{ $stats['overdue'] }}</h4>
                            </div>
                        </div>
                        <div class="card-icon">
                            <span class="badge bg-label-danger rounded p-2">
                                <i class="bx bx-error-circle bx-sm"></i>
                            </span>
                        </div>
                    </div>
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
            <form method="GET" action="{{ route('maintenances.index') }}" class="row g-3">
                <div class="col-md-2">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="scheduled" {{ request('status') === 'scheduled' ? 'selected' : '' }}>Terjadwal</option>
                        <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>Sedang Dikerjakan</option>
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
                    <label class="form-label">Kendaraan</label>
                    <select name="vehicle_id" class="form-select">
                        <option value="">Semua Kendaraan</option>
                        @foreach($vehicles as $vehicle)
                            <option value="{{ $vehicle->id }}" {{ request('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                {{ $vehicle->license_plate }} - {{ $vehicle->vehicle_type }}
                                @if($vehicle->status !== 'available')
                                    ({{ ucfirst($vehicle->status) }})
                                @endif
                            </option>
                        @endforeach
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
                <div class="col-md-8">
                    <label class="form-label">Pencarian</label>
                    <input type="text" name="search" class="form-control" placeholder="Cari nomor maintenance, judul, vendor, atau plat nomor..." value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-search me-1"></i>Cari
                        </button>
                        <a href="{{ route('maintenances.index') }}" class="btn btn-outline-secondary">
                            <i class="bx bx-refresh me-1"></i>Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Maintenance List --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Daftar Maintenance</h5>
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
                                <th>Prioritas</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Estimasi Biaya</th>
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
                                            {{ $maintenance->title }}
                                            @if($maintenance->vendor_name)
                                                <small class="text-muted d-block">Vendor: {{ $maintenance->vendor_name }}</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>{!! $maintenance->type_badge !!}</td>
                                    <td>{!! $maintenance->priority_badge !!}</td>
                                    <td>
                                        <small class="text-muted">{{ $maintenance->scheduled_date->format('d/m/Y') }}</small>
                                        @if($maintenance->start_date)
                                            <small class="text-success d-block">Mulai: {{ $maintenance->start_date->format('d/m/Y') }}</small>
                                        @endif
                                        @if($maintenance->completion_date)
                                            <small class="text-info d-block">Selesai: {{ $maintenance->completion_date->format('d/m/Y') }}</small>
                                        @endif
                                    </td>
                                    <td>{!! $maintenance->status_badge !!}</td>
                                    <td>
                                        @if($maintenance->cost_estimate)
                                            <span class="text-primary">Rp {{ number_format($maintenance->cost_estimate, 0, ',', '.') }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                        @if($maintenance->actual_cost)
                                            <small class="text-success d-block">Aktual: Rp {{ number_format($maintenance->actual_cost, 0, ',', '.') }}</small>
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
                                                @if($maintenance->status === 'scheduled')
                                                    <li>
                                                        <form action="{{ route('maintenances.start', $maintenance) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="dropdown-item text-success">
                                                                <i class="bx bx-play me-2"></i>Mulai Maintenance
                                                            </button>
                                                        </form>
                                                    </li>
                                                @endif
                                                @if($maintenance->status === 'in_progress')
                                                    <li>
                                                        <a class="dropdown-item text-info" href="#" data-bs-toggle="modal" data-bs-target="#completeModal{{ $maintenance->id }}">
                                                            <i class="bx bx-check me-2"></i>Selesaikan
                                                        </a>
                                                    </li>
                                                @endif
                                                @if(in_array($maintenance->status, ['scheduled', 'in_progress']))
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <form action="{{ route('maintenances.cancel', $maintenance) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Yakin ingin membatalkan maintenance ini?')">
                                                                <i class="bx bx-x me-2"></i>Batalkan
                                                            </button>
                                                        </form>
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
                        {{ $maintenances->links() }}
                    </div>
                @endif
            @else
                <div class="text-center py-4">
                    <i class="bx bx-wrench text-muted" style="font-size: 3rem;"></i>
                    <h6 class="text-muted mt-2">Tidak Ada Data</h6>
                    <p class="text-muted">Belum ada maintenance yang terdaftar.</p>
                    <a href="{{ route('maintenances.create') }}" class="btn btn-primary">
                        <i class="bx bx-plus me-2"></i>Tambah Maintenance Pertama
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Complete Modals --}}
@foreach($maintenances as $maintenance)
    @if($maintenance->status === 'in_progress')
        <div class="modal fade" id="completeModal{{ $maintenance->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Selesaikan Maintenance</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('maintenances.complete', $maintenance) }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Biaya Aktual</label>
                                <input type="number" name="actual_cost" class="form-control" step="0.01" min="0">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Catatan Penyelesaian <span class="text-danger">*</span></label>
                                <textarea name="completion_notes" class="form-control" rows="3" required></textarea>
                            </div>
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_warranty" id="warranty{{ $maintenance->id }}">
                                    <label class="form-check-label" for="warranty{{ $maintenance->id }}">
                                        Ada Garansi
                                    </label>
                                </div>
                            </div>
                            <div class="mb-3" id="warrantyDate{{ $maintenance->id }}" style="display: none;">
                                <label class="form-label">Garansi Sampai</label>
                                <input type="date" name="warranty_until" class="form-control">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success">Selesaikan Maintenance</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endforeach

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle warranty checkbox
    @foreach($maintenances as $maintenance)
        @if($maintenance->status === 'in_progress')
            document.getElementById('warranty{{ $maintenance->id }}').addEventListener('change', function() {
                const warrantyDate = document.getElementById('warrantyDate{{ $maintenance->id }}');
                if (this.checked) {
                    warrantyDate.style.display = 'block';
                } else {
                    warrantyDate.style.display = 'none';
                }
            });
        @endif
    @endforeach
});
</script>
@endsection
