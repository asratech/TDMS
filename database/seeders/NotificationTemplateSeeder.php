<?php

namespace Database\Seeders;

use App\Models\NotificationTemplate;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NotificationTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $templates = [
            [
                'name' => 'Kode Verifikasi 2FA',
                'type' => '2fa',
                'title' => 'Kode Verifikasi 2FA',
                'template' => "Kode verifikasi 2FA Anda: *{{code}}*\n\nKode ini berlaku selama 5 menit.\nJangan bagikan kode ini kepada siapapun.\n\nSistem Peminjaman Test Drive",
                'variables' => ['code'],
            ],
            [
                'name' => 'Permohonan Peminjaman Baru',
                'type' => 'loan_request',
                'title' => 'Permohonan Peminjaman Kendaraan',
                'template' => "*PERMOHONAN PEMINJAMAN KENDARAAN*\n\nNo. Transaksi: *{{transaction_number}}*\nPeminjam: {{borrower_name}}\nNIK: {{employee_id}}\nCabang: {{branch_name}}\nKendaraan: {{vehicle_type}} ({{license_plate}})\nTanggal Pinjam: {{loan_date}}\nTanggal Kembali: {{return_date}}\nTujuan: {{purpose}}\n\nStatus: *MENUNGGU PERSETUJUAN*\n\nSistem Peminjaman Test Drive",
                'variables' => ['transaction_number', 'borrower_name', 'employee_id', 'branch_name', 'vehicle_type', 'license_plate', 'loan_date', 'return_date', 'purpose'],
            ],
            [
                'name' => 'Notifikasi Approval',
                'type' => 'approval_notification',
                'title' => 'Notifikasi Persetujuan',
                'template' => "*NOTIFIKASI PERSETUJUAN*\n\nNo. Transaksi: *{{transaction_number}}*\nStatus: *{{status}}*\nOleh: {{approver_name}} ({{approval_level}})\n\n{{notes}}\n\nSistem Peminjaman Test Drive",
                'variables' => ['transaction_number', 'status', 'approver_name', 'approval_level', 'notes'],
            ],
            [
                'name' => 'Pengingat Pengembalian',
                'type' => 'return_reminder',
                'title' => 'Pengingat Pengembalian Kendaraan',
                'template' => "*PENGINGAT PENGEMBALIAN KENDARAAN*\n\nNo. Transaksi: *{{transaction_number}}*\nKendaraan: {{vehicle_type}} ({{license_plate}})\nTanggal Kembali: *{{return_date}}*\n\nHarap segera mengembalikan kendaraan sesuai jadwal.\n\nSistem Peminjaman Test Drive",
                'variables' => ['transaction_number', 'vehicle_type', 'license_plate', 'return_date'],
            ],
            [
                'name' => 'Permohonan Approval Baru',
                'type' => 'new_approval_request',
                'title' => 'Permohonan Approval Baru',
                'template' => "*PERMOHONAN APPROVAL BARU*\n\nAnda memiliki permohonan approval baru:\n\nNo. Transaksi: *{{transaction_number}}*\nPeminjam: {{borrower_name}}\nKendaraan: {{vehicle_type}} ({{license_plate}})\nTanggal: {{loan_date}} - {{return_date}}\n\nSilakan login ke sistem untuk memproses approval.\n\nSistem Peminjaman Test Drive",
                'variables' => ['transaction_number', 'borrower_name', 'vehicle_type', 'license_plate', 'loan_date', 'return_date'],
            ],
        ];

        foreach ($templates as $template) {
            NotificationTemplate::updateOrCreate(
                ['type' => $template['type']],
                $template
            );
        }
    }
}
