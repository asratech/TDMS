<?php

namespace App\Services;

use App\Models\Configuration;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WAHAService
{
    protected $apiUrl;
    protected $sessionName;
    protected $apiKey;
    protected $isEnabled;

    public function __construct()
    {
        $this->apiUrl = Configuration::getValue('waha_api_url', env('WAHA_API_URL', 'https://waha-xotarysd.waha.my.id'));
        $this->sessionName = Configuration::getValue('waha_session', env('WAHA_SESSION_NAME', 'asratech_2'));
        $this->apiKey = Configuration::getValue('waha_api_key', env('WAHA_API_KEY', 'WAjU6DFWFrOjsBfB0stHJpe5tGl1ObXC'));
        $this->isEnabled = Configuration::getValue('waha_enabled', 'false') === 'true';
    }

    /**
     * Send WhatsApp message via WAHA API
     */
    public function sendMessage($phoneNumber, $message)
    {
        if (!$this->isEnabled) {
            Log::info('WAHA is disabled, skipping message send');
            return ['success' => false, 'message' => 'WAHA is disabled'];
        }

        if (empty($this->apiKey) || empty($this->sessionName)) {
            Log::error('WAHA API key or session not configured');
            return ['success' => false, 'message' => 'WAHA not properly configured'];
        }

        try {
            // Format phone number
            $formattedPhone = $this->formatPhoneNumber($phoneNumber);

            $payload = [
                'session' => $this->sessionName,
                'chatId' => $formattedPhone . '@c.us',
                'text' => $message
            ];

            Log::info('Sending WAHA message', [
                'phone' => $formattedPhone,
                'message_length' => strlen($message),
                'session' => $this->sessionName
            ]);

            $response = Http::timeout(30)
                ->withHeaders([
                    'X-Api-Key' => $this->apiKey,
                    'Content-Type' => 'application/json'
                ])
                ->post($this->apiUrl . '/api/sendText', $payload);

            if ($response->successful()) {
                $data = $response->json();
                
                Log::info('WAHA message sent successfully', [
                    'phone' => $formattedPhone,
                    'message_id' => $data['id'] ?? null
                ]);

                return [
                    'success' => true,
                    'message' => 'Message sent successfully',
                    'message_id' => $data['id'] ?? null,
                    'data' => $data
                ];
            } else {
                Log::error('WAHA API returned error', [
                    'phone' => $formattedPhone,
                    'status' => $response->status(),
                    'response' => $response->body()
                ]);

                return [
                    'success' => false,
                    'message' => 'WAHA API error: ' . $response->status(),
                    'status_code' => $response->status()
                ];
            }

        } catch (\Exception $e) {
            Log::error('WAHA service error: ' . $e->getMessage(), [
                'phone' => $phoneNumber,
                'exception' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'message' => 'Service error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Send 2FA code via WhatsApp
     */
    public function send2FACode($phoneNumber, $code)
    {
        $template = Configuration::getValue('waha_2fa_template', 
            "🔐 *Kode Verifikasi*\n\nKode 2FA Anda: *{{code}}*\n\nKode ini berlaku selama 5 menit.\nJangan bagikan kode ini kepada siapapun.\n\n_Sistem Peminjaman Test Drive_"
        );

        $message = str_replace('{{code}}', $code, $template);

        return $this->sendMessage($phoneNumber, $message);
    }

    /**
     * Send loan request notification
     */
    public function sendLoanRequestNotification($phoneNumber, $data)
    {
        $template = Configuration::getValue('waha_loan_request_template',
            "📋 *Permintaan Peminjaman Baru*\n\nNo. Transaksi: {{transaction_number}}\nPeminjam: {{borrower_name}}\nKendaraan: {{vehicle_type}} ({{license_plate}})\nTanggal: {{loan_date}} - {{return_date}}\nTujuan: {{purpose}}\n\nSilakan login ke sistem untuk memproses approval.\n\n_Sistem Peminjaman Test Drive_"
        );

        $message = $this->replaceTemplateVariables($template, $data);

        return $this->sendMessage($phoneNumber, $message);
    }

    /**
     * Send approval notification
     */
    public function sendApprovalNotification($phoneNumber, $data, $action)
    {
        if ($action === 'approve') {
            $template = Configuration::getValue('waha_approval_approved_template',
                "✅ *Peminjaman Disetujui*\n\nNo. Transaksi: {{transaction_number}}\nKendaraan: {{vehicle_type}} ({{license_plate}})\nTanggal: {{loan_date}} - {{return_date}}\n\nPeminjaman Anda telah disetujui. Kendaraan siap digunakan sesuai jadwal.\n\n_Sistem Peminjaman Test Drive_"
            );
        } else {
            $template = Configuration::getValue('waha_approval_rejected_template',
                "❌ *Peminjaman Ditolak*\n\nNo. Transaksi: {{transaction_number}}\nKendaraan: {{vehicle_type}} ({{license_plate}})\n\nMaaf, peminjaman Anda ditolak.\nAlasan: {{reason}}\n\nSilakan hubungi admin untuk informasi lebih lanjut.\n\n_Sistem Peminjaman Test Drive_"
            );
        }

        $message = $this->replaceTemplateVariables($template, $data);

        return $this->sendMessage($phoneNumber, $message);
    }

    /**
     * Send return reminder
     */
    public function sendReturnReminder($phoneNumber, $data)
    {
        $template = Configuration::getValue('waha_return_reminder_template',
            "⏰ *Pengingat Pengembalian*\n\nNo. Transaksi: {{transaction_number}}\nKendaraan: {{vehicle_type}} ({{license_plate}})\nTanggal Kembali: {{return_date}}\n\nJangan lupa mengembalikan kendaraan sesuai jadwal.\n\n_Sistem Peminjaman Test Drive_"
        );

        $message = $this->replaceTemplateVariables($template, $data);

        return $this->sendMessage($phoneNumber, $message);
    }

    /**
     * Test connection to WAHA API
     */
    public function testConnection()
    {
        if (!$this->isEnabled) {
            return ['success' => false, 'message' => 'WAHA is disabled'];
        }

        if (empty($this->apiKey) || empty($this->sessionName)) {
            return ['success' => false, 'message' => 'API key or session not configured'];
        }

        try {
            $response = Http::timeout(10)
                ->withHeaders([
                    'X-Api-Key' => $this->apiKey,
                    'Content-Type' => 'application/json'
                ])
                ->get($this->apiUrl . '/api/sessions/' . $this->sessionName);

            if ($response->successful()) {
                $data = $response->json();
                
                return [
                    'success' => true,
                    'message' => 'Connection successful',
                    'session_status' => $data['status'] ?? 'unknown',
                    'data' => $data
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'HTTP request failed: ' . $response->status()
                ];
            }

        } catch (\Exception $e) {
            Log::error('WAHA connection test failed: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Connection test failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Format phone number for WAHA
     */
    protected function formatPhoneNumber($phoneNumber)
    {
        // Remove all non-numeric characters
        $phone = preg_replace('/[^0-9]/', '', $phoneNumber);
        
        // If starts with 0, replace with 62 (Indonesia country code)
        if (substr($phone, 0, 1) === '0') {
            $phone = '62' . substr($phone, 1);
        }
        
        // If doesn't start with country code, add 62
        if (!preg_match('/^62/', $phone)) {
            $phone = '62' . $phone;
        }
        
        return $phone;
    }

    /**
     * Replace template variables with actual data
     */
    protected function replaceTemplateVariables($template, $data)
    {
        foreach ($data as $key => $value) {
            $template = str_replace('{{' . $key . '}}', $value, $template);
        }

        return $template;
    }

    /**
     * Check if WAHA is enabled
     */
    public function isEnabled()
    {
        return $this->isEnabled;
    }

    /**
     * Get device status
     */
    public function getDeviceStatus()
    {
        if (!$this->isEnabled) {
            return ['status' => 'disabled', 'message' => 'WAHA is disabled'];
        }

        try {
            $response = Http::timeout(10)
                ->withHeaders([
                    'X-Api-Key' => $this->apiKey,
                    'Content-Type' => 'application/json'
                ])
                ->get($this->apiUrl . '/api/sessions/' . $this->sessionName);

            if ($response->successful()) {
                $data = $response->json();
                return $data;
            } else {
                return ['status' => 'error', 'message' => 'Failed to get device status'];
            }

        } catch (\Exception $e) {
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }
}
