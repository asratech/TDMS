@extends('layouts.sneat')

@section('title', 'Detail Approval - Peminjaman Test Drive')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-clipboard-check me-2"></i>
                    Detail Approval - {{ $approval->transaction_number }}
                </h5>
                <div class="d-flex gap-2">
                    @php
                        $branchApproval = $approval->approvals->where('approval_level', 'branch_manager')->first();
                        $finalApproval = $approval->approvals->whereIn('approval_level', ['ga', 'holding'])->first();
                        $canApprove = false;
                        
                        if (auth()->user()->role === 'branch_manager') {
                            $canApprove = !$branchApproval || $branchApproval->status === 'pending';
                        } elseif (in_array(auth()->user()->role, ['ga', 'holding'])) {
                            $canApprove = $branchApproval && $branchApproval->status === 'approved' && 
                                         (!$finalApproval || $finalApproval->status === 'pending');
                        }
                    @endphp
                    
                    @if($canApprove)
                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#approveModal">
                            <i class="fas fa-check me-1"></i> Setujui
                        </button>
                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">
                            <i class="fas fa-times me-1"></i> Tolak
                        </button>
                    @endif
                    
                    <a href="{{ route('approvals.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                </div>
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

                <div class="row">
                    <!-- Loan Request Information -->
                    <div class="col-md-8">
                        <h6 class="mb-3">
                            <i class="fas fa-info-circle me-2"></i>
                            Informasi Peminjaman
                        </h6>
                        
                        <div class="row mb-3">
                            <div class="col-sm-4"><strong>Nomor Transaksi:</strong></div>
                            <div class="col-sm-8">{{ $approval->transaction_number }}</div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-sm-4"><strong>Nama Peminjam:</strong></div>
                            <div class="col-sm-8">{{ $approval->borrower_name }}</div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-sm-4"><strong>NIK/Employee ID:</strong></div>
                            <div class="col-sm-8">{{ $approval->employee_id }}</div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-sm-4"><strong>No. Telepon:</strong></div>
                            <div class="col-sm-8">{{ $approval->phone }}</div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-sm-4"><strong>Cabang:</strong></div>
                            <div class="col-sm-8">
                                <span class="badge bg-primary">{{ $approval->branch?->name ?? 'Cabang Tidak Diset' }}</span>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-sm-4"><strong>Tujuan Peminjaman:</strong></div>
                            <div class="col-sm-8">{{ $approval->purpose }}</div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-sm-4"><strong>Tanggal Peminjaman:</strong></div>
                            <div class="col-sm-8">{{ $approval->loan_date->format('d F Y') }}</div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-sm-4"><strong>Tanggal Pengembalian:</strong></div>
                            <div class="col-sm-8">{{ $approval->return_date->format('d F Y') }}</div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-sm-4"><strong>Durasi:</strong></div>
                            <div class="col-sm-8">{{ $approval->loan_date->diffInDays($approval->return_date) + 1 }} hari</div>
                        </div>
                        
                        @if($approval->notes)
                        <div class="row mb-3">
                            <div class="col-sm-4"><strong>Catatan:</strong></div>
                            <div class="col-sm-8">{{ $approval->notes }}</div>
                        </div>
                        @endif
                    </div>
                    
                    <!-- Vehicle Information -->
                    <div class="col-md-4">
                        <h6 class="mb-3">
                            <i class="fas fa-car me-2"></i>
                            Informasi Kendaraan
                        </h6>
                        
                        <div class="card bg-light">
                            <div class="card-body">
                                <div class="text-center mb-3">
                                    <i class="fas fa-car fa-3x text-primary"></i>
                                </div>
                                
                                <div class="mb-2">
                                    <strong>Tipe Kendaraan:</strong><br>
                                    {{ $approval->vehicle?->vehicle_type ?? 'Kendaraan Tidak Diset' }}
                                </div>

                                <div class="mb-2">
                                    <strong>Nomor Polisi:</strong><br>
                                    <span class="badge bg-dark">{{ $approval->vehicle?->license_plate ?? 'N/A' }}</span>
                                </div>

                                <div class="mb-2">
                                    <strong>Warna:</strong><br>
                                    {{ $approval->vehicle?->color ?? 'N/A' }}
                                </div>

                                <div class="mb-2">
                                    <strong>No. Rangka:</strong><br>
                                    <small class="text-muted">{{ $approval->vehicle?->chassis_number ?? 'N/A' }}</small>
                                </div>

                                <div class="mb-2">
                                    <strong>No. Mesin:</strong><br>
                                    <small class="text-muted">{{ $approval->vehicle?->engine_number ?? 'N/A' }}</small>
                                </div>

                                <div class="mb-0">
                                    <strong>Status:</strong><br>
                                    @switch($approval->vehicle?->status)
                                        @case('available')
                                            <span class="badge bg-success">Tersedia</span>
                                            @break
                                        @case('borrowed')
                                            <span class="badge bg-warning">Dipinjam</span>
                                            @break
                                        @case('maintenance')
                                            <span class="badge bg-danger">Maintenance</span>
                                            @break
                                    @endswitch
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <hr class="my-4">
                
                <!-- Approval Status -->
                <div class="row">
                    <div class="col-12">
                        <h6 class="mb-3">
                            <i class="fas fa-tasks me-2"></i>
                            Status Approval
                        </h6>
                        
                        <div class="row">
                            <!-- Level 1: Branch Manager -->
                            <div class="col-md-6">
                                <div class="card border-primary">
                                    <div class="card-header bg-primary text-white">
                                        <h6 class="mb-0">
                                            <i class="fas fa-user-tie me-2"></i>
                                            Level 1 - Branch Manager
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        @if($branchApproval)
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <strong>{{ $branchApproval->approver?->name ?? 'Approver Tidak Diset' }}</strong>
                                                @switch($branchApproval->status)
                                                    @case('approved')
                                                        <span class="badge bg-success">✓ Disetujui</span>
                                                        @break
                                                    @case('rejected')
                                                        <span class="badge bg-danger">✗ Ditolak</span>
                                                        @break
                                                    @default
                                                        <span class="badge bg-warning">⏳ Menunggu</span>
                                                @endswitch
                                            </div>
                                            
                                            @if($branchApproval->approved_at)
                                                <small class="text-muted">
                                                    {{ $branchApproval->approved_at->format('d F Y, H:i') }} WIB
                                                </small>
                                            @endif
                                            
                                            @if($branchApproval->notes)
                                                <div class="mt-2">
                                                    <small><strong>Catatan:</strong></small>
                                                    <div class="alert alert-info py-2 mt-1">
                                                        <small>{{ $branchApproval->notes }}</small>
                                                    </div>
                                                </div>
                                            @endif
                                        @else
                                            <div class="text-center text-muted">
                                                <i class="fas fa-clock fa-2x mb-2"></i>
                                                <p class="mb-0">Menunggu approval branch manager</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Level 2: GA/Holding -->
                            <div class="col-md-6">
                                <div class="card border-success">
                                    <div class="card-header bg-success text-white">
                                        <h6 class="mb-0">
                                            <i class="fas fa-user-shield me-2"></i>
                                            Level 2 - GA/Holding
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        @if($finalApproval)
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <strong>{{ $finalApproval->approver?->name ?? 'Approver Tidak Diset' }}</strong>
                                                @switch($finalApproval->status)
                                                    @case('approved')
                                                        <span class="badge bg-success">✓ Disetujui</span>
                                                        @break
                                                    @case('rejected')
                                                        <span class="badge bg-danger">✗ Ditolak</span>
                                                        @break
                                                    @default
                                                        <span class="badge bg-warning">⏳ Menunggu</span>
                                                @endswitch
                                            </div>
                                            
                                            @if($finalApproval->approved_at)
                                                <small class="text-muted">
                                                    {{ $finalApproval->approved_at->format('d F Y, H:i') }} WIB
                                                </small>
                                            @endif
                                            
                                            @if($finalApproval->notes)
                                                <div class="mt-2">
                                                    <small><strong>Catatan:</strong></small>
                                                    <div class="alert alert-info py-2 mt-1">
                                                        <small>{{ $finalApproval->notes }}</small>
                                                    </div>
                                                </div>
                                            @endif
                                        @else
                                            <div class="text-center text-muted">
                                                <i class="fas fa-pause-circle fa-2x mb-2"></i>
                                                <p class="mb-0">
                                                    @if($branchApproval && $branchApproval->status === 'approved')
                                                        Menunggu approval GA/Holding
                                                    @else
                                                        Menunggu approval branch manager
                                                    @endif
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Approval Modals -->
@if($canApprove)
    <!-- Approve Modal -->
    <div class="modal fade" id="approveModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-check text-success me-2"></i>
                        Setujui Peminjaman
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('approvals.approve', $approval) }}" method="POST">
                    @csrf
                    <input type="hidden" name="action" value="approve">
                    <div class="modal-body">
                        <div class="alert alert-success">
                            <h6 class="mb-2">Konfirmasi Approval:</h6>
                            <p class="mb-0">Anda akan menyetujui peminjaman <strong>{{ $approval->transaction_number }}</strong> untuk <strong>{{ $approval->borrower_name }}</strong>.</p>
                        </div>

                        <div class="mb-3">
                            <label for="notes_approve" class="form-label">Catatan (Opsional)</label>
                            <textarea class="form-control" id="notes_approve" name="notes" rows="3"
                                      placeholder="Tambahkan catatan approval..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-check me-1"></i> Setujui Peminjaman
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Reject Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-times text-danger me-2"></i>
                        Tolak Peminjaman
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('approvals.approve', $approval) }}" method="POST">
                    @csrf
                    <input type="hidden" name="action" value="reject">
                    <div class="modal-body">
                        <div class="alert alert-warning">
                            <h6 class="mb-2">Konfirmasi Penolakan:</h6>
                            <p class="mb-0">Anda akan menolak peminjaman <strong>{{ $approval->transaction_number }}</strong> untuk <strong>{{ $approval->borrower_name }}</strong>.</p>
                        </div>

                        <div class="mb-3">
                            <label for="notes_reject" class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="notes_reject" name="notes" rows="3"
                                      placeholder="Jelaskan alasan penolakan..." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-times me-1"></i> Tolak Peminjaman
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
