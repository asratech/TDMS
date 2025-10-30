@extends('layouts.sneat')

@section('title', 'Detail Cabang - Peminjaman Test Drive')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Detail Cabang</h1>
    <div>
        <a href="{{ route('master.branches.edit', $branch) }}" class="btn btn-warning">
            <i class="fas fa-edit me-2"></i>
            Edit
        </a>
        <a href="{{ route('master.branches.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>
            Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header">
                <h5 class="mb-0">Informasi Cabang</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold">Kode Cabang:</td>
                                <td><span class="badge bg-primary fs-6">{{ $branch->code }}</span></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Nama Cabang:</td>
                                <td>{{ $branch->name }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Telepon:</td>
                                <td>{{ $branch->phone ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Email:</td>
                                <td>{{ $branch->email ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold">Manager:</td>
                                <td>{{ $branch->manager_name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Status:</td>
                                <td>
                                    @if($branch->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Tidak Aktif</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Dibuat:</td>
                                <td>{{ $branch->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Diupdate:</td>
                                <td>{{ $branch->updated_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="mt-3">
                    <h6 class="fw-bold">Alamat:</h6>
                    <p class="text-muted">{{ $branch->address }}</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card shadow">
            <div class="card-header">
                <h5 class="mb-0">Statistik</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border-end">
                            <h4 class="text-primary">{{ $branch->users()->count() }}</h4>
                            <small class="text-muted">User</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <h4 class="text-success">{{ $branch->vehicles()->count() }}</h4>
                        <small class="text-muted">Kendaraan</small>
                    </div>
                </div>
                
                <hr>
                
                <div class="d-grid gap-2">
                    <a href="{{ route('master.branches.edit', $branch) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>
                        Edit Cabang
                    </a>
                    
                    @if($branch->users()->count() == 0 && $branch->vehicles()->count() == 0)
                    <form action="{{ route('master.branches.destroy', $branch) }}" method="POST" 
                          onsubmit="return confirm('Yakin ingin menghapus cabang ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-2"></i>
                            Hapus Cabang
                        </button>
                    </form>
                    @else
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Cabang tidak dapat dihapus karena masih memiliki user atau kendaraan.
                    </div>
                    @endif
                </div>
            </div>
        </div>
        
        @if($branch->vehicles()->count() > 0)
        <div class="card shadow mt-3">
            <div class="card-header">
                <h6 class="mb-0">Kendaraan di Cabang</h6>
            </div>
            <div class="card-body">
                @foreach($branch->vehicles()->take(5)->get() as $vehicle)
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <div class="fw-bold">{{ $vehicle->vehicle_type }}</div>
                        <small class="text-muted">{{ $vehicle->license_plate }}</small>
                    </div>
                    <div>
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
                    </div>
                </div>
                @endforeach
                
                @if($branch->vehicles()->count() > 5)
                <div class="text-center mt-2">
                    <small class="text-muted">dan {{ $branch->vehicles()->count() - 5 }} kendaraan lainnya</small>
                </div>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
