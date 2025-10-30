@extends('emails.layout')

@section('title', $action === 'approve' ? 'Peminjaman Disetujui' : 'Peminjaman Ditolak')

@section('header-title', $action === 'approve' ? 'Peminjaman Disetujui' : 'Peminjaman Ditolak')
@section('header-subtitle', 'Update Status Permintaan Anda')

@section('content')
    <h2>Halo {{ $user->name }},</h2>
    
    @if($action === 'approve')
        <p>Kabar baik! Permintaan peminjaman kendaraan Anda telah <strong>disetujui</strong> oleh {{ $approver->name }} ({{ ucfirst($approver->role) }}).</p>
    @else
        <p>Mohon maaf, permintaan peminjaman kendaraan Anda telah <strong>ditolak</strong> oleh {{ $approver->name }} ({{ ucfirst($approver->role) }}).</p>
    @endif
    
    <div class="info-box">
        <h3>Detail Permintaan</h3>
        <div class="info-row">
            <span class="info-label">Nomor Transaksi:</span>
            <span class="info-value"><strong>{{ $loan->transaction_number }}</strong></span>
        </div>
        <div class="info-row">
            <span class="info-label">Kendaraan:</span>
            <span class="info-value">{{ $loan->vehicle?->vehicle_type ?? 'N/A' }} ({{ $loan->vehicle?->license_plate ?? 'N/A' }})</span>
        </div>
        <div class="info-row">
            <span class="info-label">Tanggal Pinjam:</span>
            <span class="info-value">{{ $loan->loan_date->format('d F Y') }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Tanggal Kembali:</span>
            <span class="info-value">{{ $loan->return_date->format('d F Y') }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Diproses oleh:</span>
            <span class="info-value">{{ $approver->name }} ({{ ucfirst($approver->role) }})</span>
        </div>
        <div class="info-row">
            <span class="info-label">Waktu Proses:</span>
            <span class="info-value">{{ now()->format('d F Y, H:i') }}</span>
        </div>
    </div>
    
    @if($notes)
        <div class="info-box">
            <h3>Catatan dari {{ ucfirst($approver->role) }}</h3>
            <p>{{ $notes }}</p>
        </div>
    @endif
    
    @if($action === 'approve')
        @if($approver->role === 'branch_manager')
            <div class="alert alert-warning">
                <strong>Proses Selanjutnya:</strong> Permintaan Anda akan diteruskan ke GA/Holding untuk approval final. Anda akan mendapat notifikasi setelah proses selesai.
            </div>
        @else
            <div class="alert alert-success">
                <strong>Selamat!</strong> Permintaan Anda telah mendapat approval final. Kendaraan siap untuk digunakan sesuai jadwal yang telah ditentukan.
            </div>
        @endif
    @else
        <div class="alert alert-danger">
            <strong>Permintaan Ditolak:</strong> Jika Anda merasa ada kesalahan atau ingin mengajukan ulang, silakan hubungi {{ ucfirst($approver->role) }} atau buat permintaan baru.
        </div>
    @endif
    
    <div class="text-center">
        <a href="{{ route('loans.show', $loan) }}" class="btn {{ $action === 'approve' ? 'btn-success' : 'btn-danger' }}">
            Lihat Detail Permintaan
        </a>
    </div>
    
    <p class="text-muted">
        Untuk informasi lebih lanjut, silakan login ke sistem atau hubungi administrator.
    </p>
@endsection
