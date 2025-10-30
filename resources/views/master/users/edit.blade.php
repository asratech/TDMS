@extends('layouts.sneat')

@section('title', 'Edit User - Peminjaman Test Drive')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-user-edit me-2"></i>
                    Edit User: {{ $user->name }}
                </h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('master.users.show', $user) }}" class="btn btn-info">
                        <i class="fas fa-eye me-1"></i>
                        Detail
                    </a>
                    <a href="{{ route('master.users.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>
                        Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('master.users.update', $user) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="employee_id" class="form-label">Employee ID <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('employee_id') is-invalid @enderror" 
                                       id="employee_id" name="employee_id" value="{{ old('employee_id', $user->employee_id) }}" 
                                       placeholder="Contoh: EMP001" required>
                                @error('employee_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name', $user->name) }}" 
                                       placeholder="Nama lengkap user" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email', $user->email) }}" 
                                       placeholder="user@company.com" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="phone" class="form-label">Nomor HP</label>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                       id="phone" name="phone" value="{{ old('phone', $user->phone) }}" 
                                       placeholder="08123456789">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
                                <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
                                    <option value="">Pilih Role</option>
                                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="holding" {{ old('role', $user->role) == 'holding' ? 'selected' : '' }}>Holding</option>
                                    <option value="branch_manager" {{ old('role', $user->role) == 'branch_manager' ? 'selected' : '' }}>Branch Manager</option>
                                    <option value="ga" {{ old('role', $user->role) == 'ga' ? 'selected' : '' }}>GA</option>
                                    <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>User</option>
                                </select>
                                @error('role')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                @if($user->role === 'admin' && \App\Models\User::where('role', 'admin')->where('is_active', true)->count() <= 1)
                                    <div class="form-text text-warning">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        Ini adalah admin terakhir, role tidak dapat diubah.
                                    </div>
                                @endif
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="branch_id" class="form-label">Cabang <span class="text-danger">*</span></label>
                                <select class="form-select @error('branch_id') is-invalid @enderror" id="branch_id" name="branch_id" required>
                                    <option value="">Pilih Cabang</option>
                                    @foreach($branches as $branch)
                                        <option value="{{ $branch->id }}" {{ old('branch_id', $user->branch_id) == $branch->id ? 'selected' : '' }}>
                                            {{ $branch->name }} ({{ $branch->code }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('branch_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="is_active" class="form-label">Status</label>
                                <select class="form-select @error('is_active') is-invalid @enderror" id="is_active" name="is_active">
                                    <option value="1" {{ old('is_active', $user->is_active) == '1' ? 'selected' : '' }}>Aktif</option>
                                    <option value="0" {{ old('is_active', $user->is_active) == '0' ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                                @error('is_active')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                @if($user->id === auth()->id())
                                    <div class="form-text text-warning">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        Anda tidak dapat menonaktifkan akun sendiri.
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <h6 class="mb-3">
                        <i class="fas fa-lock me-2"></i>
                        Ubah Password (Opsional)
                    </h6>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="password" class="form-label">Password Baru</label>
                                <div class="input-group">
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                           id="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah">
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                        <i class="fas fa-eye-slash" id="toggleIcon"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Minimal 8 karakter. Kosongkan jika tidak ingin mengubah password.</div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                                <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" 
                                       id="password_confirmation" name="password_confirmation" 
                                       placeholder="Ulangi password baru">
                                @error('password_confirmation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Informasi User:</strong>
                                <ul class="mb-0 mt-2">
                                    <li><strong>Dibuat:</strong> {{ $user->created_at->format('d F Y, H:i') }} WIB</li>
                                    <li><strong>Terakhir Update:</strong> {{ $user->updated_at->format('d F Y, H:i') }} WIB</li>
                                    @if($user->email_verified_at)
                                        <li><strong>Email Verified:</strong> {{ $user->email_verified_at->format('d F Y, H:i') }} WIB</li>
                                    @endif
                                    @if($user->phone_verified_at)
                                        <li><strong>Phone Verified:</strong> {{ $user->phone_verified_at->format('d F Y, H:i') }} WIB</li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Avatar Upload -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="avatar" class="form-label">Avatar</label>
                                <input type="file" class="form-control @error('avatar') is-invalid @enderror"
                                       id="avatar" name="avatar" accept="image/*">
                                @error('avatar')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Format: JPG, PNG. Maksimal 2MB. Kosongkan jika tidak ingin mengubah.</small>

                                <!-- Preview -->
                                <div id="avatar-preview" class="mt-2" style="display: none;">
                                    <img id="preview-image" src="" alt="Preview" class="rounded" width="100" height="100" style="object-fit: cover;">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Avatar Saat Ini</label>
                                <div>
                                    <img src="{{ $user->avatar_url }}" alt="Current Avatar"
                                         class="rounded" width="100" height="100" style="object-fit: cover; border: 2px solid #dee2e6;">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('master.users.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-1"></i>
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>
                            Update User
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle password visibility
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');

    if (togglePassword) {
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            if (type === 'password') {
                toggleIcon.className = 'fas fa-eye-slash';
            } else {
                toggleIcon.className = 'fas fa-eye';
            }
        });
    }

    // Phone number formatting
    const phoneInput = document.getElementById('phone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function() {
            let value = this.value.replace(/\D/g, '');
            
            // Add +62 prefix if starts with 0
            if (value.startsWith('0')) {
                value = '62' + value.substring(1);
            }
            
            // Format: +62 812 3456 7890
            if (value.startsWith('62')) {
                value = value.replace(/^62(\d{3})(\d{4})(\d{4})/, '+62 $1 $2 $3');
            }
            
            this.value = value;
        });
    }

    // Prevent admin from changing their own status to inactive
    const isActiveSelect = document.getElementById('is_active');
    const currentUserId = {{ auth()->id() }};
    const editingUserId = {{ $user->id }};
    
    if (isActiveSelect && currentUserId === editingUserId) {
        isActiveSelect.addEventListener('change', function() {
            if (this.value === '0') {
                alert('Anda tidak dapat menonaktifkan akun sendiri.');
                this.value = '1';
            }
        });
    }

    // Prevent changing role of last admin
    const roleSelect = document.getElementById('role');
    const isLastAdmin = {{ ($user->role === 'admin' && \App\Models\User::where('role', 'admin')->where('is_active', true)->count() <= 1) ? 'true' : 'false' }};
    
    if (roleSelect && isLastAdmin) {
        roleSelect.addEventListener('change', function() {
            if (this.value !== 'admin') {
                alert('Tidak dapat mengubah role admin terakhir.');
                this.value = 'admin';
            }
        });
    }

    // Avatar preview
    document.getElementById('avatar').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const preview = document.getElementById('avatar-preview');
        const previewImage = document.getElementById('preview-image');

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            preview.style.display = 'none';
        }
    });
});
</script>
@endpush
