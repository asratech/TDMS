<?php

namespace App\Services;

use App\Models\Configuration;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OnesenderService
{
    protected $apiUrl;
    protected $apiKey;
    protected $isEnabled;

    public function __construct()
    {
        try {
            $this->apiUrl = Configuration::getValue('onesender_api_url', 'https://api.onesender.id');
            $this->apiKey = Configuration::getValue('onesender_api_key', '');
            $this->isEnabled = Configuration::getValue('onesender_enabled', false);
        } catch (\Exception $e) {
            // Fallback to default values if database is not available
            Log::warning('Could not load OneSender configuration from database: ' . $e->getMessage());
            $this->apiUrl = 'https://api.onesender.id';
            $this->apiKey = '';
            $this->isEnabled = false;
        }
    }

    /**
     * Send WhatsApp message via OneSender API
     * Based on OneSender 2.0 API documentation
     */
    public function sendMessage($phoneNumber, $message, $type = 'text')
    {
        if (!$this->isEnabled) {
            Log::info('OneSender is disabled, skipping message send');
            return ['success' => false, 'message' => 'OneSender is disabled'];
        }

        if (empty($this->apiKey)) {
            Log::error('OneSender API key not configured');
            return ['success' => false, 'message' => 'OneSender API key not configured'];
        }

        try {
            // Format phone number for OneSender
            $formattedPhone = $this->formatPhoneNumber($phoneNumber);

            // Prepare headers
            $headers = [
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json'
            ];

            // Build endpoints to try
            $base = rtrim($this->apiUrl, '/');
            $endpoints = [];
            if (preg_match('/\/messages(\/send)?$/', $base)) {
                $endpoints[] = $base;
            } else {
                $endpoints[] = $base . '/messages';
                $endpoints[] = $base . '/messages/send';
            }

            // Payload variants to try
            $deviceId = Configuration::getValue('onesender_device_id', '');
            $payloads = [];

            // Variant A: number/text/message (common with OneSender examples)
            $variantA = [
                'number' => $formattedPhone,
                'text' => $message,
                'message' => $message,
            ];
            if (!empty($deviceId)) { $variantA['device_id'] = $deviceId; }
            $payloads[] = $variantA;

            // Variant B: to/type/text.body (similar to WhatsApp Cloud schema)
            $variantB = [
                'to' => $formattedPhone,
                'type' => 'text',
                'text' => ['body' => $message],
            ];
            if (!empty($deviceId)) { $variantB['device_id'] = $deviceId; }
            $payloads[] = $variantB;

            Log::info('Sending OneSender message', [
                'phone' => $formattedPhone,
                'message_length' => strlen($message),
                'type' => $type
            ]);

            $lastError = null;
            foreach ($endpoints as $endpoint) {
                foreach ($payloads as $payload) {
                    Log::info('OneSender attempt', ['endpoint' => $endpoint, 'payload_keys' => array_keys($payload)]);
                    $response = Http::timeout(30)->withHeaders($headers)->post($endpoint, $payload);

                    $data = $response->json();
                    $status = $response->status();

                    if ($response->successful()) {
                        // Validate success indicators commonly used by OneSender
                        $bodySuccess = false;
                        if (is_array($data)) {
                            $statusVal = isset($data['status']) ? strtolower((string)$data['status']) : null;
                            $bodySuccess = (
                                (isset($data['success']) && $data['success'] === true) ||
                                (isset($data['code']) && (int)$data['code'] === 200) ||
                                ($statusVal && in_array($statusVal, ['success', 'sent', 'queued'])) ||
                                isset($data['message_id'])
                            );
                        }

                        if ($bodySuccess) {
                            Log::info('OneSender message sent successfully', [
                                'phone' => $formattedPhone,
                                'endpoint' => $endpoint,
                                'response' => $data
                            ]);
                            return [
                                'success' => true,
                                'message' => 'Message sent successfully',
                                'data' => $data
                            ];
                        }

                        // Treat ambiguous body as failure and try next variant
                        $msg = is_array($data) ? ($data['message'] ?? 'OneSender API did not confirm send') : 'OneSender API did not confirm send';
                        $lastError = ['success' => false, 'message' => $msg, 'status_code' => $status, 'data' => $data];
                        Log::warning('OneSender ambiguous success body, trying next variant', ['endpoint' => $endpoint, 'response' => $data]);
                        continue;
                    }

                    // Not successful HTTP response
                    $msg = is_array($data) ? ($data['message'] ?? 'HTTP request failed: ' . $status) : 'HTTP request failed: ' . $status;
                    $lastError = ['success' => false, 'message' => $msg, 'status_code' => $status, 'data' => $data];
                    Log::error('OneSender HTTP request failed', ['phone' => $formattedPhone, 'status' => $status, 'endpoint' => $endpoint, 'response' => $data]);

                    // If parse error, try next payload/endpoint
                    if (stripos($msg, 'Failed parsing single message') !== false) {
                        continue;
                    }
                }
            }

            // If we reached here, all attempts failed
            return $lastError ?: ['success' => false, 'message' => 'Unknown error sending message'];

        } catch (\Exception $e) {
            Log::error('OneSender service error: ' . $e->getMessage(), [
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
        $template = Configuration::getValue('onesender_2fa_template', 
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
        $template = Configuration::getValue('onesender_loan_request_template',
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
            $template = Configuration::getValue('onesender_approval_approved_template',
                "✅ *Peminjaman Disetujui*\n\nNo. Transaksi: {{transaction_number}}\nKendaraan: {{vehicle_type}} ({{license_plate}})\nTanggal: {{loan_date}} - {{return_date}}\n\nPeminjaman Anda telah disetujui. Kendaraan siap digunakan sesuai jadwal.\n\n_Sistem Peminjaman Test Drive_"
            );
        } else {
            $template = Configuration::getValue('onesender_approval_rejected_template',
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
        $template = Configuration::getValue('onesender_return_reminder_template',
            "⏰ *Pengingat Pengembalian*\n\nNo. Transaksi: {{transaction_number}}\nKendaraan: {{vehicle_type}} ({{license_plate}})\nTanggal Kembali: {{return_date}}\n\nJangan lupa mengembalikan kendaraan sesuai jadwal.\n\n_Sistem Peminjaman Test Drive_"
        );

        $message = $this->replaceTemplateVariables($template, $data);

        return $this->sendMessage($phoneNumber, $message);
    }

    /**
     * Test connection to OneSender API
     */
    public function testConnection($testPhone = null)
    {
        if (!$this->isEnabled) {
            return ['success' => false, 'message' => 'OneSender is disabled'];
        }

        if (empty($this->apiKey)) {
            return ['success' => false, 'message' => 'API key not configured'];
        }

        try {
            // Test with a simple API call to check authentication
            $response = Http::timeout(10)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json'
                ])
                ->get($this->apiUrl);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'message' => 'Connection successful',
                    'status_code' => $response->status()
                ];
            } else {
                $errorData = $response->json();

                return [
                    'success' => false,
                    'message' => $errorData['message'] ?? 'HTTP request failed: ' . $response->status(),
                    'status_code' => $response->status(),
                    'data' => $errorData
                ];
            }

        } catch (\Exception $e) {
            Log::error('OneSender connection test failed: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Connection test failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Format phone number for Onesender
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

        // Ensure it's at least 10 digits after country code (62)
        if (strlen($phone) < 12) {
            throw new \InvalidArgumentException('Phone number too short: ' . $phoneNumber);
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
     * Check if Onesender is enabled
     */
    public function isEnabled()
    {
        return $this->isEnabled;
    }

    /**
     * Check if OneSender is properly configured
     */
    public function isConfigured()
    {
        return $this->isEnabled && !empty($this->apiKey) && !empty($this->apiUrl);
    }

    /**
     * Check if OneSender service is available
     */
    public function isServiceAvailable()
    {
        if (!$this->isConfigured()) {
            return false;
        }

        try {
            $response = Http::timeout(5)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Accept' => 'application/json'
                ])
                ->get($this->apiUrl);

            return $response->status() < 500; // Accept any non-server error
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Get service status (OneSender doesn't use device concept)
     */
    public function getServiceStatus()
    {
        if (!$this->isEnabled) {
            return ['status' => 'disabled', 'message' => 'OneSender is disabled'];
        }

        if (!$this->isConfigured()) {
            return ['status' => 'not_configured', 'message' => 'OneSender not properly configured'];
        }

        try {
            $testResult = $this->testConnection();

            if ($testResult['success']) {
                return ['status' => 'connected', 'message' => 'OneSender service is available'];
            } else {
                return ['status' => 'error', 'message' => $testResult['message']];
            }

        } catch (\Exception $e) {
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }
}
