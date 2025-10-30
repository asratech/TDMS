<?php

namespace Database\Seeders;

use App\Models\Configuration;
use Illuminate\Database\Seeder;

class SystemConfigurationSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        $configurations = [
            // Company Settings
            [
                'key' => 'company_name',
                'value' => 'PT. Peminjaman Test Drive',
                'description' => 'Nama perusahaan yang akan ditampilkan di aplikasi',
                'type' => 'text',
                'category' => 'company'
            ],
            [
                'key' => 'company_logo',
                'value' => '',
                'description' => 'Logo perusahaan (upload file)',
                'type' => 'file',
                'category' => 'company'
            ],
            [
                'key' => 'company_address',
                'value' => 'Jl. Contoh No. 123, Jakarta',
                'description' => 'Alamat perusahaan',
                'type' => 'textarea',
                'category' => 'company'
            ],
            [
                'key' => 'company_phone',
                'value' => '+62 21 1234 5678',
                'description' => 'Nomor telepon perusahaan',
                'type' => 'text',
                'category' => 'company'
            ],
            [
                'key' => 'company_email',
                'value' => 'info@company.com',
                'description' => 'Email perusahaan',
                'type' => 'email',
                'category' => 'company'
            ],

            // 2FA Settings
            [
                'key' => 'two_factor_enabled',
                'value' => 'false',
                'description' => 'Aktifkan autentikasi dua faktor (2FA)',
                'type' => 'boolean',
                'category' => '2fa'
            ],
            [
                'key' => 'two_factor_required_roles',
                'value' => '["admin","holding"]',
                'description' => 'Role yang wajib menggunakan 2FA',
                'type' => 'json',
                'category' => '2fa'
            ],
            [
                'key' => 'two_factor_code_length',
                'value' => '6',
                'description' => 'Panjang kode 2FA (4-8 digit)',
                'type' => 'number',
                'category' => '2fa'
            ],
            [
                'key' => 'two_factor_expiry_minutes',
                'value' => '5',
                'description' => 'Waktu kadaluarsa kode 2FA (menit)',
                'type' => 'number',
                'category' => '2fa'
            ],

            // WAHA API Settings
            [
                'key' => 'waha_api_enabled',
                'value' => 'false',
                'description' => 'Aktifkan integrasi WhatsApp melalui WAHA API',
                'type' => 'boolean',
                'category' => 'waha'
            ],
            [
                'key' => 'waha_api_url',
                'value' => 'http://localhost:3000',
                'description' => 'URL WAHA API server',
                'type' => 'url',
                'category' => 'waha'
            ],
            [
                'key' => 'waha_session_name',
                'value' => 'default',
                'description' => 'Nama session WAHA',
                'type' => 'text',
                'category' => 'waha'
            ],
            [
                'key' => 'waha_api_key',
                'value' => '',
                'description' => 'API Key WAHA (opsional)',
                'type' => 'password',
                'category' => 'waha'
            ],
            [
                'key' => 'waha_webhook_url',
                'value' => '',
                'description' => 'URL webhook untuk menerima pesan masuk',
                'type' => 'url',
                'category' => 'waha'
            ],

            // Onesender Settings
            [
                'key' => 'onesender_enabled',
                'value' => 'false',
                'description' => 'Aktifkan layanan Onesender',
                'type' => 'boolean',
                'category' => 'onesender'
            ],
            [
                'key' => 'onesender_api_url',
                'value' => 'https://api.onesender.id',
                'description' => 'URL API Onesender',
                'type' => 'url',
                'category' => 'onesender'
            ],
            [
                'key' => 'onesender_api_key',
                'value' => '',
                'description' => 'API Key Onesender',
                'type' => 'password',
                'category' => 'onesender'
            ],
            [
                'key' => 'onesender_device_id',
                'value' => '',
                'description' => 'Device ID Onesender',
                'type' => 'text',
                'category' => 'onesender'
            ],

            // Onesender Templates
            [
                'key' => 'onesender_2fa_template',
                'value' => "🔐 *Kode Verifikasi*\n\nKode 2FA Anda: *{{code}}*\n\nKode ini berlaku selama 5 menit.\nJangan bagikan kode ini kepada siapapun.\n\n_Sistem Peminjaman Test Drive_",
                'description' => 'Template pesan 2FA Onesender',
                'type' => 'textarea',
                'category' => 'onesender'
            ],
            [
                'key' => 'onesender_loan_request_template',
                'value' => "📋 *Permintaan Peminjaman Baru*\n\nNo. Transaksi: {{transaction_number}}\nPeminjam: {{borrower_name}}\nKendaraan: {{vehicle_type}} ({{license_plate}})\nTanggal: {{loan_date}} - {{return_date}}\nTujuan: {{purpose}}\n\nSilakan login ke sistem untuk memproses approval.\n\n_Sistem Peminjaman Test Drive_",
                'description' => 'Template permintaan peminjaman Onesender',
                'type' => 'textarea',
                'category' => 'onesender'
            ],
            [
                'key' => 'onesender_approval_approved_template',
                'value' => "✅ *Peminjaman Disetujui*\n\nNo. Transaksi: {{transaction_number}}\nKendaraan: {{vehicle_type}} ({{license_plate}})\nTanggal: {{loan_date}} - {{return_date}}\n\nPeminjaman Anda telah disetujui. Kendaraan siap digunakan sesuai jadwal.\n\n_Sistem Peminjaman Test Drive_",
                'description' => 'Template approval disetujui Onesender',
                'type' => 'textarea',
                'category' => 'onesender'
            ],
            [
                'key' => 'onesender_approval_rejected_template',
                'value' => "❌ *Peminjaman Ditolak*\n\nNo. Transaksi: {{transaction_number}}\nKendaraan: {{vehicle_type}} ({{license_plate}})\n\nMaaf, peminjaman Anda ditolak.\nAlasan: {{reason}}\n\nSilakan hubungi admin untuk informasi lebih lanjut.\n\n_Sistem Peminjaman Test Drive_",
                'description' => 'Template approval ditolak Onesender',
                'type' => 'textarea',
                'category' => 'onesender'
            ],
            [
                'key' => 'onesender_return_reminder_template',
                'value' => "⏰ *Pengingat Pengembalian*\n\nNo. Transaksi: {{transaction_number}}\nKendaraan: {{vehicle_type}} ({{license_plate}})\nTanggal Kembali: {{return_date}}\n\nJangan lupa mengembalikan kendaraan sesuai jadwal.\n\n_Sistem Peminjaman Test Drive_",
                'description' => 'Template pengingat pengembalian Onesender',
                'type' => 'textarea',
                'category' => 'onesender'
            ],

            // WhatsApp Provider Selection
            [
                'key' => 'whatsapp_provider',
                'value' => 'onesender',
                'description' => 'Provider WhatsApp yang aktif',
                'type' => 'select',
                'category' => 'notification'
            ],

            // Email/SMTP Settings
            [
                'key' => 'mail_mailer',
                'value' => 'smtp',
                'description' => 'Mail Driver (smtp, sendmail, mailgun, etc)',
                'type' => 'select',
                'category' => 'email'
            ],
            [
                'key' => 'mail_host',
                'value' => 'smtp.gmail.com',
                'description' => 'SMTP Host Server',
                'type' => 'text',
                'category' => 'email'
            ],
            [
                'key' => 'mail_port',
                'value' => '587',
                'description' => 'SMTP Port (587 untuk TLS, 465 untuk SSL)',
                'type' => 'number',
                'category' => 'email'
            ],
            [
                'key' => 'mail_username',
                'value' => '',
                'description' => 'SMTP Username/Email',
                'type' => 'email',
                'category' => 'email'
            ],
            [
                'key' => 'mail_password',
                'value' => '',
                'description' => 'SMTP Password/App Password',
                'type' => 'password',
                'category' => 'email'
            ],
            [
                'key' => 'mail_encryption',
                'value' => 'tls',
                'description' => 'Enkripsi Email (tls, ssl, atau kosong)',
                'type' => 'select',
                'category' => 'email'
            ],
            [
                'key' => 'mail_from_address',
                'value' => 'noreply@testdrive.com',
                'description' => 'Email pengirim default',
                'type' => 'email',
                'category' => 'email'
            ],
            [
                'key' => 'mail_from_name',
                'value' => 'Sistem Peminjaman Test Drive',
                'description' => 'Nama pengirim email',
                'type' => 'text',
                'category' => 'email'
            ],

            // Notification Settings
            [
                'key' => 'notification_enabled',
                'value' => 'true',
                'description' => 'Aktifkan sistem notifikasi',
                'type' => 'boolean',
                'category' => 'notification'
            ],
            [
                'key' => 'notification_channels',
                'value' => '["whatsapp","email"]',
                'description' => 'Channel notifikasi yang tersedia',
                'type' => 'json',
                'category' => 'notification'
            ],
            [
                'key' => 'notification_default_channel',
                'value' => 'whatsapp',
                'description' => 'Channel notifikasi default',
                'type' => 'select',
                'category' => 'notification'
            ],

            // System Settings
            [
                'key' => 'system_timezone',
                'value' => 'Asia/Jakarta',
                'description' => 'Timezone sistem',
                'type' => 'select',
                'category' => 'system'
            ],
            [
                'key' => 'system_date_format',
                'value' => 'd/m/Y',
                'description' => 'Format tanggal sistem',
                'type' => 'select',
                'category' => 'system'
            ],
            [
                'key' => 'system_currency',
                'value' => 'IDR',
                'description' => 'Mata uang sistem',
                'type' => 'select',
                'category' => 'system'
            ],
            [
                'key' => 'system_language',
                'value' => 'id',
                'description' => 'Bahasa sistem',
                'type' => 'select',
                'category' => 'system'
            ],

            // Loan Settings
            [
                'key' => 'loan_max_duration_days',
                'value' => '7',
                'description' => 'Maksimal durasi peminjaman (hari)',
                'type' => 'number',
                'category' => 'loan'
            ],
            [
                'key' => 'loan_advance_booking_days',
                'value' => '30',
                'description' => 'Maksimal booking di muka (hari)',
                'type' => 'number',
                'category' => 'loan'
            ],

            // Backup Settings
            [
                'key' => 'auto_backup_enabled',
                'value' => 'false',
                'description' => 'Aktifkan backup otomatis database',
                'type' => 'boolean',
                'category' => 'backup'
            ],
            [
                'key' => 'auto_backup_frequency',
                'value' => 'daily',
                'description' => 'Frekuensi backup otomatis',
                'type' => 'select',
                'category' => 'backup'
            ],
            [
                'key' => 'backup_retention_days',
                'value' => '30',
                'description' => 'Berapa hari backup disimpan (0 = unlimited)',
                'type' => 'number',
                'category' => 'backup'
            ],
            [
                'key' => 'max_backup_files',
                'value' => '10',
                'description' => 'Maksimal jumlah file backup yang disimpan',
                'type' => 'number',
                'category' => 'backup'
            ],
            [
                'key' => 'loan_reminder_hours',
                'value' => '24',
                'description' => 'Reminder pengembalian (jam sebelum)',
                'type' => 'number',
                'category' => 'loan'
            ],
            [
                'key' => 'loan_auto_approve',
                'value' => 'false',
                'description' => 'Auto approve untuk role tertentu',
                'type' => 'boolean',
                'category' => 'loan'
            ],

            // Security Settings
            [
                'key' => 'security_session_timeout',
                'value' => '120',
                'description' => 'Timeout session (menit)',
                'type' => 'number',
                'category' => 'security'
            ],
            [
                'key' => 'security_max_login_attempts',
                'value' => '5',
                'description' => 'Maksimal percobaan login',
                'type' => 'number',
                'category' => 'security'
            ],
            [
                'key' => 'security_password_min_length',
                'value' => '8',
                'description' => 'Panjang minimal password',
                'type' => 'number',
                'category' => 'security'
            ],
            [
                'key' => 'security_require_password_change',
                'value' => 'false',
                'description' => 'Wajib ganti password berkala',
                'type' => 'boolean',
                'category' => 'security'
            ]
        ];

        foreach ($configurations as $config) {
            Configuration::updateOrCreate(
                ['key' => $config['key']],
                $config
            );
        }
    }
}
