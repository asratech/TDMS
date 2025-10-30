@extends('layouts.sneat')

@section('title', 'Master Kendaraan - Peminjaman Test Drive')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-car me-2"></i>
                    Master Kendaraan
                </h5>
                <a href="{{ route('master.vehicles.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>
                    Tambah Kendaraan
                </a>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
        @if($vehicles->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Tipe Kendaraan</th>
                            <th>Nomor Polisi</th>
                            <th>Nomor Rangka</th>
                            <th>Nomor Mesin</th>
                            <th>Warna</th>
                            <th>Cabang</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($vehicles as $vehicle)
                        <tr>
                            <td>{{ $vehicle->vehicle_type }}</td>
                            <td><strong>{{ $vehicle->license_plate }}</strong></td>
                            <td>{{ $vehicle->chassis_number }}</td>
                            <td>{{ $vehicle->engine_number }}</td>
                            <td>{{ $vehicle->color }}</td>
                            <td>{{ $vehicle->branch->name }}</td>
                            <td>
                                @switch($vehicle->status)
                                    @case('available')
                                        <span class="badge bg-success">Tersedia</span>
                                        @break
                                    @case('borrowed')
                                        <span class="badge bg-warning">Dipinjam</span>
                                        @break
                                    @case('maintenance')
                                        <span class="badge bg-danger">Maintenance</span>
                                        @break
                                @endswitch

                                @if(!$vehicle->is_active)
                                    <span class="badge bg-secondary">Tidak Aktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="{{ route('master.vehicles.show', $vehicle) }}">
                                            <i class="fas fa-eye me-2"></i> Detail
                                        </a>
                                        <a class="dropdown-item" href="{{ route('master.vehicles.edit', $vehicle) }}">
                                            <i class="fas fa-edit me-2"></i> Edit
                                        </a>
                                        @if($vehicle->status !== 'borrowed')
                                            <div class="dropdown-divider"></div>
                                            <form action="{{ route('master.vehicles.destroy', $vehicle) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger"
                                                        onclick="return confirm('Yakin ingin menghapus kendaraan ini?')">
                                                    <i class="fas fa-trash me-2"></i> Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

                @if($vehicles->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $vehicles->links() }}
                    </div>
                @endif
            @else
                <div class="text-center py-5">
                    <i class="fas fa-car fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada data kendaraan</h5>
                    <p class="text-muted">Klik tombol "Tambah Kendaraan" untuk memulai.</p>
                    <a href="{{ route('master.vehicles.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>
                        Tambah Kendaraan
                    </a>
                </div>
            @endif
            </div>
        </div>
    </div>
</div>
@endsection
