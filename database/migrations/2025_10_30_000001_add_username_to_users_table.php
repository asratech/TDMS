<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Add username column temporarily nullable for backfill
            $table->string('username')->nullable()->unique()->after('name');
        });

        // Backfill existing users: prefer employee_id, else use email local-part lowercased
        DB::statement("UPDATE users SET username = COALESCE(employee_id, LOWER(SUBSTRING_INDEX(email,'@',1))) WHERE username IS NULL");

        // Make username NOT NULL
        DB::statement('ALTER TABLE users MODIFY username VARCHAR(255) NOT NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn('username');
        });
    }
};