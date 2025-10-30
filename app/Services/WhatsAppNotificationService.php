<?php

namespace App\Services;

use App\Models\Configuration;
use App\Models\LoanRequest;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class WhatsAppNotificationService
{
    protected $activeProvider;
    protected $wahaService;
    protected $onesenderService;

    public function __construct()
    {
        // Default to Onesender as the active provider
        $this->activeProvider = Configuration::getValue('whatsapp_provider', 'onesender');
        $this->wahaService = new WAHAService();
        $this->onesenderService = new OnesenderService();
    }

    /**
     * Send WhatsApp message using active provider
     */
    public function sendMessage($phoneNumber, $message, $type = 'text')
    {
        if (!$this->isWhatsAppEnabled()) {
            Log::info('WhatsApp notifications are disabled');
            return ['success' => false, 'message' => 'WhatsApp notifications are disabled'];
        }

        try {
            switch ($this->activeProvider) {
                case 'onesender':
                    return $this->onesenderService->sendMessage($phoneNumber, $message, $type);
                
                case 'waha':
                default:
                    return $this->wahaService->sendMessage($phoneNumber, $message);
            }

        } catch (\Exception $e) {
            Log::error('WhatsApp notification failed: ' . $e->getMessage(), [
                'provider' => $this->activeProvider,
                'phone' => $phoneNumber,
                'exception' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'message' => 'WhatsApp notification failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Send 2FA code via WhatsApp
     */
    public function send2FACode($phoneNumber, $code)
    {
        if (!$this->isWhatsAppEnabled()) {
            return ['success' => false, 'message' => 'WhatsApp notifications are disabled'];
        }

        try {
            switch ($this->activeProvider) {
                case 'onesender':
                    return $this->onesenderService->send2FACode($phoneNumber, $code);
                
                case 'waha':
                default:
                    return $this->wahaService->send2FACode($phoneNumber, $code);
            }

        } catch (\Exception $e) {
            Log::error('2FA WhatsApp send failed: ' . $e->getMessage(), [
                'provider' => $this->activeProvider,
                'phone' => $phoneNumber
            ]);

            return [
                'success' => false,
                'message' => '2FA send failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Send loan request notification
     */
    public function sendLoanRequestNotification(LoanRequest $loanRequest)
    {
        if (!$this->isWhatsAppEnabled()) {
            return false;
        }

        try {
            // Send to branch manager
            $branchManager = User::where('role', 'branch_manager')
                ->where('branch_id', $loanRequest->branch_id)
                ->first();

            if ($branchManager && $branchManager->phone) {
                $data = [
                    'transaction_number' => $loanRequest->transaction_number,
                    'borrower_name' => $loanRequest->borrower_name,
                    'employee_id' => $loanRequest->employee_id,
                    'branch_name' => $loanRequest->branch?->name ?? 'N/A',
                    'vehicle_type' => $loanRequest->vehicle?->vehicle_type ?? 'N/A',
                    'license_plate' => $loanRequest->vehicle?->license_plate ?? 'N/A',
                    'loan_date' => $loanRequest->loan_date->format('d/m/Y'),
                    'return_date' => $loanRequest->return_date->format('d/m/Y'),
                    'purpose' => $loanRequest->purpose
                ];

                switch ($this->activeProvider) {
                    case 'onesender':
                        $result = $this->onesenderService->sendLoanRequestNotification($branchManager->phone, $data);
                        break;
                    
                    case 'waha':
                    default:
                        $result = $this->wahaService->sendLoanRequestNotification($branchManager->phone, $data);
                        break;
                }

                if ($result['success']) {
                    Log::info('Loan request notification sent to branch manager', [
                        'provider' => $this->activeProvider,
                        'transaction' => $loanRequest->transaction_number,
                        'manager' => $branchManager->name
                    ]);
                }

                return $result['success'];
            }

            return false;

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
        if (!$this->isWhatsAppEnabled()) {
            return false;
        }

        try {
            // Send to requester
            if ($loanRequest->user && $loanRequest->user->phone) {
                $data = [
                    'transaction_number' => $loanRequest->transaction_number,
                    'borrower_name' => $loanRequest->borrower_name,
                    'vehicle_type' => $loanRequest->vehicle?->vehicle_type ?? 'N/A',
                    'license_plate' => $loanRequest->vehicle?->license_plate ?? 'N/A',
                    'loan_date' => $loanRequest->loan_date->format('d/m/Y'),
                    'return_date' => $loanRequest->return_date->format('d/m/Y'),
                    'reason' => $notes ?? 'Tidak ada catatan'
                ];

                switch ($this->activeProvider) {
                    case 'onesender':
                        $result = $this->onesenderService->sendApprovalNotification($loanRequest->user->phone, $data, $action);
                        break;
                    
                    case 'waha':
                    default:
                        $result = $this->wahaService->sendApprovalNotification($loanRequest->user->phone, $data, $action);
                        break;
                }

                if ($result['success']) {
                    Log::info('Approval notification sent to requester', [
                        'provider' => $this->activeProvider,
                        'transaction' => $loanRequest->transaction_number,
                        'action' => $action,
                        'user' => $loanRequest->user->name
                    ]);
                }

                return $result['success'];
            }

            return false;

        } catch (\Exception $e) {
            Log::error('Failed to send approval notification: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send return reminder
     */
    public function sendReturnReminder(LoanRequest $loanRequest)
    {
        if (!$this->isWhatsAppEnabled()) {
            return false;
        }

        try {
            if ($loanRequest->user && $loanRequest->user->phone) {
                $data = [
                    'transaction_number' => $loanRequest->transaction_number,
                    'vehicle_type' => $loanRequest->vehicle?->vehicle_type ?? 'N/A',
                    'license_plate' => $loanRequest->vehicle?->license_plate ?? 'N/A',
                    'return_date' => $loanRequest->return_date->format('d/m/Y')
                ];

                switch ($this->activeProvider) {
                    case 'onesender':
                        $result = $this->onesenderService->sendReturnReminder($loanRequest->user->phone, $data);
                        break;
                    
                    case 'waha':
                    default:
                        $result = $this->wahaService->sendReturnReminder($loanRequest->user->phone, $data);
                        break;
                }

                if ($result['success']) {
                    Log::info('Return reminder sent', [
                        'provider' => $this->activeProvider,
                        'transaction' => $loanRequest->transaction_number,
                        'user' => $loanRequest->user->name
                    ]);
                }

                return $result['success'];
            }

            return false;

        } catch (\Exception $e) {
            Log::error('Failed to send return reminder: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Test WhatsApp connection
     */
    public function testConnection()
    {
        switch ($this->activeProvider) {
            case 'onesender':
                return $this->onesenderService->testConnection();
            
            case 'waha':
            default:
                return $this->wahaService->testConnection();
        }
    }

    /**
     * Get active provider status
     */
    public function getProviderStatus()
    {
        $status = [
            'active_provider' => $this->activeProvider,
            'whatsapp_enabled' => $this->isWhatsAppEnabled(),
            'providers' => []
        ];

        // Check WAHA status
        $wahaEnabled = Configuration::getValue('waha_enabled', 'false') === 'true';
        $status['providers']['waha'] = [
            'enabled' => $wahaEnabled,
            'status' => $wahaEnabled ? $this->wahaService->getDeviceStatus() : 'disabled'
        ];

        // Check Onesender status (OneSender doesn't use device concept)
        $onesenderEnabled = Configuration::getValue('onesender_enabled', 'false') === 'true';
        $status['providers']['onesender'] = [
            'enabled' => $onesenderEnabled,
            'status' => $onesenderEnabled ? $this->onesenderService->getServiceStatus() : ['status' => 'disabled', 'message' => 'OneSender is disabled']
        ];

        return $status;
    }

    /**
     * Check if WhatsApp notifications are enabled
     */
    public function isWhatsAppEnabled()
    {
        $notificationEnabled = Configuration::getValue('notification_enabled', 'false') === 'true';

        $notificationChannels = Configuration::getValue('notification_channels', '[]');
        // Handle case where value might already be an array
        if (is_array($notificationChannels)) {
            $channels = $notificationChannels;
        } else {
            $channels = json_decode($notificationChannels, true) ?: [];
        }

        $whatsappChannelEnabled = in_array('whatsapp', $channels);
        
        switch ($this->activeProvider) {
            case 'onesender':
                $providerEnabled = $this->onesenderService->isEnabled();
                break;
            
            case 'waha':
            default:
                $providerEnabled = Configuration::getValue('waha_enabled', 'false') === 'true';
                break;
        }

        return $notificationEnabled && $whatsappChannelEnabled && $providerEnabled;
    }

    /**
     * Get active provider name
     */
    public function getActiveProvider()
    {
        return $this->activeProvider;
    }

    /**
     * Switch WhatsApp provider
     */
    public function switchProvider($provider)
    {
        if (in_array($provider, ['waha', 'onesender'])) {
            Configuration::setValue('whatsapp_provider', $provider);
            $this->activeProvider = $provider;
            
            Log::info('WhatsApp provider switched to: ' . $provider);
            
            return true;
        }

        return false;
    }
}
