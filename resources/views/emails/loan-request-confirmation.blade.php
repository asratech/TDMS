@extends('emails.layout')

@section('title', 'Konfirmasi Permintaan Peminjaman')

@section('header-title', 'Permintaan Diterima')
@section('header-subtitle', 'Konfirmasi Pengajuan Peminjaman')

@section('content')
    <h2>Halo {{ $user->name }},</h2>
    
    <p>Terima kasih! Permintaan peminjaman kendaraan Anda telah berhasil diterima dan sedang dalam proses persetujuan.</p>
    
    <div class="info-box">
        <h3>Detail Permintaan Anda</h3>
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
            <span class="info-label">Tujuan:</span>
            <span class="info-value">{{ $loan->purpose }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Status:</span>
            <span class="info-value"><strong>Menunggu Persetujuan</strong></span>
        </div>
    </div>
    
    <div class="alert alert-success">
        <strong>Proses Selanjutnya:</strong>
        <br>1. Permintaan akan direview oleh Branch Manager
        <br>2. Jika disetujui, akan diteruskan ke GA/Holding untuk approval final
        <br>3. Anda akan mendapat notifikasi hasil persetujuan via email
    </div>
    
    <div class="text-center">
        <a href="{{ route('loans.show', $loan) }}" class="btn">
            Lihat Detail Permintaan
        </a>
    </div>
    
    <p class="text-muted">
        Anda dapat memantau status permintaan melalui sistem. Jika ada pertanyaan, silakan hubungi Branch Manager atau administrator.
    </p>
@endsection
