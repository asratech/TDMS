@extends('emails.layout')

@section('title', 'Permintaan Peminjaman Kendaraan Baru')

@section('header-title', 'Permintaan Peminjaman Baru')
@section('header-subtitle', 'Memerlukan Persetujuan Anda')

@section('content')
    <h2>Halo {{ $user->name }},</h2>
    
    <p>Ada permintaan peminjaman kendaraan baru yang memerlukan persetujuan Anda sebagai Branch Manager.</p>
    
    <div class="info-box">
        <h3>Detail Peminjaman</h3>
        <div class="info-row">
            <span class="info-label">Nomor Transaksi:</span>
            <span class="info-value"><strong>{{ $loan->transaction_number }}</strong></span>
        </div>
        <div class="info-row">
            <span class="info-label">Peminjam:</span>
            <span class="info-value">{{ $loan->borrower_name }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">ID Karyawan:</span>
            <span class="info-value">{{ $loan->employee_id }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Cabang:</span>
            <span class="info-value">{{ $loan->branch?->name ?? 'N/A' }}</span>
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
            <span class="info-label">Tanggal Pengajuan:</span>
            <span class="info-value">{{ $loan->created_at->format('d F Y, H:i') }}</span>
        </div>
    </div>
    
    <div class="alert alert-warning">
        <strong>Perhatian:</strong> Permintaan ini memerlukan persetujuan Anda sebagai Branch Manager sebelum dapat diproses lebih lanjut.
    </div>
    
    <div class="text-center">
        <a href="{{ route('approvals.index') }}" class="btn">
            Lihat & Proses Approval
        </a>
    </div>
    
    <p class="text-muted">
        Silakan login ke sistem untuk melihat detail lengkap dan memberikan persetujuan atau penolakan terhadap permintaan ini.
    </p>
@endsection
