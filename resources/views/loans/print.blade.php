<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Peminjaman Kendaraan - {{ $loan->transaction_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            line-height: 1.2;
            margin: 0;
            padding: 15px;
            color: #333;
        }
        
        .header {
            text-align: center;
            margin-bottom: 15px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }

        .company-name {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 3px;
        }

        .branch-name {
            font-size: 11px;
            margin-bottom: 5px;
        }

        .document-title {
            font-size: 12px;
            font-weight: bold;
            text-decoration: underline;
            margin-top: 8px;
        }
        
        .document-info {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
            font-size: 9px;
        }

        .doc-number {
            font-weight: bold;
        }

        .section {
            margin-bottom: 12px;
        }

        .section-title {
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 6px;
            background-color: #f5f5f5;
            padding: 3px 8px;
            border-left: 3px solid #333;
        }
        
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }

        .info-table td {
            padding: 3px 6px;
            border: 1px solid #ddd;
            vertical-align: top;
            font-size: 9px;
        }

        .info-table .label {
            font-weight: bold;
            background-color: #f9f9f9;
            width: 25%;
        }
        
        .vehicle-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        .vehicle-table th,
        .vehicle-table td {
            padding: 8px;
            border: 1px solid #333;
            text-align: left;
        }
        
        .vehicle-table th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        
        .signature-section {
            margin-top: 15px;
            page-break-inside: avoid;
        }

        .signature-table {
            width: 100%;
            border-collapse: collapse;
        }

        .signature-table td {
            padding: 8px;
            border: 1px solid #333;
            text-align: center;
            vertical-align: top;
            width: 33.33%;
            font-size: 9px;
        }

        .signature-title {
            font-weight: bold;
            margin-bottom: 25px;
        }

        .signature-line {
            border-top: 1px solid #333;
            margin-top: 25px;
            padding-top: 3px;
        }
        
        .date-section {
            text-align: right;
            margin-bottom: 20px;
            font-weight: bold;
        }
        
        @media print {
            body {
                margin: 0;
                padding: 15px;
            }
            
            .page-break {
                page-break-before: always;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="company-name">
            @php
                $companyName = \App\Models\Configuration::getValue('company_name', 'PT. Peminjaman Test Drive');
            @endphp
            {{ $companyName }}
        </div>
        <div class="branch-name">{{ $loan->branch->name ?? 'Cabang Tidak Diset' }}</div>
        <div class="branch-address">{{ $loan->branch->address ?? '' }}</div>
        @if($loan->branch->phone)
            <div>Telp: {{ $loan->branch->phone }}</div>
        @endif
        @if($loan->branch->email)
            <div>Email: {{ $loan->branch->email }}</div>
        @endif
        <div class="document-title">FORMULIR PERSETUJUAN PEMINJAMAN KENDARAAN OPERASIONAL/TEST DRIVE</div>
    </div>
    
    <!-- Document Info -->
    <div class="document-info">
        <div class="doc-number">No. Dokumen: {{ $loan->transaction_number }}</div>
        <div class="date-section">
            Tanggal: {{ now()->format('d F Y') }}
        </div>
    </div>
    
    <!-- Borrower Information -->
    <div class="section">
        <div class="section-title">INFORMASI PEMINJAM</div>
        <table class="info-table">
            <tr>
                <td class="label">Nama Lengkap</td>
                <td>{{ $loan->borrower_name }}</td>
                <td class="label">NIK Karyawan</td>
                <td>{{ $loan->employee_id }}</td>
            </tr>
            <tr>
                <td class="label">Nomor HP</td>
                <td>{{ $loan->phone }}</td>
                <td class="label">Cabang</td>
                <td>{{ $loan->branch->name }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Peminjaman</td>
                <td>{{ $loan->loan_date->format('d F Y') }}</td>
                <td class="label">Tanggal Pengembalian</td>
                <td>{{ $loan->return_date->format('d F Y') }}</td>
            </tr>
        </table>
        
        <table class="info-table">
            <tr>
                <td class="label">Tujuan Peminjaman</td>
                <td colspan="3">{{ $loan->purpose }}</td>
            </tr>
        </table>
    </div>
    
    <!-- Vehicle Information -->
    <div class="section">
        <div class="section-title">DETAIL KENDARAAN</div>
        <table class="info-table">
            <tr>
                <td class="label">Jenis Kendaraan</td>
                <td>{{ $loan->vehicle->vehicle_type ?? '-' }}</td>
                <td class="label">Tipe/Model</td>
                <td>{{ $loan->vehicle->brand ?? '-' }} {{ $loan->vehicle->model ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Nomor Polisi</td>
                <td><strong>{{ $loan->vehicle->license_plate ?? '-' }}</strong></td>
                <td class="label">Tahun</td>
                <td>{{ $loan->vehicle->year ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Nomor Rangka</td>
                <td>{{ $loan->vehicle->chassis_number ?? '-' }}</td>
                <td class="label">Nomor Mesin</td>
                <td>{{ $loan->vehicle->engine_number ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Warna</td>
                <td>{{ $loan->vehicle->color ?? '-' }}</td>
                <td class="label">KM Awal</td>
                <td>{{ number_format($loan->initial_km ?? 0) }} km</td>
            </tr>
        </table>
    </div>
    
    <!-- Terms and Conditions -->
    <div class="section">
        <div class="section-title">SYARAT DAN KETENTUAN</div>
        <ol style="margin: 0; padding-left: 15px; font-size: 9px; line-height: 1.3;">
            <li>Wajib mengembalikan sesuai tanggal yang ditentukan.</li>
            <li>Bertanggung jawab penuh atas kerusakan selama peminjaman.</li>
            <li>Dikembalikan dalam kondisi bersih dan BBM penuh.</li>
            <li>Wajib melaporkan segera jika terjadi kecelakaan/kerusakan.</li>
            <li>Hanya untuk keperluan yang berhubungan dengan pekerjaan, tidak boleh dipindahtangankan atau digunakan untuk keperluan pribadi dengan alasan apapun.</li>
            <li>Wajib mematuhi peraturan lalu lintas yang berlaku.</li>
        </ol>
    </div>
    
    <!-- Signature Section -->
    <div class="signature-section">
        <div class="section-title">DISETUJUI & DIBUAT OLEH</div>
        <table class="signature-table">
            <tr>
                <td style="text-align: center; width: 33.33%;">
                    <div class="signature-title">Kepala Cabang</div>
                    <div class="signature-line">
                        <br><br><br><br><br><br><br><br>
                        (___________________)
                    </div>
                    <div style="margin-top: 3px; font-size: 8px;">
                        Tanggal: ___________
                    </div>
                </td>
                <td style="text-align: center; width: 33.33%;">
                    <div class="signature-title">HRD/GA</div>
                    <div class="signature-line">
                        <br><br><br><br><br><br><br><br>
                        (___________________)
                    </div>
                    <div style="margin-top: 3px; font-size: 8px;">
                        Tanggal: ___________
                    </div>
                </td>
                <td style="text-align: center; width: 33.33%;">
                    <div class="signature-title">Pemohon</div>
                    <div class="signature-line">
                        <br><br><br><br><br><br><br><br>
                        {{ $loan->borrower_name }}
                    </div>
                    <div style="margin-top: 3px; font-size: 8px;">
                        Tanggal: {{ $loan->created_at->format('d/m/Y') }}
                    </div>
                </td>
            </tr>
        </table>

        <div style="margin-top: 10px; font-size: 9px; text-align: justify;">
            <strong>Pernyataan Peminjam:</strong> Dengan ini saya menyatakan telah membaca, memahami, dan menyetujui semua syarat dan ketentuan peminjaman kendaraan di atas. Saya bertanggung jawab penuh atas penggunaan kendaraan dan akan mengembalikannya sesuai dengan kondisi dan waktu yang telah ditentukan.
        </div>
    </div>
    
    <!-- Footer -->
    <div style="margin-top: 15px; text-align: center; font-size: 8px; color: #666;">
        Form ini dicetak pada {{ now()->format('d F Y, H:i') }} WIB - Test Drive Management System - {{ $companyName }}
    </div>
</body>
</html>
