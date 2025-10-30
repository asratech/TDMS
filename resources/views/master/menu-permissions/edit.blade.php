@extends('layouts.sneat')

@section('title', 'Edit Menu Permission')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold py-3 mb-0">
            <span class="text-muted fw-light">Master / Menu Permissions /</span> Edit Permission
        </h4>
        <a href="{{ route('master.menu-permissions.index') }}" class="btn btn-outline-secondary">
            <i class="bx bx-arrow-left me-2"></i>
            Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-edit me-2"></i>
                        Edit Menu Permission
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('master.menu-permissions.update', $menuPermission) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Role <span class="text-danger">*</span></label>
                                <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                                    <option value="">Pilih Role</option>
                                    <option value="admin" {{ old('role', $menuPermission->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="holding" {{ old('role', $menuPermission->role) === 'holding' ? 'selected' : '' }}>Holding</option>
                                    <option value="user" {{ old('role', $menuPermission->role) === 'user' ? 'selected' : '' }}>User</option>
                                </select>
                                @error('role')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Menu <span class="text-danger">*</span></label>
                                <input type="text" name="menu_name" class="form-control @error('menu_name') is-invalid @enderror" 
                                       value="{{ old('menu_name', $menuPermission->menu_name) }}" placeholder="Nama menu" required>
                                @error('menu_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Route Name</label>
                                <input type="text" name="route_name" class="form-control @error('route_name') is-invalid @enderror" 
                                       value="{{ old('route_name', $menuPermission->route_name) }}" placeholder="Nama route (optional)">
                                @error('route_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Status</label>
                                <select name="is_active" class="form-select @error('is_active') is-invalid @enderror">
                                    <option value="1" {{ old('is_active', $menuPermission->is_active) == '1' ? 'selected' : '' }}>Aktif</option>
                                    <option value="0" {{ old('is_active', $menuPermission->is_active) == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                                </select>
                                @error('is_active')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                                      rows="3" placeholder="Deskripsi permission (optional)">{{ old('description', $menuPermission->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('master.menu-permissions.index') }}" class="btn btn-outline-secondary">
                                <i class="bx bx-x me-2"></i>Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-save me-2"></i>Update Permission
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="bx bx-info-circle me-2"></i>
                        Informasi
                    </h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <h6 class="alert-heading">
                            <i class="bx bx-lightbulb me-2"></i>Tips
                        </h6>
                        <ul class="mb-0 small">
                            <li>Role menentukan siapa yang dapat mengakses menu</li>
                            <li>Menu name harus sesuai dengan nama menu di sidebar</li>
                            <li>Route name digunakan untuk highlight menu aktif</li>
                            <li>Status tidak aktif akan menyembunyikan menu</li>
                        </ul>
                    </div>

                    <div class="border rounded p-3">
                        <h6 class="mb-2">Role Levels:</h6>
                        <ul class="list-unstyled small">
                            <li><span class="badge bg-danger me-2">Admin</span> Full access</li>
                            <li><span class="badge bg-warning me-2">Holding</span> Management access</li>
                            <li><span class="badge bg-info me-2">User</span> Basic access</li>
                        </ul>
                    </div>

                    <div class="mt-3">
                        <h6 class="mb-2">Current Permission:</h6>
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td><strong>ID:</strong></td>
                                <td>{{ $menuPermission->id }}</td>
                            </tr>
                            <tr>
                                <td><strong>Created:</strong></td>
                                <td>{{ $menuPermission->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Updated:</strong></td>
                                <td>{{ $menuPermission->updated_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
