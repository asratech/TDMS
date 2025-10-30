@extends('layouts.sneat')

@section('title', 'Detail Menu Permission')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold py-3 mb-0">
            <span class="text-muted fw-light">Master / Menu Permissions /</span> Detail Permission
        </h4>
        <div class="d-flex gap-2">
            <a href="{{ route('master.menu-permissions.edit', $menuPermission) }}" class="btn btn-warning btn-sm">
                <i class="bx bx-edit me-2"></i>Edit
            </a>
            <a href="{{ route('master.menu-permissions.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bx bx-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-shield me-2"></i>
                        Detail Menu Permission
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold" style="width: 40%;">ID:</td>
                                    <td>{{ $menuPermission->id }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Role:</td>
                                    <td>
                                        @switch($menuPermission->role)
                                            @case('admin')
                                                <span class="badge bg-danger">Admin</span>
                                                @break
                                            @case('holding')
                                                <span class="badge bg-warning">Holding</span>
                                                @break
                                            @case('user')
                                                <span class="badge bg-info">User</span>
                                                @break
                                            @default
                                                <span class="badge bg-secondary">{{ ucfirst($menuPermission->role) }}</span>
                                        @endswitch
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Menu Name:</td>
                                    <td><strong>{{ $menuPermission->menu_name }}</strong></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Route Name:</td>
                                    <td>
                                        @if($menuPermission->route_name)
                                            <code class="text-primary">{{ $menuPermission->route_name }}</code>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Status:</td>
                                    <td>
                                        @if($menuPermission->is_active)
                                            <span class="badge bg-success">
                                                <i class="bx bx-check me-1"></i>Aktif
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="bx bx-x me-1"></i>Tidak Aktif
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold" style="width: 40%;">Dibuat:</td>
                                    <td>{{ $menuPermission->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Diperbarui:</td>
                                    <td>{{ $menuPermission->updated_at->format('d/m/Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Terakhir Update:</td>
                                    <td>
                                        <small class="text-muted">
                                            {{ $menuPermission->updated_at->diffForHumans() }}
                                        </small>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    @if($menuPermission->description)
                        <div class="row mt-3">
                            <div class="col-12">
                                <h6 class="fw-bold">Deskripsi:</h6>
                                <div class="p-3 bg-light rounded">
                                    <p class="mb-0">{{ $menuPermission->description }}</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="bx bx-cog me-2"></i>
                        Aksi
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('master.menu-permissions.edit', $menuPermission) }}" class="btn btn-warning">
                            <i class="bx bx-edit me-2"></i>Edit Permission
                        </a>
                        
                        <a href="{{ route('master.menu-permissions.index') }}" class="btn btn-outline-secondary">
                            <i class="bx bx-arrow-left me-2"></i>Kembali ke Daftar
                        </a>
                        
                        <hr>
                        
                        <form action="{{ route('master.menu-permissions.destroy', $menuPermission) }}" method="POST" 
                              onsubmit="return confirm('Yakin ingin menghapus permission ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="bx bx-trash me-2"></i>Hapus Permission
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="bx bx-info-circle me-2"></i>
                        Informasi Role
                    </h6>
                </div>
                <div class="card-body">
                    @switch($menuPermission->role)
                        @case('admin')
                            <div class="alert alert-danger">
                                <h6 class="alert-heading">Admin Role</h6>
                                <p class="mb-0 small">
                                    Role dengan akses penuh ke semua fitur sistem termasuk 
                                    manajemen user, master data, dan konfigurasi sistem.
                                </p>
                            </div>
                            @break
                        @case('holding')
                            <div class="alert alert-warning">
                                <h6 class="alert-heading">Holding Role</h6>
                                <p class="mb-0 small">
                                    Role manajemen dengan akses ke laporan, monitoring, 
                                    dan oversight operasional di semua cabang.
                                </p>
                            </div>
                            @break
                        @case('user')
                            <div class="alert alert-info">
                                <h6 class="alert-heading">User Role</h6>
                                <p class="mb-0 small">
                                    Role dasar untuk operasional harian seperti peminjaman 
                                    kendaraan dan maintenance di cabang masing-masing.
                                </p>
                            </div>
                            @break
                    @endswitch

                    <div class="border rounded p-3 mt-3">
                        <h6 class="mb-2">Permission Status:</h6>
                        @if($menuPermission->is_active)
                            <p class="text-success mb-0 small">
                                <i class="bx bx-check-circle me-1"></i>
                                Permission ini aktif dan menu akan ditampilkan untuk role {{ $menuPermission->role }}.
                            </p>
                        @else
                            <p class="text-warning mb-0 small">
                                <i class="bx bx-error-circle me-1"></i>
                                Permission ini tidak aktif dan menu akan disembunyikan.
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
