@if($loanHistory->count() > 0)
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>No. Transaksi</th>
                    <th>Peminjam</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <th>KM</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($loanHistory as $loan)
                    @php
                        $isOverdue = $loan->return_date->isPast() && in_array($loan->status, ['approved', 'borrowed']);
                        $daysOverdue = $isOverdue ? $loan->return_date->diffInDays(now()) : 0;
                    @endphp
                    <tr class="{{ $isOverdue ? 'table-danger' : '' }}">
                        <td>
                            <a href="{{ route('loans.show', $loan) }}" class="text-primary fw-semibold">
                                {{ $loan->transaction_number }}
                            </a>
                        </td>
                        <td>
                            <div>
                                <span class="fw-semibold">{{ $loan->borrower_name }}</span>
                                <small class="text-muted d-block">{{ $loan->employee_id }}</small>
                            </div>
                        </td>
                        <td>
                            <small class="text-muted">{{ $loan->loan_date->format('d/m/Y') }}</small>
                        </td>
                        <td>
                            <small class="{{ $isOverdue ? 'text-danger fw-bold' : 'text-muted' }}">
                                {{ $loan->return_date->format('d/m/Y') }}
                                @if($isOverdue)
                                    <i class="bx bx-error-circle text-danger ms-1"></i>
                                @endif
                            </small>
                            @if($isOverdue)
                                <span class="badge bg-danger d-block mt-1" style="font-size: 0.6rem;">
                                    {{ $daysOverdue }} hari terlambat
                                </span>
                            @endif
                        </td>
                        <td>
                            @switch($loan->status)
                                @case('pending')
                                    <span class="badge bg-warning">Menunggu</span>
                                    @break
                                @case('approved')
                                    <span class="badge bg-success">Disetujui</span>
                                    @break
                                @case('borrowed')
                                    <span class="badge bg-info">Dipinjam</span>
                                    @break
                                @case('returned')
                                    <span class="badge bg-secondary">Dikembalikan</span>
                                    @break
                                @case('rejected')
                                    <span class="badge bg-danger">Ditolak</span>
                                    @break
                                @case('cancelled')
                                    <span class="badge bg-dark">Dibatalkan</span>
                                    @break
                            @endswitch
                        </td>
                        <td>
                            @if($loan->distance_traveled)
                                <span class="text-success fw-semibold">{{ number_format($loan->distance_traveled) }} km</span>
                            @elseif($loan->initial_km)
                                <small class="text-muted">{{ number_format($loan->initial_km) }} km</small>
                            @else
                                <small class="text-muted">-</small>
                            @endif
                        </td>
                        <td>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('loans.show', $loan) }}">
                                            <i class="bx bx-show me-2"></i>
                                            Lihat Detail
                                        </a>
                                    </li>
                                    @if($loan->status === 'borrowed')
                                        <li>
                                            <a class="dropdown-item" href="{{ route('returns.show', $loan) }}">
                                                <i class="bx bx-undo me-2"></i>
                                                Proses Pengembalian
                                            </a>
                                        </li>
                                    @endif
                                    @if(in_array($loan->status, ['pending', 'approved']))
                                        <li>
                                            <a class="dropdown-item" href="{{ route('loans.print', $loan) }}" target="_blank">
                                                <i class="bx bx-printer me-2"></i>
                                                Cetak Form
                                            </a>
                                        </li>
                                    @endif
                                </ul>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    {{-- Pagination --}}
    @if($loanHistory->hasPages())
        <div class="card-footer">
            {{ $loanHistory->appends(request()->query())->links() }}
        </div>
    @endif
@else
    <div class="text-center py-4">
        <i class="bx bx-history text-muted" style="font-size: 3rem;"></i>
        <h6 class="text-muted mt-2">Tidak Ada Data</h6>
        <p class="text-muted">Tidak ada riwayat peminjaman yang sesuai dengan filter.</p>
    </div>
@endif
