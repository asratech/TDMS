@extends('layouts.sneat')

@section('title', 'Tambah Menu - Peminjaman Test Drive')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Tambah Menu Baru</h1>
    <a href="{{ route('master.menu-permissions.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>
        Kembali
    </a>
</div>

<div class="card shadow">
    <div class="card-body">
        <form action="{{ route('master.menu-permissions.store') }}" method="POST">
            @csrf
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="menu_key" class="form-label">Menu Key <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('menu_key') is-invalid @enderror" 
                               id="menu_key" 
                               name="menu_key" 
                               value="{{ old('menu_key') }}" 
                               required
                               placeholder="Contoh: master_products">
                        @error('menu_key')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Unique identifier untuk menu (gunakan underscore)</small>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="menu_name" class="form-label">Nama Menu <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('menu_name') is-invalid @enderror" 
                               id="menu_name" 
                               name="menu_name" 
                               value="{{ old('menu_name') }}" 
                               required
                               placeholder="Contoh: Master Produk">
                        @error('menu_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="menu_icon" class="form-label">Icon Menu</label>
                        <input type="text" 
                               class="form-control @error('menu_icon') is-invalid @enderror" 
                               id="menu_icon" 
                               name="menu_icon" 
                               value="{{ old('menu_icon') }}" 
                               placeholder="Contoh: fas fa-box">
                        @error('menu_icon')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Font Awesome class (opsional)</small>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="menu_route" class="form-label">Route Name</label>
                        <input type="text" 
                               class="form-control @error('menu_route') is-invalid @enderror" 
                               id="menu_route" 
                               name="menu_route" 
                               value="{{ old('menu_route') }}" 
                               placeholder="Contoh: master.products.index">
                        @error('menu_route')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Laravel route name (opsional)</small>
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="sort_order" class="form-label">Urutan Menu <span class="text-danger">*</span></label>
                <input type="number" 
                       class="form-control @error('sort_order') is-invalid @enderror" 
                       id="sort_order" 
                       name="sort_order" 
                       value="{{ old('sort_order', 1) }}" 
                       required
                       min="1"
                       placeholder="1">
                @error('sort_order')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted">Angka untuk mengurutkan menu (semakin kecil semakin atas)</small>
            </div>
            
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('master.menu-permissions.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times me-2"></i>
                    Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-lightbulb me-2"></i>Tips Menu Key</h5>
            </div>
            <div class="card-body">
                <h6>Contoh Menu Key:</h6>
                <ul class="list-unstyled">
                    <li><code>dashboard</code> - Dashboard utama</li>
                    <li><code>loans</code> - Peminjaman</li>
                    <li><code>master_vehicles</code> - Master kendaraan</li>
                    <li><code>reports_monthly</code> - Laporan bulanan</li>
                </ul>
                <div class="alert alert-info">
                    <small><i class="fas fa-info-circle me-1"></i>
                    Gunakan format snake_case dan pastikan unique.
                    </small>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-icons me-2"></i>Icon Reference</h5>
            </div>
            <div class="card-body">
                <h6>Font Awesome Icons:</h6>
                <ul class="list-unstyled">
                    <li><i class="fas fa-tachometer-alt me-2"></i><code>fas fa-tachometer-alt</code> - Dashboard</li>
                    <li><i class="fas fa-car me-2"></i><code>fas fa-car</code> - Kendaraan</li>
                    <li><i class="fas fa-users me-2"></i><code>fas fa-users</code> - Users</li>
                    <li><i class="fas fa-chart-bar me-2"></i><code>fas fa-chart-bar</code> - Reports</li>
                </ul>
                <div class="alert alert-info">
                    <small><i class="fas fa-info-circle me-1"></i>
                    Lihat <a href="https://fontawesome.com/icons" target="_blank">FontAwesome</a> untuk icon lainnya.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
