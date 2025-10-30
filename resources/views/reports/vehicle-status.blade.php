@extends('layouts.sneat')

@section('title', 'Laporan Status Kendaraan - Peminjaman Test Drive')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Laporan Status Kendaraan</h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('reports.index') }}" class="btn btn-secondary">
                        <i class="bx bx-arrow-back me-1"></i>
                        Kembali
                    </a>
                    <a href="{{ route('reports.export.vehicle-status', request()->query()) }}" class="btn btn-success">
                        <i class="bx bx-download me-1"></i>
                        Export CSV
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Filter Form -->
                <form method="GET" action="{{ route('reports.vehicle-status') }}" class="mb-4">
                    <div class="row">
                        <div class="col-md-6">
                            <label for="branch_id" class="form-label">Filter Cabang</label>
                            <select class="form-select" id="branch_id" name="branch_id">
                                <option value="">Semua Cabang</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}" {{ $branchId == $branch->id ? 'selected' : '' }}>
                                        {{ $branch->name }} ({{ $branch->code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="bx bx-search me-1"></i>
                                Filter
                            </button>
                            <a href="{{ route('reports.vehicle-status') }}" class="btn btn-outline-secondary">
                                <i class="bx bx-refresh me-1"></i>
                                Reset
                            </a>
                        </div>
                    </div>
                </form>

                <!-- Statistics Summary -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card bg-label-success">
                            <div class="card-body text-center">
                                <h3 class="card-title text-success">{{ $data['available']->count() }}</h3>
                                <p class="mb-0">Kendaraan Ready</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-label-warning">
                            <div class="card-body text-center">
                                <h3 class="card-title text-warning">{{ $data['borrowed']->count() }}</h3>
                                <p class="mb-0">Sedang Dipinjam</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-label-danger">
                            <div class="card-body text-center">
                                <h3 class="card-title text-danger">{{ $data['maintenance']->count() }}</h3>
                                <p class="mb-0">Maintenance</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-label-primary">
                            <div class="card-body text-center">
                                <h3 class="card-title text-primary">{{ $data['available']->count() + $data['borrowed']->count() + $data['maintenance']->count() }}</h3>
                                <p class="mb-0">Total Kendaraan</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabs for Different Status -->
                <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="pills-available-tab" data-bs-toggle="pill" data-bs-target="#pills-available" type="button" role="tab">
                            <i class="bx bx-check-circle me-1"></i>
                            Ready ({{ $data['available']->count() }})
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pills-borrowed-tab" data-bs-toggle="pill" data-bs-target="#pills-borrowed" type="button" role="tab">
                            <i class="bx bx-time me-1"></i>
                            Dipinjam ({{ $data['borrowed']->count() }})
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pills-maintenance-tab" data-bs-toggle="pill" data-bs-target="#pills-maintenance" type="button" role="tab">
                            <i class="bx bx-wrench me-1"></i>
                            Maintenance ({{ $data['maintenance']->count() }})
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="pills-tabContent">
                    <!-- Available Vehicles -->
                    <div class="tab-pane fade show active" id="pills-available" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Tipe Kendaraan</th>
                                        <th>Nomor Polisi</th>
                                        <th>Nomor Rangka</th>
                                        <th>Warna</th>
                                        <th>Cabang</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($data['available'] as $index => $vehicle)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td><strong>{{ $vehicle->vehicle_type }}</strong></td>
                                        <td><span class="badge bg-primary">{{ $vehicle->license_plate }}</span></td>
                                        <td>{{ $vehicle->chassis_number }}</td>
                                        <td>{{ $vehicle->color }}</td>
                                        <td>{{ $vehicle->branch->name ?? '-' }}</td>
                                        <td><span class="badge bg-success">Ready</span></td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            <i class="bx bx-info-circle me-1"></i>
                                            Tidak ada kendaraan ready
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Borrowed Vehicles -->
                    <div class="tab-pane fade" id="pills-borrowed" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Tipe Kendaraan</th>
                                        <th>Nomor Polisi</th>
                                        <th>Nomor Rangka</th>
                                        <th>Warna</th>
                                        <th>Cabang</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($data['borrowed'] as $index => $vehicle)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td><strong>{{ $vehicle->vehicle_type }}</strong></td>
                                        <td><span class="badge bg-primary">{{ $vehicle->license_plate }}</span></td>
                                        <td>{{ $vehicle->chassis_number }}</td>
                                        <td>{{ $vehicle->color }}</td>
                                        <td>{{ $vehicle->branch->name ?? '-' }}</td>
                                        <td><span class="badge bg-warning">Dipinjam</span></td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            <i class="bx bx-info-circle me-1"></i>
                                            Tidak ada kendaraan yang sedang dipinjam
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Maintenance Vehicles -->
                    <div class="tab-pane fade" id="pills-maintenance" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Tipe Kendaraan</th>
                                        <th>Nomor Polisi</th>
                                        <th>Nomor Rangka</th>
                                        <th>Warna</th>
                                        <th>Cabang</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($data['maintenance'] as $index => $vehicle)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td><strong>{{ $vehicle->vehicle_type }}</strong></td>
                                        <td><span class="badge bg-primary">{{ $vehicle->license_plate }}</span></td>
                                        <td>{{ $vehicle->chassis_number }}</td>
                                        <td>{{ $vehicle->color }}</td>
                                        <td>{{ $vehicle->branch->name ?? '-' }}</td>
                                        <td><span class="badge bg-danger">Maintenance</span></td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            <i class="bx bx-info-circle me-1"></i>
                                            Tidak ada kendaraan dalam maintenance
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
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto submit form when branch selection changes
    document.getElementById('branch_id').addEventListener('change', function() {
        this.form.submit();
    });
});
</script>
@endpush
