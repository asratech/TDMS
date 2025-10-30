@extends('layouts.sneat')

@section('title', 'Template Notifikasi - Peminjaman Test Drive')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-envelope me-2"></i>
                    Template Notifikasi
                </h5>
                <a href="{{ route('master.notification-templates.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>
                    Tambah Template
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
        @if($templates->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nama Template</th>
                            <th>Tipe</th>
                            <th>Judul</th>
                            <th>Variables</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($templates as $template)
                        <tr>
                            <td>
                                <strong>{{ $template->name }}</strong>
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $template->type }}</span>
                            </td>
                            <td>{{ $template->title }}</td>
                            <td>
                                @if($template->variables)
                                    @foreach($template->variables as $variable)
                                        <span class="badge bg-secondary me-1">{{ $variable }}</span>
                                    @endforeach
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($template->is_active)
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
                                        <a class="dropdown-item" href="{{ route('master.notification-templates.show', $template) }}">
                                            <i class="fas fa-eye me-2"></i> Detail
                                        </a>
                                        <a class="dropdown-item" href="{{ route('master.notification-templates.edit', $template) }}">
                                            <i class="fas fa-edit me-2"></i> Edit
                                        </a>
                                        <div class="dropdown-divider"></div>
                                        <form action="{{ route('master.notification-templates.destroy', $template) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger"
                                                    onclick="return confirm('Yakin ingin menghapus template ini?')">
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
            
                @if($templates->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $templates->links() }}
                    </div>
                @endif
            @else
                <div class="text-center py-5">
                    <i class="fas fa-envelope fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada template notifikasi</h5>
                    <p class="text-muted">Klik tombol "Tambah Template" untuk memulai.</p>
                    <a href="{{ route('master.notification-templates.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>
                        Tambah Template
                    </a>
                </div>
            @endif
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Panduan Template</h5>
            </div>
            <div class="card-body">
                <h6>Variabel yang Tersedia:</h6>
                <ul class="list-unstyled">
                    <li><code>@{{code}}</code> - Kode verifikasi 2FA</li>
                    <li><code>@{{transaction_number}}</code> - Nomor transaksi</li>
                    <li><code>@{{borrower_name}}</code> - Nama peminjam</li>
                    <li><code>@{{employee_id}}</code> - NIK karyawan</li>
                    <li><code>@{{branch_name}}</code> - Nama cabang</li>
                    <li><code>@{{vehicle_type}}</code> - Tipe kendaraan</li>
                    <li><code>@{{license_plate}}</code> - Nomor polisi</li>
                    <li><code>@{{loan_date}}</code> - Tanggal pinjam</li>
                    <li><code>@{{return_date}}</code> - Tanggal kembali</li>
                    <li><code>@{{purpose}}</code> - Tujuan peminjaman</li>
                </ul>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-lightbulb me-2"></i>Tips Formatting</h5>
            </div>
            <div class="card-body">
                <h6>Format WhatsApp:</h6>
                <ul class="list-unstyled">
                    <li><code>*teks*</code> - <strong>Bold</strong></li>
                    <li><code>_teks_</code> - <em>Italic</em></li>
                    <li><code>~teks~</code> - <del>Strikethrough</del></li>
                    <li><code>```teks```</code> - Monospace</li>
                    <li><code>\n</code> - Baris baru</li>
                    <li><code>\n\n</code> - Paragraf baru</li>
                </ul>
                
                <div class="alert alert-info">
                    <small><i class="fas fa-info-circle me-1"></i>
                    Gunakan variabel dengan format <code>@{{nama_variabel}}</code> untuk data dinamis.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
