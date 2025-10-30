@extends('layouts.sneat')

@section('title', 'Master User - Peminjaman Test Drive')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-users me-2"></i>
                    Master User
                </h5>
                <a href="{{ route('master.users.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>
                    Tambah User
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

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Avatar</th>
                                <th>Employee ID</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Role</th>
                                <th>Cabang</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                            <tr>
                                <td>
                                    @if($user->avatar_path)
                                        <img src="{{ $user->avatar_path }}" alt="Avatar" class="rounded-circle" width="40" height="40" style="object-fit: cover;">
                                    @else
                                        <img src="{{ $user->avatar_url }}" alt="Avatar" class="rounded-circle" width="40" height="40" style="object-fit: cover;">
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $user->employee_id }}</strong>
                                </td>
                                <td>
                                    <div>
                                        <strong>{{ $user->name }}</strong>
                                        @if($user->id === auth()->id())
                                            <span class="badge bg-info ms-1">You</span>
                                        @endif
                                    </div>
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->phone ?? '-' }}</td>
                                <td>
                                    @switch($user->role)
                                        @case('admin')
                                            <span class="badge bg-danger">Admin</span>
                                            @break
                                        @case('holding')
                                            <span class="badge bg-warning">Holding</span>
                                            @break
                                        @case('branch_manager')
                                            <span class="badge bg-info">Branch Manager</span>
                                            @break
                                        @case('ga')
                                            <span class="badge bg-success">GA</span>
                                            @break
                                        @case('user')
                                            <span class="badge bg-secondary">User</span>
                                            @break
                                        @default
                                            <span class="badge bg-dark">{{ ucfirst($user->role) }}</span>
                                    @endswitch
                                </td>
                                <td>{{ $user->branch->name ?? '-' }}</td>
                                <td>
                                    @if($user->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-danger">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="{{ route('master.users.show', $user) }}">
                                                <i class="fas fa-eye me-2"></i> Detail
                                            </a>
                                            <a class="dropdown-item" href="{{ route('master.users.edit', $user) }}">
                                                <i class="fas fa-edit me-2"></i> Edit
                                            </a>
                                            @if($user->id !== auth()->id())
                                                @if($user->is_active)
                                                    <div class="dropdown-divider"></div>
                                                    <form action="{{ route('master.users.destroy', $user) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger"
                                                                onclick="return confirm('Yakin ingin menonaktifkan user ini?')">
                                                            <i class="fas fa-user-times me-2"></i> Nonaktifkan
                                                        </button>
                                                    </form>
                                                @else
                                                    <div class="dropdown-divider"></div>
                                                    <form action="{{ route('master.users.activate', $user) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="dropdown-item text-success">
                                                            <i class="fas fa-user-check me-2"></i> Aktifkan
                                                        </button>
                                                    </form>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    <i class="fas fa-users fa-2x mb-2 d-block"></i>
                                    Belum ada data user
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($users->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
