@extends('layouts.sneat')

@section('title', 'Detail User - Peminjaman Test Drive')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-user me-2"></i>
                    Detail User: {{ $user->name }}
                </h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('master.users.edit', $user) }}" class="btn btn-primary">
                        <i class="fas fa-edit me-1"></i>
                        Edit
                    </a>
                    <a href="{{ route('master.users.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>
                        Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- User Profile Section -->
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <img src="{{ $user->avatar_url }}" alt="Avatar"
                                     class="rounded-circle mb-3" width="120" height="120"
                                     style="object-fit: cover; border: 3px solid #dee2e6;">
                                
                                <h5 class="mb-1">{{ $user->name }}</h5>
                                <p class="text-muted mb-2">{{ $user->employee_id }}</p>
                                
                                @switch($user->role)
                                    @case('admin')
                                        <span class="badge bg-danger mb-3">Admin</span>
                                        @break
                                    @case('holding')
                                        <span class="badge bg-warning mb-3">Holding</span>
                                        @break
                                    @case('branch_manager')
                                        <span class="badge bg-info mb-3">Branch Manager</span>
                                        @break
                                    @case('ga')
                                        <span class="badge bg-success mb-3">GA</span>
                                        @break
                                    @case('user')
                                        <span class="badge bg-secondary mb-3">User</span>
                                        @break
                                    @default
                                        <span class="badge bg-dark mb-3">{{ ucfirst($user->role) }}</span>
                                @endswitch
                                
                                <div class="d-flex justify-content-center">
                                    @if($user->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-danger">Nonaktif</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- User Details Section -->
                    <div class="col-md-8">
                        <div class="row">
                            <div class="col-12">
                                <h6 class="mb-3">
                                    <i class="fas fa-user-circle me-2"></i>
                                    Informasi Personal
                                </h6>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-sm-4">
                                <strong>Employee ID:</strong>
                            </div>
                            <div class="col-sm-8">
                                {{ $user->employee_id }}
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-sm-4">
                                <strong>Nama Lengkap:</strong>
                            </div>
                            <div class="col-sm-8">
                                {{ $user->name }}
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-sm-4">
                                <strong>Email:</strong>
                            </div>
                            <div class="col-sm-8">
                                {{ $user->email }}
                                @if($user->email_verified_at)
                                    <span class="badge bg-success ms-2">Verified</span>
                                @else
                                    <span class="badge bg-warning ms-2">Not Verified</span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-sm-4">
                                <strong>Nomor HP:</strong>
                            </div>
                            <div class="col-sm-8">
                                {{ $user->phone ?? '-' }}
                                @if($user->phone_verified_at)
                                    <span class="badge bg-success ms-2">Verified</span>
                                @elseif($user->phone)
                                    <span class="badge bg-warning ms-2">Not Verified</span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-sm-4">
                                <strong>Role:</strong>
                            </div>
                            <div class="col-sm-8">
                                @switch($user->role)
                                    @case('admin')
                                        <span class="badge bg-danger">Admin</span>
                                        <small class="text-muted ms-2">Full access to all features</small>
                                        @break
                                    @case('holding')
                                        <span class="badge bg-warning">Holding</span>
                                        <small class="text-muted ms-2">Master data and reports access</small>
                                        @break
                                    @case('branch_manager')
                                        <span class="badge bg-info">Branch Manager</span>
                                        <small class="text-muted ms-2">Branch operations and approvals</small>
                                        @break
                                    @case('ga')
                                        <span class="badge bg-success">GA</span>
                                        <small class="text-muted ms-2">General affairs and approvals</small>
                                        @break
                                    @case('user')
                                        <span class="badge bg-secondary">User</span>
                                        <small class="text-muted ms-2">Basic loan request access</small>
                                        @break
                                    @default
                                        <span class="badge bg-dark">{{ ucfirst($user->role) }}</span>
                                @endswitch
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-sm-4">
                                <strong>Cabang:</strong>
                            </div>
                            <div class="col-sm-8">
                                @if($user->branch)
                                    {{ $user->branch->name }} ({{ $user->branch->code }})
                                    <br>
                                    <small class="text-muted">{{ $user->branch->address }}</small>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        
                        <div class="row">
                            <div class="col-12">
                                <h6 class="mb-3">
                                    <i class="fas fa-bell me-2"></i>
                                    Pengaturan Notifikasi
                                </h6>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-sm-4">
                                <strong>Notifikasi Aktif:</strong>
                            </div>
                            <div class="col-sm-8">
                                @if($user->notification_enabled)
                                    <span class="badge bg-success">Ya</span>
                                @else
                                    <span class="badge bg-danger">Tidak</span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-sm-4">
                                <strong>Notifikasi Permohonan Baru:</strong>
                            </div>
                            <div class="col-sm-8">
                                @if($user->notification_new_request)
                                    <span class="badge bg-success">Ya</span>
                                @else
                                    <span class="badge bg-danger">Tidak</span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-sm-4">
                                <strong>Notifikasi Approval:</strong>
                            </div>
                            <div class="col-sm-8">
                                @if($user->notification_approval_needed)
                                    <span class="badge bg-success">Ya</span>
                                @else
                                    <span class="badge bg-danger">Tidak</span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-sm-4">
                                <strong>Notifikasi Update Status:</strong>
                            </div>
                            <div class="col-sm-8">
                                @if($user->notification_status_update)
                                    <span class="badge bg-success">Ya</span>
                                @else
                                    <span class="badge bg-danger">Tidak</span>
                                @endif
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        
                        <div class="row">
                            <div class="col-12">
                                <h6 class="mb-3">
                                    <i class="fas fa-clock me-2"></i>
                                    Informasi Sistem
                                </h6>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-sm-4">
                                <strong>Dibuat:</strong>
                            </div>
                            <div class="col-sm-8">
                                {{ $user->created_at->format('d F Y, H:i') }} WIB
                                <small class="text-muted">({{ $user->created_at->diffForHumans() }})</small>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-sm-4">
                                <strong>Terakhir Update:</strong>
                            </div>
                            <div class="col-sm-8">
                                {{ $user->updated_at->format('d F Y, H:i') }} WIB
                                <small class="text-muted">({{ $user->updated_at->diffForHumans() }})</small>
                            </div>
                        </div>
                        
                        @if($user->email_verified_at)
                        <div class="row mb-3">
                            <div class="col-sm-4">
                                <strong>Email Verified:</strong>
                            </div>
                            <div class="col-sm-8">
                                {{ $user->email_verified_at->format('d F Y, H:i') }} WIB
                            </div>
                        </div>
                        @endif
                        
                        @if($user->phone_verified_at)
                        <div class="row mb-3">
                            <div class="col-sm-4">
                                <strong>Phone Verified:</strong>
                            </div>
                            <div class="col-sm-8">
                                {{ $user->phone_verified_at->format('d F Y, H:i') }} WIB
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="d-flex justify-content-end gap-2">
                            @if($user->id !== auth()->id())
                                @if($user->is_active)
                                    <form action="{{ route('master.users.destroy', $user) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger"
                                                onclick="return confirm('Yakin ingin menonaktifkan user ini?')">
                                            <i class="fas fa-user-times me-1"></i>
                                            Nonaktifkan User
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('master.users.activate', $user) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-success">
                                            <i class="fas fa-user-check me-1"></i>
                                            Aktifkan User
                                        </button>
                                    </form>
                                @endif
                            @endif
                            
                            <a href="{{ route('master.users.edit', $user) }}" class="btn btn-primary">
                                <i class="fas fa-edit me-1"></i>
                                Edit User
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
