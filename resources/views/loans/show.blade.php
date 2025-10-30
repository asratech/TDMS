@extends('layouts.sneat')

@section('title', 'Detail Peminjaman - Peminjaman Test Drive')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Detail Peminjaman</h1>
        <p class="text-muted mb-0">{{ $loan->transaction_number }}</p>
    </div>
    <div>
        @if(in_array($loan->status, ['pending', 'approved']))
            <a href="{{ route('loans.print', $loan) }}" class="btn btn-success" target="_blank">
                <i class="fas fa-print me-2"></i>
                Cetak Form
            </a>
        @endif

        @if($loan->status === 'pending' && $loan->user_id === auth()->id())
            <a href="{{ route('loans.edit', $loan) }}" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>
                Edit
            </a>
        @endif

        <a href="{{ route('loans.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>
            Kembali
        </a>
    </div>
</div>

<div class="row">
    <!-- Main Information -->
    <div class="col-lg-8">
        <!-- Status Card -->
        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-1">Status Peminjaman</h5>
                        <p class="text-muted mb-0">{{ $loan->created_at->format('d F Y, H:i') }}</p>
                    </div>
                    <div>
                        @switch($loan->status)
                            @case('pending')
                                <span class="badge bg-warning fs-6">Menunggu Approval</span>
                                @break
                            @case('approved')
                                <span class="badge bg-success fs-6">Disetujui</span>
                                @break
                            @case('rejected')
                                <span class="badge bg-danger fs-6">Ditolak</span>
                                @break
                            @case('borrowed')
                                <span class="badge bg-info fs-6">Sedang Dipinjam</span>
                                @break
                            @case('returned')
                                <span class="badge bg-secondary fs-6">Dikembalikan</span>
                                @break
                        @endswitch
                    </div>
                </div>
            </div>
        </div>

        <!-- Borrower Information -->
        <div class="card shadow mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-user me-2"></i>Informasi Peminjam</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold">Nama Lengkap:</td>
                                <td>{{ $loan->borrower_name }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">NIK Karyawan:</td>
                                <td>{{ $loan->employee_id }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Nomor HP:</td>
                                <td>{{ $loan->phone }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold">Cabang:</td>
                                <td>{{ $loan->branch->name }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Dibuat oleh:</td>
                                <td>{{ $loan->user->name }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="mt-3">
                    <h6 class="fw-bold">Tujuan Peminjaman:</h6>
                    <p class="text-muted">{{ $loan->purpose }}</p>
                </div>
            </div>
        </div>

        <!-- Vehicle Information -->
        <div class="card shadow mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-car me-2"></i>Informasi Kendaraan</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold">Tipe Kendaraan:</td>
                                <td>{{ $loan->vehicle->vehicle_type }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Nomor Polisi:</td>
                                <td><span class="badge bg-primary">{{ $loan->vehicle->license_plate }}</span></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Warna:</td>
                                <td>{{ $loan->vehicle->color }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold">Tanggal Pinjam:</td>
                                <td>{{ $loan->loan_date->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Tanggal Kembali:</td>
                                <td>{{ $loan->return_date->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">KM Awal:</td>
                                <td>{{ number_format($loan->initial_km) }} km</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Vehicle Photos (Before Loan) -->
        @if($loan->vehiclePhotos->count() > 0)
        <div class="card shadow mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-camera me-2"></i>Foto Kendaraan</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($loan->vehiclePhotos->where('stage', 'before_loan') as $photo)
                    <div class="col-md-6 col-lg-4 mb-3">
                        <div class="card">
                            <img src="{{ asset('storage/' . $photo->photo_path) }}"
                                 class="card-img-top"
                                 alt="{{ ucfirst($photo->photo_type) }}"
                                 style="height: 200px; object-fit: cover;"
                                 data-bs-toggle="modal"
                                 data-bs-target="#photoModal{{ $photo->id }}">
                            <div class="card-body p-2">
                                <small class="text-muted">{{ ucfirst(str_replace('_', ' ', $photo->photo_type)) }}</small>
                            </div>
                        </div>

                        <!-- Photo Modal -->
                        <div class="modal fade" id="photoModal{{ $photo->id }}" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">{{ ucfirst(str_replace('_', ' ', $photo->photo_type)) }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body text-center">
                                        <img src="{{ asset('storage/' . $photo->photo_path) }}"
                                             class="img-fluid"
                                             alt="{{ ucfirst($photo->photo_type) }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Return Photos (After Return) -->
        @php
            // Gabungkan foto pengembalian dari dua format:
            // - Format baru: foto berada di loanReturn->vehiclePhotos dengan stage 'after_return'
            // - Format lama: foto berada di loan->vehiclePhotos dengan stage 'after_return'
            $returnPhotos = collect();
            if ($loan->loanReturn && $loan->loanReturn->vehiclePhotos) {
                $returnPhotos = $loan->loanReturn->vehiclePhotos->where('stage', 'after_return');
            }
            $oldReturnPhotos = $loan->vehiclePhotos->where('stage', 'after_return');
            $returnPhotos = $returnPhotos->merge($oldReturnPhotos);
        @endphp

        @if($returnPhotos->count() > 0)
        <div class="card shadow mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-camera me-2"></i>Foto Pengembalian</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($returnPhotos as $photo)
                    <div class="col-md-6 col-lg-4 mb-3">
                        <div class="card">
                            <img src="{{ asset('storage/' . $photo->photo_path) }}"
                                 class="card-img-top"
                                 alt="{{ ucfirst($photo->photo_type) }}"
                                 style="height: 200px; object-fit: cover;"
                                 data-bs-toggle="modal"
                                 data-bs-target="#returnPhotoModal{{ $photo->id }}">
                            <div class="card-body p-2">
                                <small class="text-muted">{{ ucfirst(str_replace('_', ' ', $photo->photo_type)) }}</small>
                            </div>
                        </div>

                        <!-- Return Photo Modal -->
                        <div class="modal fade" id="returnPhotoModal{{ $photo->id }}" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">{{ ucfirst(str_replace('_', ' ', $photo->photo_type)) }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body text-center">
                                        <img src="{{ asset('storage/' . $photo->photo_path) }}"
                                             class="img-fluid"
                                             alt="{{ ucfirst($photo->photo_type) }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Quick Actions -->
        <div class="card shadow mb-4">
            <div class="card-header">
                <h5 class="mb-0">Aksi</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    @if($loan->status === 'pending' && $loan->user_id === auth()->id())
                        <a href="{{ route('loans.edit', $loan) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i>
                            Edit Peminjaman
                        </a>

                        <form action="{{ route('loans.destroy', $loan) }}" method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus peminjaman ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="fas fa-trash me-2"></i>
                                Hapus Peminjaman
                            </button>
                        </form>
                    @endif

                    @if(in_array($loan->status, ['pending', 'approved']))
                        <a href="{{ route('loans.print', $loan) }}" class="btn btn-success" target="_blank">
                            <i class="fas fa-print me-2"></i>
                            Cetak Form Peminjaman
                        </a>
                    @endif

                    @if($loan->status === 'borrowed')
                        <button type="button" class="btn btn-info"
                                data-bs-toggle="modal" data-bs-target="#returnModal">
                            <i class="fas fa-undo me-2"></i>
                            Kembalikan Kendaraan
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <!-- Approval Status -->
        @if($loan->approvals->count() > 0)
        <div class="card shadow mb-4">
            <div class="card-header">
                <h5 class="mb-0">Status Approval</h5>
            </div>
            <div class="card-body">
                @foreach($loan->approvals as $approval)
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <div class="fw-bold">{{ ucfirst($approval->approval_level) }}</div>
                        <small class="text-muted">{{ $approval->approver?->name ?? 'Tidak diketahui' }}</small>
                    </div>
                    <div>
                        @switch($approval->status)
                            @case('approved')
                                <span class="badge bg-success">Disetujui</span>
                                @break
                            @case('rejected')
                                <span class="badge bg-danger">Ditolak</span>
                                @break
                            @default
                                <span class="badge bg-warning">Menunggu</span>
                        @endswitch
                    </div>
                </div>
                @if($approval->notes)
                    <div class="alert alert-info">
                        <small>{{ $approval->notes }}</small>
                    </div>
                @endif
                @endforeach
            </div>
        </div>
        @endif

        <!-- Timeline -->
        <div class="card shadow">
            <div class="card-header">
                <h5 class="mb-0">Timeline</h5>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-marker bg-primary"></div>
                        <div class="timeline-content">
                            <h6 class="mb-1">Peminjaman Dibuat</h6>
                            <small class="text-muted">{{ $loan->created_at->format('d/m/Y H:i') }}</small>
                        </div>
                    </div>

                    @if($loan->approved_at)
                    <div class="timeline-item">
                        <div class="timeline-marker bg-success"></div>
                        <div class="timeline-content">
                            <h6 class="mb-1">Disetujui</h6>
                            <small class="text-muted">{{ $loan->approved_at->format('d/m/Y H:i') }}</small>
                            @if($loan->approver)
                                <br><small class="text-muted">oleh {{ $loan->approver->name }}</small>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Return Modal -->
@if($loan->status === 'borrowed')
<div class="modal fade" id="returnModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Kembalikan Kendaraan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('loans.return', $loan) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Yakin ingin mengembalikan kendaraan <strong>{{ $loan->vehicle->vehicle_type }} ({{ $loan->vehicle->license_plate }})</strong>?</p>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Anda akan diarahkan ke form pengembalian untuk melengkapi data dan foto.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Ya, Kembalikan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@push('styles')
<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-item:not(:last-child)::before {
    content: '';
    position: absolute;
    left: -22px;
    top: 20px;
    width: 2px;
    height: calc(100% + 10px);
    background-color: #dee2e6;
}

.timeline-marker {
    position: absolute;
    left: -26px;
    top: 4px;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    border: 2px solid #fff;
    box-shadow: 0 0 0 2px #dee2e6;
}

.card img {
    cursor: pointer;
    transition: transform 0.2s;
}

.card img:hover {
    transform: scale(1.05);
}
</style>
@endpush
@endsection
