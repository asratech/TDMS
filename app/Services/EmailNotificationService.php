<?php

namespace App\Services;

use App\Models\Configuration;
use App\Models\LoanRequest;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Config;

class EmailNotificationService
{
    protected $isEnabled;

    public function __construct()
    {
        $this->isEnabled = Configuration::getValue('email_notifications_enabled', 'false') === 'true';
        $this->configureMailSettings();
    }

    /**
     * Configure mail settings from database
     */
    protected function configureMailSettings()
    {
        if (!$this->isEnabled) {
            return;
        }

        try {
            // Get mail configuration from database
            $mailConfig = [
                'default' => Configuration::getValue('mail_mailer', 'smtp'),
                'mailers' => [
                    'smtp' => [
                        'transport' => 'smtp',
                        'host' => Configuration::getValue('mail_host', 'smtp.gmail.com'),
                        'port' => (int) Configuration::getValue('mail_port', '587'),
                        'encryption' => Configuration::getValue('mail_encryption', 'tls'),
                        'username' => Configuration::getValue('mail_username', ''),
                        'password' => Configuration::getValue('mail_password', ''),
                        'timeout' => null,
                        'local_domain' => env('MAIL_EHLO_DOMAIN'),
                    ],
                ],
                'from' => [
                    'address' => Configuration::getValue('mail_from_address', 'noreply@testdrive.com'),
                    'name' => Configuration::getValue('mail_from_name', 'Sistem Peminjaman Test Drive'),
                ],
            ];

            // Update Laravel mail configuration
            Config::set('mail', array_merge(Config::get('mail'), $mailConfig));
            
        } catch (\Exception $e) {
            Log::error('Failed to configure mail settings: ' . $e->getMessage());
            $this->isEnabled = false;
        }
    }

    /**
     * Send loan request notification
     */
    public function sendLoanRequestNotification(LoanRequest $loanRequest)
    {
        if (!$this->isEnabled) {
            return false;
        }

        try {
            // Send to branch manager
            $branchManager = User::where('role', 'branch_manager')
                ->where('branch_id', $loanRequest->branch_id)
                ->first();

            if ($branchManager && $branchManager->email) {
                Mail::send('emails.loan-request-created', [
                    'loan' => $loanRequest,
                    'user' => $branchManager
                ], function ($message) use ($branchManager, $loanRequest) {
                    $message->to($branchManager->email, $branchManager->name)
                        ->subject('Permintaan Peminjaman Kendaraan Baru - ' . $loanRequest->transaction_number);
                });
            }

            // Send confirmation to requester
            if ($loanRequest->user && $loanRequest->user->email) {
                Mail::send('emails.loan-request-confirmation', [
                    'loan' => $loanRequest,
                    'user' => $loanRequest->user
                ], function ($message) use ($loanRequest) {
                    $message->to($loanRequest->user->email, $loanRequest->user->name)
                        ->subject('Konfirmasi Permintaan Peminjaman - ' . $loanRequest->transaction_number);
                });
            }

            return true;

        } catch (\Exception $e) {
            Log::error('Failed to send loan request notification: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send approval notification
     */
    public function sendApprovalNotification(LoanRequest $loanRequest, $action, $approver, $notes = null)
    {
        if (!$this->isEnabled) {
            return false;
        }

        try {
            $subject = $action === 'approve' ? 'Peminjaman Disetujui' : 'Peminjaman Ditolak';
            
            // Send to requester
            if ($loanRequest->user && $loanRequest->user->email) {
                Mail::send('emails.loan-approval-notification', [
                    'loan' => $loanRequest,
                    'action' => $action,
                    'approver' => $approver,
                    'notes' => $notes,
                    'user' => $loanRequest->user
                ], function ($message) use ($loanRequest, $subject) {
                    $message->to($loanRequest->user->email, $loanRequest->user->name)
                        ->subject($subject . ' - ' . $loanRequest->transaction_number);
                });
            }

            // If approved by branch manager, notify GA/Holding
            if ($action === 'approve' && $approver->role === 'branch_manager') {
                $gaUsers = User::whereIn('role', ['ga', 'holding'])->get();
                
                foreach ($gaUsers as $gaUser) {
                    if ($gaUser->email) {
                        Mail::send('emails.loan-final-approval-needed', [
                            'loan' => $loanRequest,
                            'user' => $gaUser
                        ], function ($message) use ($gaUser, $loanRequest) {
                            $message->to($gaUser->email, $gaUser->name)
                                ->subject('Perlu Approval Final - ' . $loanRequest->transaction_number);
                        });
                    }
                }
            }

            return true;

        } catch (\Exception $e) {
            Log::error('Failed to send approval notification: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send return reminder notification
     */
    public function sendReturnReminderNotification(LoanRequest $loanRequest)
    {
        if (!$this->isEnabled) {
            return false;
        }

        try {
            if ($loanRequest->user && $loanRequest->user->email) {
                Mail::send('emails.return-reminder', [
                    'loan' => $loanRequest,
                    'user' => $loanRequest->user
                ], function ($message) use ($loanRequest) {
                    $message->to($loanRequest->user->email, $loanRequest->user->name)
                        ->subject('Pengingat Pengembalian Kendaraan - ' . $loanRequest->transaction_number);
                });
            }

            return true;

        } catch (\Exception $e) {
            Log::error('Failed to send return reminder: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send return confirmation notification
     */
    public function sendReturnConfirmationNotification(LoanRequest $loanRequest)
    {
        if (!$this->isEnabled) {
            return false;
        }

        try {
            if ($loanRequest->user && $loanRequest->user->email) {
                Mail::send('emails.return-confirmation', [
                    'loan' => $loanRequest,
                    'user' => $loanRequest->user
                ], function ($message) use ($loanRequest) {
                    $message->to($loanRequest->user->email, $loanRequest->user->name)
                        ->subject('Konfirmasi Pengembalian Kendaraan - ' . $loanRequest->transaction_number);
                });
            }

            return true;

        } catch (\Exception $e) {
            Log::error('Failed to send return confirmation: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Test email configuration
     */
    public function testEmailConfiguration($testEmail)
    {
        if (!$this->isEnabled) {
            return ['success' => false, 'message' => 'Email notifications are disabled'];
        }

        try {
            Mail::raw('Test email dari Sistem Peminjaman Test Drive. Jika Anda menerima email ini, konfigurasi SMTP sudah benar.', function ($message) use ($testEmail) {
                $message->to($testEmail)
                    ->subject('Test Email - Sistem Peminjaman Test Drive');
            });

            return ['success' => true, 'message' => 'Test email berhasil dikirim'];

        } catch (\Exception $e) {
            Log::error('Email test failed: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Gagal mengirim email: ' . $e->getMessage()];
        }
    }

    /**
     * Check if email notifications are enabled
     */
    public function isEnabled()
    {
        return $this->isEnabled;
    }
}
