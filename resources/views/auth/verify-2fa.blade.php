@extends('layouts.app')

@section('title', 'Verifikasi 2FA - Peminjaman Test Drive')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-lg">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <i class="fas fa-shield-alt fa-3x text-success mb-3"></i>
                            <h3 class="fw-bold">Verifikasi 2FA</h3>
                            <p class="text-muted">Masukkan kode verifikasi yang dikirim ke WhatsApp Anda</p>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('auth.verify-2fa') }}">
                            @csrf
                            
                            <div class="mb-4">
                                <label for="code" class="form-label">Kode Verifikasi</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-key"></i>
                                    </span>
                                    <input type="text" 
                                           class="form-control text-center @error('code') is-invalid @enderror" 
                                           id="code" 
                                           name="code" 
                                           maxlength="6"
                                           pattern="[0-9]{6}"
                                           required 
                                           autofocus
                                           placeholder="000000"
                                           style="font-size: 1.5rem; letter-spacing: 0.5rem;">
                                </div>
                                @error('code')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                @enderror
                                <small class="text-muted">Kode terdiri dari 6 digit angka</small>
                            </div>

                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="fas fa-check me-2"></i>
                                    Verifikasi
                                </button>
                            </div>
                        </form>

                        <div class="text-center">
                            <p class="text-muted mb-2">Tidak menerima kode?</p>
                            <form method="POST" action="{{ route('auth.resend-2fa') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-link p-0" id="resendBtn">
                                    Kirim Ulang Kode
                                </button>
                            </form>
                        </div>

                        <div class="text-center mt-4">
                            <a href="{{ route('login') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>
                                Kembali ke Login
                            </a>
                        </div>

                        <div class="text-center mt-3">
                            <small class="text-muted">
                                Kode verifikasi berlaku selama 5 menit.
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Auto format input to numbers only
document.getElementById('code').addEventListener('input', function(e) {
    this.value = this.value.replace(/[^0-9]/g, '');
});

// Countdown timer for resend button
let countdown = 60;
const resendBtn = document.getElementById('resendBtn');

function updateResendButton() {
    if (countdown > 0) {
        resendBtn.disabled = true;
        resendBtn.textContent = `Kirim Ulang (${countdown}s)`;
        countdown--;
        setTimeout(updateResendButton, 1000);
    } else {
        resendBtn.disabled = false;
        resendBtn.textContent = 'Kirim Ulang Kode';
    }
}

// Start countdown on page load
updateResendButton();

// Reset countdown when resend is clicked
resendBtn.addEventListener('click', function() {
    countdown = 60;
    updateResendButton();
});
</script>
@endpush
@endsection
