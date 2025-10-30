<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('notification_enabled')->default(true)->after('two_factor_expires_at');
            $table->boolean('notification_new_request')->default(true)->after('notification_enabled');
            $table->boolean('notification_approval_needed')->default(true)->after('notification_new_request');
            $table->boolean('notification_status_update')->default(true)->after('notification_approval_needed');
            $table->json('notification_settings')->nullable()->after('notification_status_update');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'notification_enabled',
                'notification_new_request',
                'notification_approval_needed',
                'notification_status_update',
                'notification_settings'
            ]);
        });
    }
};
