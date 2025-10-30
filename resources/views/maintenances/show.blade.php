@extends('layouts.sneat')

@section('title', 'Detail Maintenance')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold py-3 mb-0">
            <span class="text-muted fw-light">Maintenance /</span> {{ $maintenance->maintenance_number }}
        </h4>
        <div class="d-flex gap-2">
            @if($maintenance->status === 'scheduled')
                <form action="{{ route('maintenances.start', $maintenance) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-success btn-sm">
                        <i class="bx bx-play me-2"></i>Mulai Maintenance
                    </button>
                </form>
            @endif
            
            @if($maintenance->status === 'in_progress')
                <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#completeModal">
                    <i class="bx bx-check me-2"></i>Selesaikan
                </button>
            @endif
            
            @if($maintenance->status !== 'completed')
                <a href="{{ route('maintenances.edit', $maintenance) }}" class="btn btn-warning btn-sm">
                    <i class="bx bx-edit me-2"></i>Edit
                </a>
            @endif
            
            <a href="{{ route('maintenances.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bx bx-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    {{-- Status Alert --}}
    @if($maintenance->isOverdue())
        <div class="alert alert-danger d-flex align-items-center mb-4">
            <i class="bx bx-error-circle fs-4 me-3"></i>
            <div>
                <h6 class="alert-heading mb-1">Maintenance Terlambat</h6>
                <p class="mb-0">
                    Maintenance ini sudah melewati tanggal yang dijadwalkan 
                    ({{ $maintenance->scheduled_date->format('d/m/Y') }}).
                </p>
            </div>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-8">
            {{-- Maintenance Info --}}
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-info-circle me-2"></i>
                        Informasi Maintenance
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold" style="width: 40%;">No. Maintenance:</td>
                                    <td>{{ $maintenance->maintenance_number }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Kendaraan:</td>
                                    <td>
                                        <a href="{{ route('master.vehicles.show', $maintenance->vehicle) }}" class="text-primary">
                                            {{ $maintenance->vehicle->license_plate }}
                                        </a>
                                        <small class="text-muted d-block">{{ $maintenance->vehicle->vehicle_type }}</small>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Judul:</td>
                                    <td>{{ $maintenance->title }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Tipe:</td>
                                    <td>{!! $maintenance->type_badge !!}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Prioritas:</td>
                                    <td>{!! $maintenance->priority_badge !!}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold" style="width: 40%;">Status:</td>
                                    <td>{!! $maintenance->status_badge !!}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Tanggal Dijadwalkan:</td>
                                    <td>{{ $maintenance->scheduled_date->format('d/m/Y') }}</td>
                                </tr>
                                @if($maintenance->start_date)
                                    <tr>
                                        <td class="fw-bold">Tanggal Mulai:</td>
                                        <td class="text-success">{{ $maintenance->start_date->format('d/m/Y') }}</td>
                                    </tr>
                                @endif
                                @if($maintenance->completion_date)
                                    <tr>
                                        <td class="fw-bold">Tanggal Selesai:</td>
                                        <td class="text-info">{{ $maintenance->completion_date->format('d/m/Y') }}</td>
                                    </tr>
                                @endif
                                @if($maintenance->duration)
                                    <tr>
                                        <td class="fw-bold">Durasi:</td>
                                        <td>{{ $maintenance->duration }} hari</td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-12">
                            <h6 class="fw-bold">Deskripsi Maintenance:</h6>
                            <p class="text-muted">{{ $maintenance->description }}</p>
                        </div>
                    </div>

                    @if($maintenance->problem_description)
                        <div class="row">
                            <div class="col-12">
                                <h6 class="fw-bold">Deskripsi Masalah:</h6>
                                <p class="text-muted">{{ $maintenance->problem_description }}</p>
                            </div>
                        </div>
                    @endif

                    @if($maintenance->notes)
                        <div class="row">
                            <div class="col-12">
                                <h6 class="fw-bold">Catatan:</h6>
                                <p class="text-muted">{{ $maintenance->notes }}</p>
                            </div>
                        </div>
                    @endif

                    @if($maintenance->completion_notes)
                        <div class="row">
                            <div class="col-12">
                                <div class="alert alert-success">
                                    <h6 class="fw-bold">Catatan Penyelesaian:</h6>
                                    <p class="mb-0">{{ $maintenance->completion_notes }}</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Cost Information --}}
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-money me-2"></i>
                        Informasi Biaya
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-4">
                            <div class="border rounded p-3">
                                <h5 class="text-primary mb-1">
                                    @if($maintenance->cost_estimate)
                                        Rp {{ number_format($maintenance->cost_estimate, 0, ',', '.') }}
                                    @else
                                        -
                                    @endif
                                </h5>
                                <small class="text-muted">Estimasi Biaya</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="border rounded p-3">
                                <h5 class="text-success mb-1">
                                    @if($maintenance->actual_cost)
                                        Rp {{ number_format($maintenance->actual_cost, 0, ',', '.') }}
                                    @else
                                        -
                                    @endif
                                </h5>
                                <small class="text-muted">Biaya Aktual</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="border rounded p-3">
                                @php
                                    $variance = 0;
                                    $varianceClass = 'text-muted';
                                    if ($maintenance->cost_estimate && $maintenance->actual_cost) {
                                        $variance = $maintenance->actual_cost - $maintenance->cost_estimate;
                                        $varianceClass = $variance > 0 ? 'text-danger' : ($variance < 0 ? 'text-success' : 'text-muted');
                                    }
                                @endphp
                                <h5 class="{{ $varianceClass }} mb-1">
                                    @if($variance != 0)
                                        {{ $variance > 0 ? '+' : '' }}Rp {{ number_format($variance, 0, ',', '.') }}
                                    @else
                                        -
                                    @endif
                                </h5>
                                <small class="text-muted">Selisih</small>
                            </div>
                        </div>
                    </div>

                    @if($maintenance->current_km)
                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <i class="bx bx-trip me-2"></i>
                                    <strong>KM Saat Maintenance:</strong> {{ number_format($maintenance->current_km) }} km
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Vendor Information --}}
            @if($maintenance->vendor_name)
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bx bx-store me-2"></i>
                            Informasi Vendor
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="fw-bold">Nama Vendor:</h6>
                                <p class="text-muted">{{ $maintenance->vendor_name }}</p>
                            </div>
                            @if($maintenance->vendor_contact)
                                <div class="col-md-6">
                                    <h6 class="fw-bold">Kontak:</h6>
                                    <p class="text-muted">{{ $maintenance->vendor_contact }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            {{-- Timeline --}}
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="bx bx-time me-2"></i>
                        Timeline
                    </h6>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Maintenance Dibuat</h6>
                                <p class="text-muted mb-1">{{ $maintenance->created_at->format('d/m/Y H:i') }}</p>
                                <small class="text-muted">Oleh: {{ $maintenance->user->name }}</small>
                            </div>
                        </div>

                        @if($maintenance->start_date)
                            <div class="timeline-item">
                                <div class="timeline-marker bg-success"></div>
                                <div class="timeline-content">
                                    <h6 class="mb-1">Maintenance Dimulai</h6>
                                    <p class="text-muted mb-0">{{ $maintenance->start_date->format('d/m/Y') }}</p>
                                </div>
                            </div>
                        @endif

                        @if($maintenance->completion_date)
                            <div class="timeline-item">
                                <div class="timeline-marker bg-info"></div>
                                <div class="timeline-content">
                                    <h6 class="mb-1">Maintenance Selesai</h6>
                                    <p class="text-muted mb-1">{{ $maintenance->completion_date->format('d/m/Y') }}</p>
                                    @if($maintenance->completedBy)
                                        <small class="text-muted">Oleh: {{ $maintenance->completedBy->name }}</small>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Warranty Info --}}
            @if($maintenance->is_warranty && $maintenance->warranty_until)
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="card-title mb-0">
                            <i class="bx bx-shield me-2"></i>
                            Informasi Garansi
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-success">
                            <h6 class="alert-heading">
                                <i class="bx bx-check-shield me-2"></i>
                                Bergaransi
                            </h6>
                            <p class="mb-0">
                                Garansi berlaku sampai: 
                                <strong>{{ $maintenance->warranty_until->format('d/m/Y') }}</strong>
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Actions --}}
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="bx bx-cog me-2"></i>
                        Aksi
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @if($maintenance->status === 'scheduled')
                            <form action="{{ route('maintenances.start', $maintenance) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="bx bx-play me-2"></i>Mulai Maintenance
                                </button>
                            </form>
                        @endif
                        
                        @if($maintenance->status === 'in_progress')
                            <button type="button" class="btn btn-info w-100" data-bs-toggle="modal" data-bs-target="#completeModal">
                                <i class="bx bx-check me-2"></i>Selesaikan Maintenance
                            </button>
                        @endif
                        
                        @if($maintenance->status !== 'completed')
                            <a href="{{ route('maintenances.edit', $maintenance) }}" class="btn btn-warning w-100">
                                <i class="bx bx-edit me-2"></i>Edit Maintenance
                            </a>
                        @endif
                        
                        @if(in_array($maintenance->status, ['scheduled', 'in_progress']))
                            <form action="{{ route('maintenances.cancel', $maintenance) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Yakin ingin membatalkan maintenance ini?')">
                                    <i class="bx bx-x me-2"></i>Batalkan Maintenance
                                </button>
                            </form>
                        @endif
                        
                        <a href="{{ route('maintenances.index') }}" class="btn btn-outline-secondary w-100">
                            <i class="bx bx-arrow-left me-2"></i>Kembali ke Daftar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Complete Modal --}}
@if($maintenance->status === 'in_progress')
    <div class="modal fade" id="completeModal" tabindex="-1">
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
                            <label class="form-label">Biaya Aktual (Rp)</label>
                            <input type="number" name="actual_cost" class="form-control" step="0.01" min="0" 
                                   value="{{ $maintenance->cost_estimate }}" placeholder="0">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Catatan Penyelesaian <span class="text-danger">*</span></label>
                            <textarea name="completion_notes" class="form-control" rows="3" required 
                                      placeholder="Jelaskan hasil maintenance dan kondisi kendaraan setelah maintenance..."></textarea>
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_warranty" id="warranty">
                                <label class="form-check-label" for="warranty">
                                    Ada Garansi
                                </label>
                            </div>
                        </div>
                        <div class="mb-3" id="warrantyDate" style="display: none;">
                            <label class="form-label">Garansi Sampai</label>
                            <input type="date" name="warranty_until" class="form-control" min="{{ now()->addDays(1)->format('Y-m-d') }}">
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

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e9ecef;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-marker {
    position: absolute;
    left: -22px;
    top: 5px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 2px solid #fff;
    box-shadow: 0 0 0 2px #e9ecef;
}

.timeline-content {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    border-left: 3px solid #dee2e6;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle warranty checkbox
    const warrantyCheckbox = document.getElementById('warranty');
    const warrantyDate = document.getElementById('warrantyDate');
    
    if (warrantyCheckbox && warrantyDate) {
        warrantyCheckbox.addEventListener('change', function() {
            if (this.checked) {
                warrantyDate.style.display = 'block';
            } else {
                warrantyDate.style.display = 'none';
            }
        });
    }
});
</script>
@endsection
