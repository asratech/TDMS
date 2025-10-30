@extends('layouts.sneat')

@section('title', 'Edit Profile - Peminjaman Test Drive')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Edit Profile</h1>
    <a href="{{ route('dashboard') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>
        Kembali ke Dashboard
    </a>
</div>

<div class="row">
    <!-- Profile Information -->
    <div class="col-lg-4">
        <div class="card shadow">
            <div class="card-body text-center">
                <div class="mb-3">
                    <img src="{{ $user->avatar_url }}"
                         alt="Avatar"
                         class="rounded-circle mb-3"
                         width="120"
                         height="120"
                         style="object-fit: cover; border: 3px solid #dee2e6;">
                </div>
                <h5 class="mb-1">{{ $user->name }}</h5>
                <p class="text-muted mb-2">{{ ucfirst($user->role) }}</p>
                <p class="text-muted mb-3">{{ $user->branch->name ?? 'No Branch' }}</p>

                <div class="row text-center">
                    <div class="col-6">
                        <div class="border-end">
                            <h6 class="text-primary mb-0">{{ $user->employee_id }}</h6>
                            <small class="text-muted">NIK</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <h6 class="text-success mb-0">{{ $user->created_at->format('M Y') }}</h6>
                        <small class="text-muted">Bergabung</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Account Status -->
        <div class="card shadow mt-3">
            <div class="card-header">
                <h6 class="mb-0">Status Akun</h6>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span>Status Akun:</span>
                    @if($user->is_active)
                        <span class="badge bg-success">Aktif</span>
                    @else
                        <span class="badge bg-secondary">Tidak Aktif</span>
                    @endif
                </div>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span>Email Verified:</span>
                    @if($user->email_verified_at)
                        <span class="badge bg-success">Verified</span>
                    @else
                        <span class="badge bg-warning">Not Verified</span>
                    @endif
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <span>Phone Verified:</span>
                    @if($user->phone_verified_at)
                        <span class="badge bg-success">Verified</span>
                    @else
                        <span class="badge bg-warning">Not Verified</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Form -->
    <div class="col-lg-8">
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Basic Information -->
            <div class="card shadow mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-user me-2"></i>Informasi Dasar</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text"
                                       class="form-control @error('name') is-invalid @enderror"
                                       id="name"
                                       name="name"
                                       value="{{ old('name', $user->name) }}"
                                       required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="employee_id" class="form-label">NIK Karyawan</label>
                                <input type="text"
                                       class="form-control"
                                       id="employee_id"
                                       value="{{ $user->employee_id }}"
                                       readonly
                                       style="background-color: #f8f9fa;">
                                <small class="text-muted">NIK tidak dapat diubah</small>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       id="email"
                                       name="email"
                                       value="{{ old('email', $user->email) }}"
                                       required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="phone" class="form-label">Nomor HP <span class="text-danger">*</span></label>
                                <input type="text"
                                       class="form-control @error('phone') is-invalid @enderror"
                                       id="phone"
                                       name="phone"
                                       value="{{ old('phone', $user->phone) }}"
                                       required
                                       placeholder="08xxxxxxxxxx">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Avatar Upload -->
                    <div class="mb-3">
                        <label for="avatar" class="form-label">Avatar</label>
                        <input type="file"
                               class="form-control @error('avatar') is-invalid @enderror"
                               id="avatar"
                               name="avatar"
                               accept="image/*">
                        @error('avatar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Format: JPG, PNG. Maksimal 2MB. Kosongkan jika tidak ingin mengubah.</small>

                        <!-- Preview -->
                        <div id="avatar-preview" class="mt-2" style="display: none;">
                            <img id="preview-image" src="" alt="Preview" class="rounded" width="100" height="100" style="object-fit: cover;">
                        </div>
                    </div>

                    <!-- Branch (Admin Only) -->
                    @if($user->canEditBranch())
                    <div class="mb-3">
                        <label for="branch_id" class="form-label">Cabang <span class="text-danger">*</span></label>
                        <select class="form-select @error('branch_id') is-invalid @enderror"
                                id="branch_id"
                                name="branch_id"
                                required>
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
                    @else
                    <div class="mb-3">
                        <label class="form-label">Cabang</label>
                        <input type="text"
                               class="form-control"
                               value="{{ $user->branch->name ?? 'No Branch' }} ({{ $user->branch->code ?? '-' }})"
                               readonly
                               style="background-color: #f8f9fa;">
                        <small class="text-muted">Cabang hanya dapat diubah oleh administrator</small>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Change Password -->
            <div class="card shadow mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-lock me-2"></i>Ubah Password</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Kosongkan field password jika tidak ingin mengubah password.
                    </div>

                    <div class="mb-3">
                        <label for="current_password" class="form-label">Password Saat Ini</label>
                        <input type="password"
                               class="form-control @error('current_password') is-invalid @enderror"
                               id="current_password"
                               name="current_password"
                               placeholder="Masukkan password saat ini">
                        @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="password" class="form-label">Password Baru</label>
                                <input type="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       id="password"
                                       name="password"
                                       placeholder="Masukkan password baru">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                                <input type="password"
                                       class="form-control"
                                       id="password_confirmation"
                                       name="password_confirmation"
                                       placeholder="Konfirmasi password baru">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notification Settings -->
            <div class="card shadow mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-bell me-2"></i>Pengaturan Notifikasi</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-check mb-3">
                                <input class="form-check-input"
                                       type="checkbox"
                                       id="notification_enabled"
                                       name="notification_enabled"
                                       value="1"
                                       {{ old('notification_enabled', $user->notification_enabled) ? 'checked' : '' }}>
                                <label class="form-check-label" for="notification_enabled">
                                    <strong>Aktifkan Notifikasi WhatsApp</strong>
                                </label>
                            </div>

                            <div class="form-check mb-3">
                                <input class="form-check-input"
                                       type="checkbox"
                                       id="notification_new_request"
                                       name="notification_new_request"
                                       value="1"
                                       {{ old('notification_new_request', $user->notification_new_request) ? 'checked' : '' }}>
                                <label class="form-check-label" for="notification_new_request">
                                    Notifikasi Permohonan Baru
                                </label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-check mb-3">
                                <input class="form-check-input"
                                       type="checkbox"
                                       id="notification_approval_needed"
                                       name="notification_approval_needed"
                                       value="1"
                                       {{ old('notification_approval_needed', $user->notification_approval_needed) ? 'checked' : '' }}>
                                <label class="form-check-label" for="notification_approval_needed">
                                    Notifikasi Approval Diperlukan
                                </label>
                            </div>

                            <div class="form-check mb-3">
                                <input class="form-check-input"
                                       type="checkbox"
                                       id="notification_status_update"
                                       name="notification_status_update"
                                       value="1"
                                       {{ old('notification_status_update', $user->notification_status_update) ? 'checked' : '' }}>
                                <label class="form-check-label" for="notification_status_update">
                                    Notifikasi Update Status
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="card shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i>
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- User Activities Section -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bx bx-history me-2"></i>
                    Aktivitas Saya
                </h5>
                <span class="badge bg-primary">{{ $userActivities->count() }} Aktivitas</span>
            </div>
            <div class="card-body">
                @if($userActivities->count() > 0)
                    <div class="timeline">
                        @foreach($userActivities as $activity)
                            <div class="timeline-item">
                                <div class="timeline-marker">
                                    <div class="timeline-marker-icon bg-{{ $activity['color'] }}">
                                        <i class="bx {{ $activity['icon'] }}"></i>
                                    </div>
                                </div>
                                <div class="timeline-content">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <h6 class="mb-1">{{ $activity['title'] }}</h6>
                                            <p class="text-muted mb-1">{{ $activity['description'] }}</p>
                                            <small class="text-muted">
                                                <i class="bx bx-time me-1"></i>
                                                {{ $activity['date']->format('d M Y, H:i') }}
                                                <span class="text-muted">
                                                    ({{ $activity['date']->diffForHumans() }})
                                                </span>
                                            </small>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-{{ $activity['color'] }}">
                                                {{ ucfirst($activity['status']) }}
                                            </span>
                                            @if(isset($activity['url']))
                                                <a href="{{ $activity['url'] }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="bx bx-show me-1"></i>Lihat
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bx bx-history text-muted" style="font-size: 3rem;"></i>
                        <h6 class="text-muted mt-2">Belum Ada Aktivitas</h6>
                        <p class="text-muted">Aktivitas Anda akan muncul di sini setelah melakukan peminjaman atau maintenance.</p>
                        <a href="{{ route('loans.create') }}" class="btn btn-primary">
                            <i class="bx bx-plus me-2"></i>Buat Peminjaman Pertama
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('styles')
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
    margin-bottom: 30px;
}

.timeline-item:last-child {
    margin-bottom: 0;
}

.timeline-marker {
    position: absolute;
    left: -22px;
    top: 0;
}

.timeline-marker-icon {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 14px;
    border: 3px solid white;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.timeline-content {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 15px;
    border-left: 3px solid #dee2e6;
    margin-left: 15px;
}

.timeline-content:hover {
    background: #e9ecef;
    transition: background-color 0.3s ease;
}

.bg-warning .timeline-marker-icon {
    background-color: #ffc107;
}

.bg-success .timeline-marker-icon {
    background-color: #198754;
}

.bg-primary .timeline-marker-icon {
    background-color: #0d6efd;
}

.bg-info .timeline-marker-icon {
    background-color: #0dcaf0;
}

.bg-danger .timeline-marker-icon {
    background-color: #dc3545;
}

.bg-secondary .timeline-marker-icon {
    background-color: #6c757d;
}
</style>
@endpush

@push('scripts')
<script>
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

// Password validation
document.getElementById('password').addEventListener('input', function() {
    const currentPassword = document.getElementById('current_password');
    if (this.value) {
        currentPassword.required = true;
        currentPassword.parentElement.querySelector('label').innerHTML = 'Password Saat Ini <span class="text-danger">*</span>';
    } else {
        currentPassword.required = false;
        currentPassword.parentElement.querySelector('label').innerHTML = 'Password Saat Ini';
    }
});

// Phone number formatting
document.getElementById('phone').addEventListener('input', function(e) {
    let value = e.target.value.replace(/[^0-9]/g, '');

    // Auto add 0 if starts with 8
    if (value.startsWith('8')) {
        value = '0' + value;
    }

    e.target.value = value;
});
</script>
@endpush
@endsection
