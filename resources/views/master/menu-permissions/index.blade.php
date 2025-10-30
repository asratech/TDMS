@extends('layouts.sneat')

@section('title', 'Menu Permission - Peminjaman Test Drive')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Menu Permission Management</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('master.menu-permissions.simple-config') }}" class="btn btn-success">
            <i class="fas fa-cog me-2"></i>
            Konfigurasi Sederhana
        </a>
        <a href="{{ route('master.menu-permissions.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>
            Tambah Menu
        </a>
    </div>
</div>

<div class="card shadow">
    <div class="card-body">
        @if($menus->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="20%">Menu</th>
                            <th width="15%">Route</th>
                            <th width="10%">Status</th>
                            <th width="35%">Role Permissions</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($menus as $menu)
                        <tr>
                            <td>{{ $menu->sort_order }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($menu->menu_icon)
                                        <i class="{{ $menu->menu_icon }} me-2"></i>
                                    @endif
                                    <div>
                                        <strong>{{ $menu->menu_name }}</strong>
                                        <small class="text-muted d-block">{{ $menu->menu_key }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($menu->menu_route)
                                    <code>{{ $menu->menu_route }}</code>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($menu->is_active)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Tidak Aktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach($roles as $roleKey => $roleName)
                                        @php
                                            $permission = $menu->getPermissionForRole($roleKey);
                                        @endphp
                                        @if($permission)
                                            <span class="badge bg-primary" title="{{ $roleName }}">
                                                {{ $roleName }}
                                                @if($permission->can_create) <i class="fas fa-plus" title="Create"></i> @endif
                                                @if($permission->can_edit) <i class="fas fa-edit" title="Edit"></i> @endif
                                                @if($permission->can_delete) <i class="fas fa-trash" title="Delete"></i> @endif
                                            </span>
                                        @endif
                                    @endforeach
                                </div>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-success" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#permissionModal{{ $menu->id }}">
                                        <i class="fas fa-key"></i>
                                    </button>
                                    <a href="{{ route('master.menu-permissions.show', $menu) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('master.menu-permissions.edit', $menu) }}" class="btn btn-sm btn-outline-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('master.menu-permissions.destroy', $menu) }}" method="POST" class="d-inline" 
                                          onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-key fa-4x text-muted mb-3"></i>
                <h5 class="text-muted">Belum ada menu permission</h5>
                <p class="text-muted">Klik tombol "Tambah Menu" untuk memulai.</p>
                <a href="{{ route('master.menu-permissions.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>
                    Tambah Menu
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Permission Modals -->
@foreach($menus as $menu)
<div class="modal fade" id="permissionModal{{ $menu->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="{{ $menu->menu_icon }} me-2"></i>
                    Permission: {{ $menu->menu_name }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('master.menu-permissions.update-permissions', $menu) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Role</th>
                                    <th width="15%">View</th>
                                    <th width="15%">Create</th>
                                    <th width="15%">Edit</th>
                                    <th width="15%">Delete</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($roles as $roleKey => $roleName)
                                @php
                                    $permission = $menu->getPermissionForRole($roleKey);
                                @endphp
                                <tr>
                                    <td><strong>{{ $roleName }}</strong></td>
                                    <td class="text-center">
                                        <input type="hidden" name="permissions[{{ $roleKey }}][role]" value="{{ $roleKey }}">
                                        <input type="checkbox" 
                                               class="form-check-input" 
                                               name="permissions[{{ $roleKey }}][can_view]" 
                                               value="1"
                                               {{ $permission && $permission->can_view ? 'checked' : '' }}>
                                    </td>
                                    <td class="text-center">
                                        <input type="checkbox" 
                                               class="form-check-input" 
                                               name="permissions[{{ $roleKey }}][can_create]" 
                                               value="1"
                                               {{ $permission && $permission->can_create ? 'checked' : '' }}>
                                    </td>
                                    <td class="text-center">
                                        <input type="checkbox" 
                                               class="form-check-input" 
                                               name="permissions[{{ $roleKey }}][can_edit]" 
                                               value="1"
                                               {{ $permission && $permission->can_edit ? 'checked' : '' }}>
                                    </td>
                                    <td class="text-center">
                                        <input type="checkbox" 
                                               class="form-check-input" 
                                               name="permissions[{{ $roleKey }}][can_delete]" 
                                               value="1"
                                               {{ $permission && $permission->can_delete ? 'checked' : '' }}>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Catatan:</strong> Jika "View" tidak dicentang, role tersebut tidak akan bisa mengakses menu ini sama sekali.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>
                        Simpan Permission
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Panduan Permission</h5>
            </div>
            <div class="card-body">
                <h6>Jenis Permission:</h6>
                <ul class="list-unstyled">
                    <li><i class="fas fa-eye text-primary me-2"></i><strong>View:</strong> Dapat melihat menu dan halaman</li>
                    <li><i class="fas fa-plus text-success me-2"></i><strong>Create:</strong> Dapat membuat data baru</li>
                    <li><i class="fas fa-edit text-warning me-2"></i><strong>Edit:</strong> Dapat mengubah data</li>
                    <li><i class="fas fa-trash text-danger me-2"></i><strong>Delete:</strong> Dapat menghapus data</li>
                </ul>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-users me-2"></i>Role Hierarchy</h5>
            </div>
            <div class="card-body">
                <h6>Urutan Role:</h6>
                <ol class="list-unstyled">
                    <li><span class="badge bg-danger me-2">1</span><strong>Admin:</strong> Akses penuh semua fitur</li>
                    <li><span class="badge bg-warning me-2">2</span><strong>Holding:</strong> Akses master data dan laporan</li>
                    <li><span class="badge bg-info me-2">3</span><strong>Branch Manager:</strong> Akses cabang dan approval</li>
                    <li><span class="badge bg-success me-2">4</span><strong>GA:</strong> Akses operasional dan approval</li>
                    <li><span class="badge bg-secondary me-2">5</span><strong>User:</strong> Akses dasar peminjaman</li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection
