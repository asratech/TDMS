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
        Schema::table('configurations', function (Blueprint $table) {
            // Make value column nullable to handle empty configurations
            $table->text('value')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('configurations', function (Blueprint $table) {
            // Revert back to NOT NULL (but first update any null values to empty string)
            \DB::table('configurations')->whereNull('value')->update(['value' => '']);
            $table->text('value')->nullable(false)->change();
        });
    }
};
