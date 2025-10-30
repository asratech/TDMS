@extends('layouts.sneat')

@section('title', 'Reset Database Transaksi')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold py-3 mb-0">
            <span class="text-muted fw-light">Master / Konfigurasi /</span> Reset Database Transaksi
        </h4>
        <a href="{{ route('master.configurations.index') }}" class="btn btn-outline-secondary">
            <i class="bx bx-arrow-back me-2"></i>
            Kembali ke Konfigurasi
        </a>
    </div>

    {{-- Alert Messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible" role="alert">
            <i class="bx bx-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible" role="alert">
            <i class="bx bx-error-circle me-2"></i>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Warning Card --}}
    <div class="card border-danger mb-4">
        <div class="card-header bg-danger text-white">
            <h5 class="card-title mb-0">
                <i class="bx bx-error-circle me-2"></i>
                ⚠️ PERINGATAN PENTING
            </h5>
        </div>
        <div class="card-body">
            <div class="alert alert-warning border-warning">
                <h6 class="alert-heading">
                    <i class="bx bx-shield-x me-2"></i>
                    Tindakan Ini Tidak Dapat Dibatalkan!
                </h6>
                <p class="mb-2">
                    Fitur ini akan <strong>MENGHAPUS SEMUA DATA TRANSAKSI</strong> dari database. 
                    Pastikan Anda benar-benar memahami konsekuensinya sebelum melanjutkan.
                </p>
                <hr>
                <p class="mb-0">
                    <i class="bx bx-info-circle me-1"></i>
                    <small>Hanya admin yang dapat mengakses fitur ini dan diperlukan konfirmasi password.</small>
                </p>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- Data yang Akan Dihapus --}}
        <div class="col-md-6 mb-4">
            <div class="card border-danger">
                <div class="card-header bg-light">
                    <h6 class="card-title mb-0 text-danger">
                        <i class="bx bx-trash me-2"></i>
                        Data yang Akan Dihapus
                    </h6>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span><i class="bx bx-car me-2 text-danger"></i>Peminjaman Kendaraan</span>
                            <span class="badge bg-danger">{{ number_format($statistics['loan_requests']) }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span><i class="bx bx-undo me-2 text-danger"></i>Pengembalian Kendaraan</span>
                            <span class="badge bg-danger">{{ number_format($statistics['loan_returns']) }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span><i class="bx bx-check-circle me-2 text-danger"></i>Data Approval</span>
                            <span class="badge bg-danger">{{ number_format($statistics['approvals']) }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span><i class="bx bx-bell me-2 text-danger"></i>Notifikasi</span>
                            <span class="badge bg-danger">{{ number_format($statistics['notifications']) }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span><i class="bx bx-wrench me-2 text-danger"></i>Maintenance Kendaraan</span>
                            <span class="badge bg-danger">{{ number_format($statistics['vehicle_maintenances']) }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span><i class="bx bx-image me-2 text-danger"></i>Foto Transaksi</span>
                            <span class="badge bg-danger">{{ number_format($statistics['vehicle_photos']) }}</span>
                        </div>
                    </div>
                    
                    <div class="mt-3 p-3 bg-danger bg-opacity-10 rounded">
                        <h6 class="text-danger mb-2">
                            <i class="bx bx-info-circle me-2"></i>
                            Status Kendaraan yang Akan Direset:
                        </h6>
                        <ul class="mb-0 text-danger">
                            <li>{{ $statistics['borrowed_vehicles'] }} kendaraan dipinjam → tersedia</li>
                            <li>{{ $statistics['maintenance_vehicles'] }} kendaraan maintenance → tersedia</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        {{-- Data yang Akan Dipertahankan --}}
        <div class="col-md-6 mb-4">
            <div class="card border-success">
                <div class="card-header bg-light">
                    <h6 class="card-title mb-0 text-success">
                        <i class="bx bx-shield-check me-2"></i>
                        Data yang Akan Dipertahankan
                    </h6>
                </div>
                <div class="card-body">
                    @php
                        $preservedData = [
                            'users' => \DB::table('users')->count(),
                            'branches' => \DB::table('branches')->count(),
                            'vehicles' => \DB::table('vehicles')->count(),
                            'configurations' => \DB::table('configurations')->count(),
                            'vehicle_master_photos' => \DB::table('vehicle_photos')->whereNull('loan_request_id')->count(),
                        ];
                    @endphp
                    
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span><i class="bx bx-user me-2 text-success"></i>Data User & Role</span>
                            <span class="badge bg-success">{{ number_format($preservedData['users']) }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span><i class="bx bx-buildings me-2 text-success"></i>Data Cabang</span>
                            <span class="badge bg-success">{{ number_format($preservedData['branches']) }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span><i class="bx bx-car me-2 text-success"></i>Master Kendaraan</span>
                            <span class="badge bg-success">{{ number_format($preservedData['vehicles']) }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span><i class="bx bx-cog me-2 text-success"></i>Konfigurasi Sistem</span>
                            <span class="badge bg-success">{{ number_format($preservedData['configurations']) }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span><i class="bx bx-image me-2 text-success"></i>Foto Master Kendaraan</span>
                            <span class="badge bg-success">{{ number_format($preservedData['vehicle_master_photos']) }}</span>
                        </div>
                    </div>
                    
                    <div class="mt-3 p-3 bg-success bg-opacity-10 rounded">
                        <h6 class="text-success mb-2">
                            <i class="bx bx-check-circle me-2"></i>
                            Data Aman:
                        </h6>
                        <ul class="mb-0 text-success">
                            <li>Akun pengguna dan password</li>
                            <li>Struktur organisasi</li>
                            <li>Master data kendaraan</li>
                            <li>Pengaturan aplikasi</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Reset Form --}}
    <div class="card border-warning">
        <div class="card-header bg-warning text-dark">
            <h6 class="card-title mb-0">
                <i class="bx bx-reset me-2"></i>
                Konfirmasi Reset Database Transaksi
            </h6>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.database-reset.reset') }}" id="resetForm">
                @csrf
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-danger fw-bold">
                            <i class="bx bx-edit me-1"></i>
                            Konfirmasi Persetujuan <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               name="confirmation" 
                               class="form-control @error('confirmation') is-invalid @enderror" 
                               placeholder="Ketik: Saya Setuju"
                               value="{{ old('confirmation') }}"
                               autocomplete="off">
                        <div class="form-text text-danger">
                            <i class="bx bx-info-circle me-1"></i>
                            Ketik <strong>"Saya Setuju"</strong> (tanpa tanda petik, case sensitive)
                        </div>
                        @error('confirmation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-danger fw-bold">
                            <i class="bx bx-lock me-1"></i>
                            Password Admin <span class="text-danger">*</span>
                        </label>
                        <input type="password" 
                               name="admin_password" 
                               class="form-control @error('admin_password') is-invalid @enderror" 
                               placeholder="Masukkan password Anda"
                               autocomplete="current-password">
                        <div class="form-text text-danger">
                            <i class="bx bx-shield me-1"></i>
                            Konfirmasi dengan password admin untuk keamanan
                        </div>
                        @error('admin_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="confirmRisk" required>
                        <label class="form-check-label text-danger fw-bold" for="confirmRisk">
                            Saya memahami risiko dan konsekuensi dari tindakan ini
                        </label>
                    </div>
                    
                    <button type="submit" class="btn btn-danger" id="resetButton" disabled>
                        <i class="bx bx-trash me-2"></i>
                        Reset Database Transaksi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const confirmRisk = document.getElementById('confirmRisk');
    const resetButton = document.getElementById('resetButton');
    const resetForm = document.getElementById('resetForm');
    const confirmationInput = document.querySelector('input[name="confirmation"]');
    const passwordInput = document.querySelector('input[name="admin_password"]');

    function updateButtonState() {
        const isConfirmed = confirmRisk.checked;
        const hasConfirmation = confirmationInput.value.trim() === 'Saya Setuju';
        const hasPassword = passwordInput.value.trim().length > 0;
        
        resetButton.disabled = !(isConfirmed && hasConfirmation && hasPassword);
    }

    // Update button state on changes
    confirmRisk.addEventListener('change', updateButtonState);
    confirmationInput.addEventListener('input', updateButtonState);
    passwordInput.addEventListener('input', updateButtonState);

    // Form submission confirmation
    resetForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (!confirm('PERINGATAN TERAKHIR!\n\nAnda akan menghapus SEMUA DATA TRANSAKSI dari database.\nTindakan ini TIDAK DAPAT DIBATALKAN!\n\nApakah Anda yakin ingin melanjutkan?')) {
            return false;
        }
        
        if (!confirm('Konfirmasi sekali lagi:\n\nSemua peminjaman, pengembalian, approval, notifikasi, dan maintenance akan DIHAPUS PERMANEN.\n\nLanjutkan?')) {
            return false;
        }
        
        // Show loading state
        resetButton.disabled = true;
        resetButton.innerHTML = '<i class="bx bx-loader-alt bx-spin me-2"></i>Memproses Reset...';
        
        // Submit form
        this.submit();
    });
});
</script>
@endpush

@endsection
