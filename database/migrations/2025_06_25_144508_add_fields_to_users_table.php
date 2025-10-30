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
            $table->string('employee_id', 20)->unique()->after('id');
            $table->string('phone', 20)->after('email');
            $table->enum('role', ['admin', 'holding', 'branch_manager', 'ga', 'user'])->default('user')->after('phone');
            $table->foreignId('branch_id')->nullable()->constrained('branches')->onDelete('set null')->after('role');
            $table->boolean('is_active')->default(true)->after('branch_id');
            $table->timestamp('phone_verified_at')->nullable()->after('email_verified_at');
            $table->string('two_factor_code', 6)->nullable()->after('phone_verified_at');
            $table->timestamp('two_factor_expires_at')->nullable()->after('two_factor_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'employee_id',
                'phone',
                'role',
                'branch_id',
                'is_active',
                'phone_verified_at',
                'two_factor_code',
                'two_factor_expires_at'
            ]);
        });
    }
};
