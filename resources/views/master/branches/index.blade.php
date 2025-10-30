@extends('layouts.sneat')

@section('title', 'Master Cabang - Peminjaman Test Drive')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-building me-2"></i>
                    Master Cabang
                </h5>
                <a href="{{ route('master.branches.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>
                    Tambah Cabang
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

<div class="card shadow">
    <div class="card-body">
        @if($branches->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Cabang</th>
                            <th>Alamat</th>
                            <th>Telepon</th>
                            <th>Manager</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($branches as $branch)
                        <tr>
                            <td><span class="badge bg-primary">{{ $branch->code }}</span></td>
                            <td>
                                <strong>{{ $branch->name }}</strong>
                                @if($branch->email)
                                    <small class="text-muted d-block">{{ $branch->email }}</small>
                                @endif
                            </td>
                            <td>{{ Str::limit($branch->address, 50) }}</td>
                            <td>{{ $branch->phone ?? '-' }}</td>
                            <td>{{ $branch->manager_name ?? '-' }}</td>
                            <td>
                                @if($branch->is_active)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Tidak Aktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="{{ route('master.branches.show', $branch) }}">
                                            <i class="fas fa-eye me-2"></i> Detail
                                        </a>
                                        <a class="dropdown-item" href="{{ route('master.branches.edit', $branch) }}">
                                            <i class="fas fa-edit me-2"></i> Edit
                                        </a>
                                        <div class="dropdown-divider"></div>
                                        <form action="{{ route('master.branches.destroy', $branch) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger"
                                                    onclick="return confirm('Yakin ingin menghapus cabang ini?')">
                                                <i class="fas fa-trash me-2"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $branches->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-building fa-4x text-muted mb-3"></i>
                <h5 class="text-muted">Belum ada data cabang</h5>
                <p class="text-muted">Klik tombol "Tambah Cabang" untuk memulai.</p>
                <a href="{{ route('master.branches.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>
                    Tambah Cabang
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
