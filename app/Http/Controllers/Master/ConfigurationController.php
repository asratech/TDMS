<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Configuration;
use App\Services\EmailNotificationService;
use App\Services\WhatsAppNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ConfigurationController extends Controller
{
    public function index()
    {
        $categories = Configuration::getCategories();
        $configurations = Configuration::all()->groupBy('category');

        return view('master.configurations.index', compact('configurations', 'categories'));
    }

    public function create()
    {
        return view('master.configurations.create');
    }

    public function store(Request $request)
    {
        // Basic implementation - will be expanded later
        return redirect()->route('master.configurations.index')->with('success', 'Konfigurasi berhasil ditambahkan.');
    }

    public function show(Configuration $configuration)
    {
        return view('master.configurations.show', compact('configuration'));
    }

    public function edit(Configuration $configuration)
    {
        return view('master.configurations.edit', compact('configuration'));
    }

    public function update(Request $request, Configuration $configuration)
    {
        $request->validate([
            'value' => 'required'
        ]);

        $configuration->update([
            'value' => $request->value
        ]);

        return redirect()->route('master.configurations.index')
            ->with('success', 'Konfigurasi berhasil diupdate.');
    }

    public function updateBulk(Request $request)
    {
        try {
            $configurations = $request->input('configurations', []);

            foreach ($configurations as $key => $value) {
                // Handle null values - convert to empty string
                $value = $value ?? '';

                // Use updateOrCreate to handle missing configurations
                Configuration::updateOrCreate(
                    ['key' => $key],
                    [
                        'value' => $value,
                        'description' => $this->getDefaultDescription($key),
                        'type' => $this->getDefaultType($key),
                        'category' => $this->getDefaultCategory($key)
                    ]
                );
            }

            // Handle file uploads (logo)
            if ($request->hasFile('company_logo')) {
                $file = $request->file('company_logo');
                if ($file->isValid()) {
                    $filename = 'company_logo.' . $file->getClientOriginalExtension();
                    $path = $file->storeAs('company', $filename, 'public');
                    Configuration::setValue('company_logo', $path);
                }
            }

            // Return JSON response for AJAX requests
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Konfigurasi sistem berhasil diupdate.'
                ]);
            }

            return redirect()->route('master.configurations.index')
                ->with('success', 'Konfigurasi sistem berhasil diupdate.');

        } catch (\Exception $e) {
            \Log::error('Failed to update configurations: ' . $e->getMessage());

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memperbarui konfigurasi: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->route('master.configurations.index')
                ->with('error', 'Gagal memperbarui konfigurasi: ' . $e->getMessage());
        }
    }

    /**
     * Get default description for configuration key
     */
    private function getDefaultDescription($key)
    {
        $descriptions = [
            // Company Settings
            'company_name' => 'Nama Perusahaan',
            'company_address' => 'Alamat Perusahaan',
            'company_phone' => 'Nomor Telepon Perusahaan',
            'company_email' => 'Email Perusahaan',
            'company_logo' => 'Logo Perusahaan',

            // WhatsApp OneSender Settings
            'onesender_enabled' => 'Aktifkan/Nonaktifkan Layanan WhatsApp OneSender',
            'onesender_api_url' => 'URL API OneSender',
            'onesender_api_key' => 'API Key OneSender untuk Autentikasi',
            'onesender_device_id' => 'Device ID OneSender',
            'onesender_2fa_template' => 'Template Pesan 2FA OneSender',
            'onesender_loan_request_template' => 'Template Pesan Permintaan Peminjaman',
            'onesender_approval_approved_template' => 'Template Pesan Persetujuan Disetujui',
            'onesender_approval_rejected_template' => 'Template Pesan Persetujuan Ditolak',
            'onesender_return_reminder_template' => 'Template Pesan Pengingat Pengembalian',

            // WAHA WhatsApp Settings
            'waha_enabled' => 'Aktifkan/Nonaktifkan Layanan WAHA WhatsApp',
            'waha_api_url' => 'URL API WAHA',
            'waha_session' => 'Nama Sesi WAHA',
            'waha_api_key' => 'API Key WAHA untuk Autentikasi',

            // Email & SMTP Settings
            'smtp_host' => 'Host Server SMTP',
            'smtp_port' => 'Port Server SMTP',
            'smtp_username' => 'Username SMTP',
            'smtp_password' => 'Password SMTP',
            'smtp_encryption' => 'Enkripsi SMTP (TLS/SSL)',
            'mail_from_address' => 'Email Pengirim',
            'mail_from_name' => 'Nama Pengirim Email',

            // Security & 2FA Settings
            'two_factor_enabled' => 'Aktifkan/Nonaktifkan Autentikasi Dua Faktor',
            'whatsapp_2fa_enabled' => 'Aktifkan 2FA via WhatsApp',
            'login_requires_2fa' => 'Wajibkan 2FA untuk Login',
            'session_timeout' => 'Timeout Sesi (menit)',
            'max_login_attempts' => 'Maksimal Percobaan Login',

            // Notification Settings
            'notification_email_enabled' => 'Aktifkan Notifikasi Email',
            'notification_whatsapp_enabled' => 'Aktifkan Notifikasi WhatsApp',
            'notification_loan_request' => 'Notifikasi Permintaan Peminjaman',
            'notification_approval' => 'Notifikasi Persetujuan',
            'notification_return_reminder' => 'Notifikasi Pengingat Pengembalian',

            // System Settings
            'app_timezone' => 'Zona Waktu Aplikasi',
            'app_locale' => 'Bahasa Aplikasi',
            'pagination_per_page' => 'Jumlah Data per Halaman',
            'file_upload_max_size' => 'Ukuran Maksimal Upload File (MB)',
            'backup_retention_days' => 'Lama Penyimpanan Backup (hari)',

            // Backup Settings
            'auto_backup_enabled' => 'Aktifkan Backup Otomatis',
            'backup_schedule' => 'Jadwal Backup Otomatis',
            'backup_storage_path' => 'Lokasi Penyimpanan Backup',
            'backup_include_files' => 'Sertakan File dalam Backup',
            'auto_backup_frequency' => 'Frekuensi Backup Otomatis',
            'max_backup_files' => 'Maksimal File Backup yang Disimpan',

            // Additional System Settings
            'system_timezone' => 'Zona Waktu Sistem',
            'system_date_format' => 'Format Tanggal Sistem',
            'system_currency' => 'Mata Uang Sistem',
            'system_language' => 'Bahasa Sistem',

            // Loan Settings
            'loan_max_duration_days' => 'Maksimal Durasi Peminjaman (hari)',
            'loan_advance_booking_days' => 'Maksimal Booking di Muka (hari)',
            'loan_reminder_hours' => 'Jam Pengingat Sebelum Jatuh Tempo',
            'loan_auto_approve' => 'Persetujuan Otomatis Peminjaman',

            // Security Settings
            'security_session_timeout' => 'Timeout Sesi Keamanan (menit)',
            'security_max_login_attempts' => 'Maksimal Percobaan Login',
            'security_password_min_length' => 'Panjang Minimal Password',
            'security_require_password_change' => 'Wajib Ganti Password Berkala',

            // 2FA Extended Settings
            'two_factor_required_roles' => 'Role yang Wajib Menggunakan 2FA',
            'two_factor_code_length' => 'Panjang Kode 2FA',
            'two_factor_expiry_minutes' => 'Masa Berlaku Kode 2FA (menit)',

            // Notification Extended Settings
            'notification_channels' => 'Channel Notifikasi yang Tersedia',
            'email_enabled' => 'Aktifkan Layanan Email',

            // Mail Settings (additional)
            'mail_host' => 'Host Server Email',
            'mail_port' => 'Port Server Email',
            'mail_username' => 'Username Email',
            'mail_password' => 'Password Email',
        ];

        return $descriptions[$key] ?? 'Pengaturan Sistem';
    }

    /**
     * Get default type for configuration key
     */
    private function getDefaultType($key)
    {
        $types = [
            // Company Settings
            'company_logo' => 'file',
            'company_address' => 'textarea',
            'company_email' => 'email',

            // WhatsApp Settings
            'waha_enabled' => 'boolean',
            'waha_api_url' => 'url',
            'waha_session' => 'text',
            'waha_api_key' => 'password',
            'onesender_enabled' => 'boolean',
            'onesender_api_url' => 'url',
            'onesender_api_key' => 'password',
            'onesender_device_id' => 'text',
            'onesender_2fa_template' => 'textarea',
            'onesender_loan_request_template' => 'textarea',
            'onesender_approval_approved_template' => 'textarea',
            'onesender_approval_rejected_template' => 'textarea',
            'onesender_return_reminder_template' => 'textarea',

            // Email & SMTP Settings
            'smtp_host' => 'text',
            'smtp_port' => 'number',
            'smtp_username' => 'text',
            'smtp_password' => 'password',
            'smtp_encryption' => 'select',
            'mail_from_address' => 'email',
            'mail_from_name' => 'text',

            // Security & 2FA Settings
            'two_factor_enabled' => 'boolean',
            'whatsapp_2fa_enabled' => 'boolean',
            'login_requires_2fa' => 'boolean',
            'session_timeout' => 'number',
            'max_login_attempts' => 'number',

            // Notification Settings
            'notification_email_enabled' => 'boolean',
            'notification_whatsapp_enabled' => 'boolean',
            'notification_loan_request' => 'boolean',
            'notification_approval' => 'boolean',
            'notification_return_reminder' => 'boolean',

            // System Settings
            'pagination_per_page' => 'number',
            'file_upload_max_size' => 'number',
            'backup_retention_days' => 'number',

            // Backup Settings
            'auto_backup_enabled' => 'boolean',
        ];

        return $types[$key] ?? 'text';
    }

    /**
     * Get default category for configuration key
     */
    private function getDefaultCategory($key)
    {
        // WhatsApp providers
        if (strpos($key, 'onesender_') === 0) {
            return 'onesender';
        }
        if (strpos($key, 'waha_') === 0) {
            return 'waha';
        }

        // Email & SMTP settings
        if (strpos($key, 'email_') === 0 || strpos($key, 'mail_') === 0 || strpos($key, 'smtp_') === 0) {
            return 'email';
        }

        // Company settings
        if (strpos($key, 'company_') === 0) {
            return 'company';
        }

        // Backup settings
        if (strpos($key, 'backup_') === 0 || strpos($key, 'auto_backup_') === 0) {
            return 'backup';
        }

        // Notification settings
        if (strpos($key, 'notification_') === 0) {
            return 'notification';
        }

        // Loan settings
        if (strpos($key, 'loan_') === 0) {
            return 'loan';
        }

        // Security settings
        if (strpos($key, 'security_') === 0) {
            return 'security';
        }

        // 2FA settings
        if (strpos($key, 'two_factor_') === 0) {
            return '2fa';
        }

        // System default
        if (strpos($key, 'system_') === 0) {
            return 'system';
        }

        return 'system';
    }

    public function destroy(Configuration $configuration)
    {
        // Basic implementation - will be expanded later
        return redirect()->route('master.configurations.index')->with('success', 'Konfigurasi berhasil dihapus.');
    }

    /**
     * Test email configuration
     */
    public function testEmail(Request $request)
    {
        $request->validate([
            'test_email' => 'required|email'
        ]);

        try {
            $emailService = new EmailNotificationService();
            $result = $emailService->testEmailConfiguration($request->test_email);

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'message' => $result['message']
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => $result['message']
                ], 400);
            }

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim test email: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Test WhatsApp configuration
     */
    public function testWhatsApp(Request $request)
    {
        $request->validate([
            'test_phone' => 'required|string'
        ]);

        try {
            $whatsappService = new WhatsAppNotificationService();

            // Format phone number
            $phone = $request->test_phone;
            $testMessage = "🧪 *Test WhatsApp*\n\nIni adalah pesan test dari Sistem Peminjaman Test Drive.\n\nJika Anda menerima pesan ini, konfigurasi WhatsApp sudah benar.\n\n_Provider: " . $whatsappService->getActiveProvider() . "_";

            $result = $whatsappService->sendMessage($phone, $testMessage);

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'message' => 'Test WhatsApp berhasil dikirim ke ' . $phone,
                    'provider' => $whatsappService->getActiveProvider()
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => $result['message'],
                    'provider' => $whatsappService->getActiveProvider()
                ], 400);
            }

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim test WhatsApp: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get WhatsApp provider status
     */
    public function getWhatsAppStatus()
    {
        try {
            $whatsappService = new WhatsAppNotificationService();
            $status = $whatsappService->getProviderStatus();

            return response()->json([
                'success' => true,
                'status' => $status
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil status WhatsApp: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Test WhatsApp connection
     */
    public function testWhatsAppConnection()
    {
        try {
            $whatsappService = new WhatsAppNotificationService();
            $result = $whatsappService->testConnection();

            return response()->json([
                'success' => $result['success'],
                'message' => $result['message'],
                'provider' => $whatsappService->getActiveProvider(),
                'data' => $result
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal test koneksi WhatsApp: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get WAHA device status
     */
    public function wahaStatus()
    {
        try {
            $wahaService = new \App\Services\WAHAService();
            $status = $wahaService->getDeviceStatus();

            return response()->json([
                'success' => true,
                'status' => $status['status'] ?? 'disconnected',
                'message' => $status['message'] ?? 'Status retrieved'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Get Onesender device status
     */
    public function onesenderStatus()
    {
        try {
            $onesenderService = new \App\Services\OnesenderService();
            $status = $onesenderService->getDeviceStatus();

            return response()->json([
                'success' => true,
                'status' => $status['status'] ?? 'disconnected',
                'message' => $status['message'] ?? 'Status retrieved'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Test SMTP configuration
     */
    public function testSmtp()
    {
        try {
            $testEmail = request()->input('test_email');

            if (!$testEmail) {
                return response()->json([
                    'success' => false,
                    'message' => 'Email tujuan diperlukan untuk test'
                ]);
            }

            // Get SMTP configurations
            $smtpConfigs = [
                'host' => Configuration::getValue('mail_host'),
                'port' => Configuration::getValue('mail_port'),
                'username' => Configuration::getValue('mail_username'),
                'password' => Configuration::getValue('mail_password'),
                'encryption' => Configuration::getValue('mail_encryption'),
                'from_address' => Configuration::getValue('mail_from_address'),
                'from_name' => Configuration::getValue('mail_from_name')
            ];

            // Validate required fields
            $required = ['host', 'port', 'username', 'password', 'from_address'];
            foreach ($required as $field) {
                if (empty($smtpConfigs[$field])) {
                    return response()->json([
                        'success' => false,
                        'message' => "Konfigurasi {$field} belum diisi"
                    ]);
                }
            }

            // Send test email using Mail facade
            \Mail::raw('Test email dari sistem peminjaman test drive. Jika Anda menerima email ini, konfigurasi SMTP sudah benar.', function ($message) use ($testEmail, $smtpConfigs) {
                $message->to($testEmail)
                        ->subject('Test Email - Sistem Peminjaman Test Drive')
                        ->from($smtpConfigs['from_address'], $smtpConfigs['from_name']);
            });

            return response()->json([
                'success' => true,
                'message' => "Test email berhasil dikirim ke {$testEmail}"
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim test email: ' . $e->getMessage()
            ]);
        }
    }
}
