@extends('layouts.sneat')

@section('title', 'Detail Pengembalian - Peminjaman Test Drive')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">
        <i class="fas fa-eye me-2"></i>
        Detail Pengembalian Kendaraan
    </h1>
    <div class="d-flex gap-2">
        <a href="{{ route('returns.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>
            Kembali
        </a>
        @if($return->status === 'borrowed')
            <a href="{{ route('returns.create', $return) }}" class="btn btn-warning">
                <i class="fas fa-undo me-2"></i>
                Proses Pengembalian
            </a>
        @endif
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Loan Information -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    Informasi Peminjaman
                </h6>
            </div>
            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-sm-5"><strong>No. Transaksi:</strong></div>
                    <div class="col-sm-7">
                        <span class="badge bg-info">{{ $return->transaction_number }}</span>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-5"><strong>Peminjam:</strong></div>
                    <div class="col-sm-7">{{ $return->borrower_name }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-5"><strong>Cabang:</strong></div>
                    <div class="col-sm-7">
                        <span class="badge bg-secondary">{{ $return->branch?->name ?? 'Cabang Tidak Diset' }}</span>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-5"><strong>Tanggal Pinjam:</strong></div>
                    <div class="col-sm-7">{{ $return->start_date ? \Carbon\Carbon::parse($return->start_date)->format('d/m/Y H:i') : '-' }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-5"><strong>Tanggal Kembali:</strong></div>
                    <div class="col-sm-7">{{ $return->end_date ? \Carbon\Carbon::parse($return->end_date)->format('d/m/Y H:i') : '-' }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-5"><strong>Status:</strong></div>
                    <div class="col-sm-7">
                        @if($return->status === 'borrowed')
                            <span class="badge bg-warning">Dipinjam</span>
                        @elseif($return->status === 'returned')
                            <span class="badge bg-success">Dikembalikan</span>
                        @else
                            <span class="badge bg-secondary">{{ ucfirst($return->status) }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h6 class="mb-0">
                    <i class="fas fa-car me-2"></i>
                    Informasi Kendaraan
                </h6>
            </div>
            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-sm-5"><strong>Merk:</strong></div>
                    <div class="col-sm-7">{{ $return->vehicle?->brand ?? '-' }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-5"><strong>Model:</strong></div>
                    <div class="col-sm-7">{{ $return->vehicle?->model ?? '-' }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-5"><strong>Tahun:</strong></div>
                    <div class="col-sm-7">{{ $return->vehicle?->year ?? '-' }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-5"><strong>Plat Nomor:</strong></div>
                    <div class="col-sm-7">
                        <span class="badge bg-dark">{{ $return->vehicle?->license_plate ?? '-' }}</span>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-5"><strong>Warna:</strong></div>
                    <div class="col-sm-7">{{ $return->vehicle?->color ?? '-' }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-5"><strong>Status Kendaraan:</strong></div>
                    <div class="col-sm-7">
                        @if($return->vehicle?->status === 'available')
                            <span class="badge bg-success">Tersedia</span>
                        @elseif($return->vehicle?->status === 'borrowed')
                            <span class="badge bg-warning">Dipinjam</span>
                        @elseif($return->vehicle?->status === 'maintenance')
                            <span class="badge bg-danger">Maintenance</span>
                        @else
                            <span class="badge bg-secondary">{{ ucfirst($return->vehicle?->status ?? 'Unknown') }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Return Information (if returned) -->
@if($return->status === 'returned' && $return->returned_at)
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0">
                    <i class="fas fa-clipboard-check me-2"></i>
                    Informasi Pengembalian
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="row mb-2">
                            <div class="col-sm-5"><strong>Tanggal Dikembalikan:</strong></div>
                            <div class="col-sm-7">{{ \Carbon\Carbon::parse($return->returned_at)->format('d/m/Y H:i') }}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-5"><strong>Level Bahan Bakar:</strong></div>
                            <div class="col-sm-7">{{ $return->fuel_level ?? '-' }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="row mb-2">
                            <div class="col-sm-5"><strong>Kondisi Kendaraan:</strong></div>
                            <div class="col-sm-7">
                                @if($return->vehicle_condition === 'good')
                                    <span class="badge bg-success">Baik</span>
                                @elseif($return->vehicle_condition === 'damaged')
                                    <span class="badge bg-danger">Rusak</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($return->vehicle_condition ?? 'Unknown') }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @if($return->damage_notes)
                <div class="row mt-3">
                    <div class="col-12">
                        <strong>Catatan Kerusakan:</strong>
                        <div class="mt-2 p-3 bg-light rounded">
                            {{ $return->damage_notes }}
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endif

<!-- Vehicle Photos -->
@if($beforePhotos->count() > 0 || $afterPhotos->count() > 0)
<div class="row">
    @if($beforePhotos->count() > 0)
    <div class="col-md-6 mb-4">
        <div class="card shadow">
            <div class="card-header bg-warning text-dark">
                <h6 class="mb-0">
                    <i class="fas fa-camera me-2"></i>
                    Foto Sebelum Peminjaman
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($beforePhotos as $photo)
                    <div class="col-md-6 mb-3">
                        <div class="position-relative">
                            <img src="{{ asset('storage/' . $photo->photo_path) }}" 
                                 class="img-fluid rounded shadow-sm" 
                                 alt="Foto sebelum peminjaman"
                                 style="width: 100%; height: 200px; object-fit: cover;">
                            <div class="position-absolute bottom-0 start-0 end-0 bg-dark bg-opacity-75 text-white p-2 rounded-bottom">
                                <small>{{ $photo->description ?? 'Foto kendaraan' }}</small>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif

    @if($afterPhotos->count() > 0)
    <div class="col-md-6 mb-4">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h6 class="mb-0">
                    <i class="fas fa-camera me-2"></i>
                    Foto Setelah Pengembalian
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($afterPhotos as $photo)
                    <div class="col-md-6 mb-3">
                        <div class="position-relative">
                            <img src="{{ asset('storage/' . $photo->photo_path) }}" 
                                 class="img-fluid rounded shadow-sm" 
                                 alt="Foto setelah pengembalian"
                                 style="width: 100%; height: 200px; object-fit: cover;">
                            <div class="position-absolute bottom-0 start-0 end-0 bg-dark bg-opacity-75 text-white p-2 rounded-bottom">
                                <small>{{ $photo->description ?? 'Foto kendaraan' }}</small>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endif

@endsection
