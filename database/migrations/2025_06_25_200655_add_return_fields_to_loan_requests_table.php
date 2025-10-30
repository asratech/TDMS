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
        Schema::table('loan_requests', function (Blueprint $table) {
            $table->timestamp('actual_return_date')->nullable()->after('return_date');
            $table->text('return_notes')->nullable()->after('actual_return_date');
            $table->enum('fuel_level', ['empty', 'quarter', 'half', 'three_quarter', 'full'])->nullable()->after('return_notes');
            $table->enum('vehicle_condition', ['excellent', 'good', 'fair', 'poor'])->nullable()->after('fuel_level');
            $table->text('damage_notes')->nullable()->after('vehicle_condition');
            $table->foreignId('returned_by')->nullable()->after('damage_notes')->constrained('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('loan_requests', function (Blueprint $table) {
            $table->dropForeign(['returned_by']);
            $table->dropColumn([
                'actual_return_date',
                'return_notes',
                'fuel_level',
                'vehicle_condition',
                'damage_notes',
                'returned_by'
            ]);
        });
    }
};
