<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Switch active provider to Onesender
        DB::table('configurations')->updateOrInsert(
            ['key' => 'whatsapp_provider'],
            [
                'key' => 'whatsapp_provider',
                'value' => 'onesender',
                'description' => 'Provider WhatsApp yang aktif',
                'type' => 'select',
                'category' => 'notification'
            ]
        );

        // Enable Onesender
        DB::table('configurations')->updateOrInsert(
            ['key' => 'onesender_enabled'],
            [
                'key' => 'onesender_enabled',
                'value' => 'true',
                'description' => 'Aktifkan layanan Onesender',
                'type' => 'boolean',
                'category' => 'onesender'
            ]
        );

        // Disable WAHA (align to key used in code: waha_enabled)
        DB::table('configurations')->updateOrInsert(
            ['key' => 'waha_enabled'],
            [
                'key' => 'waha_enabled',
                'value' => 'false',
                'description' => 'Aktifkan integrasi WAHA',
                'type' => 'boolean',
                'category' => 'waha'
            ]
        );
    }

    public function down(): void
    {
        // Revert to WAHA as provider
        DB::table('configurations')->updateOrInsert(
            ['key' => 'whatsapp_provider'],
            [
                'key' => 'whatsapp_provider',
                'value' => 'waha',
                'description' => 'Provider WhatsApp yang aktif',
                'type' => 'select',
                'category' => 'notification'
            ]
        );

        // Disable Onesender
        DB::table('configurations')->updateOrInsert(
            ['key' => 'onesender_enabled'],
            [
                'key' => 'onesender_enabled',
                'value' => 'false',
                'description' => 'Aktifkan layanan Onesender',
                'type' => 'boolean',
                'category' => 'onesender'
            ]
        );

        // Enable WAHA
        DB::table('configurations')->updateOrInsert(
            ['key' => 'waha_enabled'],
            [
                'key' => 'waha_enabled',
                'value' => 'true',
                'description' => 'Aktifkan integrasi WAHA',
                'type' => 'boolean',
                'category' => 'waha'
            ]
        );
    }
};