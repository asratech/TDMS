@extends('layouts.sneat')

@section('title', 'Laporan Peminjaman - Peminjaman Test Drive')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Laporan Peminjaman Kendaraan</h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('reports.index') }}" class="btn btn-secondary">
                        <i class="bx bx-arrow-back me-1"></i>
                        Kembali
                    </a>
                    <a href="{{ route('reports.export.loan-report', request()->query()) }}" class="btn btn-success">
                        <i class="bx bx-download me-1"></i>
                        Export CSV
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Filter Form -->
                <form method="GET" action="{{ route('reports.loan-report') }}" class="mb-4">
                    <div class="row">
                        <div class="col-md-3">
                            <label for="branch_id" class="form-label">Filter Cabang</label>
                            <select class="form-select" id="branch_id" name="branch_id">
                                <option value="">Semua Cabang</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}" {{ $branchId == $branch->id ? 'selected' : '' }}>
                                        {{ $branch->name }} ({{ $branch->code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="start_date" class="form-label">Tanggal Mulai</label>
                            <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $startDate->format('Y-m-d') }}">
                        </div>
                        <div class="col-md-3">
                            <label for="end_date" class="form-label">Tanggal Akhir</label>
                            <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $endDate->format('Y-m-d') }}">
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="bx bx-search me-1"></i>
                                Filter
                            </button>
                            <a href="{{ route('reports.loan-report') }}" class="btn btn-outline-secondary">
                                <i class="bx bx-refresh me-1"></i>
                                Reset
                            </a>
                        </div>
                    </div>
                </form>

                <!-- Statistics Summary -->
                <div class="row mb-4">
                    <div class="col-md-2">
                        <div class="card bg-label-primary">
                            <div class="card-body text-center">
                                <h4 class="card-title text-primary">{{ $stats['total'] }}</h4>
                                <p class="mb-0 small">Total</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card bg-label-warning">
                            <div class="card-body text-center">
                                <h4 class="card-title text-warning">{{ $stats['pending'] }}</h4>
                                <p class="mb-0 small">Pending</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card bg-label-success">
                            <div class="card-body text-center">
                                <h4 class="card-title text-success">{{ $stats['approved'] }}</h4>
                                <p class="mb-0 small">Approved</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card bg-label-info">
                            <div class="card-body text-center">
                                <h4 class="card-title text-info">{{ $stats['borrowed'] }}</h4>
                                <p class="mb-0 small">Dipinjam</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card bg-label-primary">
                            <div class="card-body text-center">
                                <h4 class="card-title text-primary">{{ $stats['returned'] }}</h4>
                                <p class="mb-0 small">Dikembalikan</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card bg-label-danger">
                            <div class="card-body text-center">
                                <h4 class="card-title text-danger">{{ $stats['rejected'] }}</h4>
                                <p class="mb-0 small">Ditolak</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Period Info -->
                <div class="alert alert-info">
                    <i class="bx bx-info-circle me-2"></i>
                    <strong>Periode Laporan:</strong> {{ $startDate->format('d F Y') }} - {{ $endDate->format('d F Y') }}
                    @if($branchId)
                        | <strong>Cabang:</strong> {{ $branches->find($branchId)->name ?? 'Unknown' }}
                    @else
                        | <strong>Cabang:</strong> Semua Cabang
                    @endif
                </div>

                <!-- Data Table -->
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>No. Transaksi</th>
                                <th>Peminjam</th>
                                <th>Kendaraan</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                                <th>Tujuan</th>
                                <th>Status</th>
                                <th>Cabang</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($loans as $index => $loan)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $loan->transaction_number }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $loan->created_at->format('d/m/Y H:i') }}</small>
                                </td>
                                <td>
                                    <div>
                                        <strong>{{ $loan->borrower_name }}</strong>
                                        <br>
                                        <small class="text-muted">NIK: {{ $loan->employee_id }}</small>
                                        <br>
                                        <small class="text-muted">{{ $loan->phone }}</small>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <strong>{{ $loan->vehicle->vehicle_type ?? '-' }}</strong>
                                        <br>
                                        <span class="badge bg-primary">{{ $loan->vehicle->license_plate ?? '-' }}</span>
                                    </div>
                                </td>
                                <td>{{ $loan->loan_date->format('d/m/Y') }}</td>
                                <td>{{ $loan->return_date->format('d/m/Y') }}</td>
                                <td>
                                    <span class="text-truncate" style="max-width: 150px;" title="{{ $loan->purpose }}">
                                        {{ Str::limit($loan->purpose, 30) }}
                                    </span>
                                </td>
                                <td>
                                    @switch($loan->status)
                                        @case('pending')
                                            <span class="badge bg-warning">Pending</span>
                                            @break
                                        @case('approved')
                                            <span class="badge bg-success">Approved</span>
                                            @break
                                        @case('borrowed')
                                            <span class="badge bg-info">Dipinjam</span>
                                            @break
                                        @case('returned')
                                            <span class="badge bg-primary">Dikembalikan</span>
                                            @break
                                        @case('rejected')
                                            <span class="badge bg-danger">Ditolak</span>
                                            @break
                                        @default
                                            <span class="badge bg-secondary">{{ ucfirst($loan->status) }}</span>
                                    @endswitch
                                </td>
                                <td>{{ $loan->branch->name ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-5">
                                    <i class="bx bx-info-circle me-1"></i>
                                    Tidak ada data peminjaman pada periode yang dipilih
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($loans->count() > 0)
                <!-- Summary Footer -->
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title">Ringkasan Laporan</h6>
                                <ul class="list-unstyled mb-0">
                                    <li><strong>Total Peminjaman:</strong> {{ $stats['total'] }} transaksi</li>
                                    <li><strong>Periode:</strong> {{ $startDate->format('d F Y') }} - {{ $endDate->format('d F Y') }}</li>
                                    <li><strong>Cabang:</strong> {{ $branchId ? $branches->find($branchId)->name : 'Semua Cabang' }}</li>
                                    <li><strong>Dicetak:</strong> {{ now()->format('d F Y, H:i') }} WIB</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title">Distribusi Status</h6>
                                <div class="row">
                                    <div class="col-6">
                                        <small>Pending: <strong>{{ $stats['pending'] }}</strong></small><br>
                                        <small>Approved: <strong>{{ $stats['approved'] }}</strong></small><br>
                                        <small>Dipinjam: <strong>{{ $stats['borrowed'] }}</strong></small>
                                    </div>
                                    <div class="col-6">
                                        <small>Dikembalikan: <strong>{{ $stats['returned'] }}</strong></small><br>
                                        <small>Ditolak: <strong>{{ $stats['rejected'] }}</strong></small><br>
                                        <small>Total: <strong>{{ $stats['total'] }}</strong></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Set max date to today
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('start_date').setAttribute('max', today);
    document.getElementById('end_date').setAttribute('max', today);
    
    // Validate date range
    document.getElementById('start_date').addEventListener('change', function() {
        const startDate = this.value;
        const endDateInput = document.getElementById('end_date');
        endDateInput.setAttribute('min', startDate);
        
        if (endDateInput.value && endDateInput.value < startDate) {
            endDateInput.value = startDate;
        }
    });
    
    document.getElementById('end_date').addEventListener('change', function() {
        const endDate = this.value;
        const startDateInput = document.getElementById('start_date');
        startDateInput.setAttribute('max', endDate);
        
        if (startDateInput.value && startDateInput.value > endDate) {
            startDateInput.value = endDate;
        }
    });
});
</script>
@endpush
