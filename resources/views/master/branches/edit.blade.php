@extends('layouts.sneat')

@section('title', 'Edit Cabang - Peminjaman Test Drive')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Edit Cabang</h1>
    <div>
        <a href="{{ route('master.branches.show', $branch) }}" class="btn btn-info">
            <i class="fas fa-eye me-2"></i>
            Lihat Detail
        </a>
        <a href="{{ route('master.branches.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>
            Kembali
        </a>
    </div>
</div>

<div class="card shadow">
    <div class="card-body">
        <form action="{{ route('master.branches.update', $branch) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="code" class="form-label">Kode Cabang <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('code') is-invalid @enderror" 
                               id="code" 
                               name="code" 
                               value="{{ old('code', $branch->code) }}" 
                               required
                               maxlength="10"
                               placeholder="Contoh: JKT"
                               style="text-transform: uppercase;">
                        @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Maksimal 10 karakter, akan otomatis uppercase</small>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Cabang <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('name') is-invalid @enderror" 
                               id="name" 
                               name="name" 
                               value="{{ old('name', $branch->name) }}" 
                               required
                               placeholder="Contoh: Jakarta Branch">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="address" class="form-label">Alamat <span class="text-danger">*</span></label>
                <textarea class="form-control @error('address') is-invalid @enderror" 
                          id="address" 
                          name="address" 
                          rows="3"
                          required
                          placeholder="Alamat lengkap cabang">{{ old('address', $branch->address) }}</textarea>
                @error('address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="phone" class="form-label">Telepon</label>
                        <input type="text" 
                               class="form-control @error('phone') is-invalid @enderror" 
                               id="phone" 
                               name="phone" 
                               value="{{ old('phone', $branch->phone) }}" 
                               maxlength="20"
                               placeholder="Contoh: 021-12345678">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               id="email" 
                               name="email" 
                               value="{{ old('email', $branch->email) }}" 
                               placeholder="Contoh: jakarta@company.com">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="manager_name" class="form-label">Nama Manager</label>
                        <input type="text" 
                               class="form-control @error('manager_name') is-invalid @enderror" 
                               id="manager_name" 
                               name="manager_name" 
                               value="{{ old('manager_name', $branch->manager_name) }}" 
                               placeholder="Nama manager cabang">
                        @error('manager_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Status Aktif</label>
                        <div class="form-check">
                            <input class="form-check-input" 
                                   type="checkbox" 
                                   id="is_active" 
                                   name="is_active" 
                                   value="1"
                                   {{ old('is_active', $branch->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                Cabang Aktif
                            </label>
                        </div>
                        <small class="text-muted">Uncheck untuk menonaktifkan cabang</small>
                    </div>
                </div>
            </div>
            
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('master.branches.show', $branch) }}" class="btn btn-secondary">
                    <i class="fas fa-times me-2"></i>
                    Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>
                    Update
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
// Auto uppercase code
document.getElementById('code').addEventListener('input', function(e) {
    this.value = this.value.toUpperCase();
});
</script>
@endpush
@endsection
