@extends('layouts.sneat')

@section('title', 'Detail Template Notifikasi - Peminjaman Test Drive')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-envelope me-2"></i>
                    Detail Template: {{ $notificationTemplate->name }}
                </h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('master.notification-templates.edit', $notificationTemplate) }}" class="btn btn-primary">
                        <i class="fas fa-edit me-1"></i>
                        Edit
                    </a>
                    <a href="{{ route('master.notification-templates.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>
                        Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Template Information -->
                    <div class="col-md-6">
                        <h6 class="mb-3">
                            <i class="fas fa-info-circle me-2"></i>
                            Informasi Template
                        </h6>
                        
                        <div class="row mb-3">
                            <div class="col-sm-4">
                                <strong>Nama Template:</strong>
                            </div>
                            <div class="col-sm-8">
                                {{ $notificationTemplate->name }}
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-sm-4">
                                <strong>Tipe:</strong>
                            </div>
                            <div class="col-sm-8">
                                <span class="badge bg-info">{{ $notificationTemplate->type }}</span>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-sm-4">
                                <strong>Judul:</strong>
                            </div>
                            <div class="col-sm-8">
                                {{ $notificationTemplate->title }}
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-sm-4">
                                <strong>Status:</strong>
                            </div>
                            <div class="col-sm-8">
                                @if($notificationTemplate->is_active)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Tidak Aktif</span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-sm-4">
                                <strong>Dibuat:</strong>
                            </div>
                            <div class="col-sm-8">
                                {{ $notificationTemplate->created_at->format('d F Y, H:i') }} WIB
                                <small class="text-muted">({{ $notificationTemplate->created_at->diffForHumans() }})</small>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-sm-4">
                                <strong>Terakhir Update:</strong>
                            </div>
                            <div class="col-sm-8">
                                {{ $notificationTemplate->updated_at->format('d F Y, H:i') }} WIB
                                <small class="text-muted">({{ $notificationTemplate->updated_at->diffForHumans() }})</small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Variables Section -->
                    <div class="col-md-6">
                        <h6 class="mb-3">
                            <i class="fas fa-tags me-2"></i>
                            Variabel Template
                        </h6>
                        
                        @if($notificationTemplate->variables && count($notificationTemplate->variables) > 0)
                            <div class="mb-3">
                                @foreach($notificationTemplate->variables as $variable)
                                    <span class="badge bg-secondary me-1 mb-1">{{ $variable }}</span>
                                @endforeach
                            </div>
                            
                            <div class="alert alert-info">
                                <small>
                                    <i class="fas fa-lightbulb me-1"></i>
                                    <strong>Cara Penggunaan:</strong><br>
                                    Gunakan format <code>@{{nama_variabel}}</code> dalam template untuk menampilkan data dinamis.
                                </small>
                            </div>
                        @else
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-1"></i>
                                Template ini tidak memiliki variabel dinamis.
                            </div>
                        @endif
                    </div>
                </div>
                
                <hr class="my-4">
                
                <!-- Template Content -->
                <div class="row">
                    <div class="col-12">
                        <h6 class="mb-3">
                            <i class="fas fa-file-alt me-2"></i>
                            Isi Template
                        </h6>
                        
                        <div class="card bg-light">
                            <div class="card-body">
                                <pre class="mb-0" style="white-space: pre-wrap; font-family: inherit;">{{ $notificationTemplate->template }}</pre>
                            </div>
                        </div>
                    </div>
                </div>
                
                @if($notificationTemplate->variables && count($notificationTemplate->variables) > 0)
                <hr class="my-4">
                
                <!-- Preview Section -->
                <div class="row">
                    <div class="col-12">
                        <h6 class="mb-3">
                            <i class="fas fa-eye me-2"></i>
                            Preview dengan Data Sample
                        </h6>
                        
                        <div class="card bg-success bg-opacity-10 border-success">
                            <div class="card-body">
                                <pre class="mb-0 text-success" style="white-space: pre-wrap; font-family: inherit;">{{ $notificationTemplate->renderTemplate([
                                    'code' => '123456',
                                    'transaction_number' => 'TXN-2024-001',
                                    'borrower_name' => 'John Doe',
                                    'employee_id' => 'EMP001',
                                    'branch_name' => 'Cabang Pusat',
                                    'vehicle_type' => 'Toyota Avanza',
                                    'license_plate' => 'B 1234 ABC',
                                    'loan_date' => '25 Juni 2024',
                                    'return_date' => '26 Juni 2024',
                                    'purpose' => 'Kunjungan klien'
                                ]) }}</pre>
                            </div>
                        </div>
                        
                        <div class="alert alert-info mt-3">
                            <small>
                                <i class="fas fa-info-circle me-1"></i>
                                Preview di atas menggunakan data sample. Data sebenarnya akan diambil dari sistem saat template digunakan.
                            </small>
                        </div>
                    </div>
                </div>
                @endif
                
                <!-- Action Buttons -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="d-flex justify-content-end gap-2">
                            <form action="{{ route('master.notification-templates.destroy', $notificationTemplate) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" 
                                        onclick="return confirm('Yakin ingin menghapus template ini?')">
                                    <i class="fas fa-trash me-1"></i>
                                    Hapus Template
                                </button>
                            </form>
                            
                            <a href="{{ route('master.notification-templates.edit', $notificationTemplate) }}" class="btn btn-primary">
                                <i class="fas fa-edit me-1"></i>
                                Edit Template
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
