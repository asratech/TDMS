<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Normalize categories for WhatsApp providers
        DB::table('configurations')
            ->where('key', 'like', 'onesender_%')
            ->update(['category' => 'onesender']);

        DB::table('configurations')
            ->where('key', 'like', 'waha_%')
            ->update(['category' => 'waha']);

        // Email/SMTP settings
        DB::table('configurations')
            ->where(function($q) {
                $q->where('key', 'like', 'mail_%')
                  ->orWhere('key', 'like', 'smtp_%')
                  ->orWhere('key', 'like', 'email_%');
            })
            ->update(['category' => 'email']);

        // Company settings
        DB::table('configurations')
            ->where('key', 'like', 'company_%')
            ->update(['category' => 'company']);

        // Backup settings
        DB::table('configurations')
            ->where(function($q) {
                $q->where('key', 'like', 'backup_%')
                  ->orWhere('key', 'like', 'auto_backup_%');
            })
            ->update(['category' => 'backup']);

        // Notification settings
        DB::table('configurations')
            ->where('key', 'like', 'notification_%')
            ->update(['category' => 'notification']);

        // Loan settings
        DB::table('configurations')
            ->where('key', 'like', 'loan_%')
            ->update(['category' => 'loan']);

        // Security settings
        DB::table('configurations')
            ->where('key', 'like', 'security_%')
            ->update(['category' => 'security']);

        // 2FA settings
        DB::table('configurations')
            ->where('key', 'like', 'two_factor_%')
            ->update(['category' => '2fa']);

        // System settings
        DB::table('configurations')
            ->where('key', 'like', 'system_%')
            ->update(['category' => 'system']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Best-effort revert: group providers back to 'whatsapp' if needed
        DB::table('configurations')
            ->where(function($q) {
                $q->where('key', 'like', 'onesender_%')
                  ->orWhere('key', 'like', 'waha_%');
            })
            ->update(['category' => 'whatsapp']);
    }
};