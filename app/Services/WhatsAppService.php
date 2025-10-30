<?php

namespace App\Services;

use App\Models\Configuration;
use App\Models\NotificationTemplate;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    protected $client;
    protected $onesenderService;

    public function __construct()
    {
        $this->client = new Client();
        try {
            $this->onesenderService = new OnesenderService();
        } catch (\Exception $e) {
            Log::warning('Could not initialize OnesenderService: ' . $e->getMessage());
            $this->onesenderService = null;
        }
    }

    public function getActiveProvider()
    {
        return 'onesender'; // Only OneSender now
    }

    public function isConfigured()
    {
        return $this->onesenderService ? $this->onesenderService->isConfigured() : false;
    }

    public function sendMessage($phone, $message)
    {
        if (!$this->onesenderService) {
            Log::warning('OnesenderService not available, cannot send message');
            return false;
        }

        return $this->onesenderService->sendMessage($phone, $message);
    }

    public function send2FACode($phone, $code)
    {
        $template = NotificationTemplate::getTemplate('2fa');

        if ($template) {
            $message = $template->renderTemplate(['code' => $code]);
        } else {
            // Fallback message
            $message = "Kode verifikasi 2FA Anda: *{$code}*\n\n";
            $message .= "Kode ini berlaku selama 5 menit.\n";
            $message .= "Jangan bagikan kode ini kepada siapapun.\n\n";
            $message .= "Sistem Peminjaman Test Drive";
        }

        return $this->sendMessage($phone, $message);
    }

    public function sendLoanRequestNotification($loanRequest)
    {
        $template = NotificationTemplate::getTemplate('loan_request');

        if ($template) {
            $variables = [
                'transaction_number' => $loanRequest->transaction_number,
                'borrower_name' => $loanRequest->borrower_name,
                'employee_id' => $loanRequest->employee_id,
                'branch_name' => $loanRequest->branch->name,
                'vehicle_type' => $loanRequest->vehicle->vehicle_type,
                'license_plate' => $loanRequest->vehicle->license_plate,
                'loan_date' => $loanRequest->loan_date->format('d/m/Y'),
                'return_date' => $loanRequest->return_date->format('d/m/Y'),
                'purpose' => $loanRequest->purpose,
            ];
            $message = $template->renderTemplate($variables);
        } else {
            // Fallback message
            $message = "*PERMOHONAN PEMINJAMAN KENDARAAN*\n\n";
            $message .= "No. Transaksi: *{$loanRequest->transaction_number}*\n";
            $message .= "Peminjam: {$loanRequest->borrower_name}\n";
            $message .= "NIK: {$loanRequest->employee_id}\n";
            $message .= "Cabang: {$loanRequest->branch->name}\n";
            $message .= "Kendaraan: {$loanRequest->vehicle->vehicle_type} ({$loanRequest->vehicle->license_plate})\n";
            $message .= "Tanggal Pinjam: {$loanRequest->loan_date->format('d/m/Y')}\n";
            $message .= "Tanggal Kembali: {$loanRequest->return_date->format('d/m/Y')}\n";
            $message .= "Tujuan: {$loanRequest->purpose}\n\n";
            $message .= "Status: *MENUNGGU PERSETUJUAN*\n\n";
            $message .= "Sistem Peminjaman Test Drive";
        }

        return $this->sendMessage($loanRequest->phone, $message);
    }

    public function sendNewApprovalNotification($loanRequest, $approverPhone)
    {
        $template = NotificationTemplate::getTemplate('new_approval_request');

        if ($template) {
            $variables = [
                'transaction_number' => $loanRequest->transaction_number,
                'borrower_name' => $loanRequest->borrower_name,
                'vehicle_type' => $loanRequest->vehicle->vehicle_type,
                'license_plate' => $loanRequest->vehicle->license_plate,
                'loan_date' => $loanRequest->loan_date->format('d/m/Y'),
                'return_date' => $loanRequest->return_date->format('d/m/Y'),
            ];
            $message = $template->renderTemplate($variables);
        } else {
            // Fallback message
            $message = "*PERMOHONAN APPROVAL BARU*\n\n";
            $message .= "Anda memiliki permohonan approval baru:\n\n";
            $message .= "No. Transaksi: *{$loanRequest->transaction_number}*\n";
            $message .= "Peminjam: {$loanRequest->borrower_name}\n";
            $message .= "Kendaraan: {$loanRequest->vehicle->vehicle_type} ({$loanRequest->vehicle->license_plate})\n";
            $message .= "Tanggal: {$loanRequest->loan_date->format('d/m/Y')} - {$loanRequest->return_date->format('d/m/Y')}\n\n";
            $message .= "Silakan login ke sistem untuk memproses approval.\n\n";
            $message .= "Sistem Peminjaman Test Drive";
        }

        return $this->sendMessage($approverPhone, $message);
    }

    public function sendApprovalNotification($approval)
    {
        $loanRequest = $approval->loanRequest;
        $status = $approval->status === 'approved' ? 'DISETUJUI' : 'DITOLAK';
        
        $message = "*NOTIFIKASI PERSETUJUAN*\n\n";
        $message .= "No. Transaksi: *{$loanRequest->transaction_number}*\n";
        $message .= "Status: *{$status}*\n";
        $message .= "Oleh: {$approval->approver->name} ({$approval->approval_level})\n";
        
        if ($approval->notes) {
            $message .= "Catatan: {$approval->notes}\n";
        }
        
        $message .= "\nSistem Peminjaman Test Drive";

        return $this->sendMessage($loanRequest->phone, $message);
    }

    public function sendReturnReminder($loanRequest)
    {
        $message = "*PENGINGAT PENGEMBALIAN KENDARAAN*\n\n";
        $message .= "No. Transaksi: *{$loanRequest->transaction_number}*\n";
        $message .= "Kendaraan: {$loanRequest->vehicle->vehicle_type} ({$loanRequest->vehicle->license_plate})\n";
        $message .= "Tanggal Kembali: *{$loanRequest->return_date->format('d/m/Y')}*\n\n";
        $message .= "Harap segera mengembalikan kendaraan sesuai jadwal.\n\n";
        $message .= "Sistem Peminjaman Test Drive";

        return $this->sendMessage($loanRequest->phone, $message);
    }

    protected function formatPhoneNumber($phone)
    {
        // Remove any non-numeric characters
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // Convert to international format
        if (substr($phone, 0, 1) === '0') {
            $phone = '62' . substr($phone, 1);
        } elseif (substr($phone, 0, 2) !== '62') {
            $phone = '62' . $phone;
        }
        
        return $phone;
    }

    public function isServiceAvailable()
    {
        return $this->onesenderService->isServiceAvailable();
    }

    public function testConnection($phone = null)
    {
        return $this->onesenderService->testConnection($phone);
    }
}
