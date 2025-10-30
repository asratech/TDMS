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
        Schema::table('vehicle_photos', function (Blueprint $table) {
            // Add vehicle_id column if not exists
            if (!Schema::hasColumn('vehicle_photos', 'vehicle_id')) {
                $table->foreignId('vehicle_id')->nullable()->after('id')->constrained('vehicles')->onDelete('cascade');
            }

            // Add other missing columns
            if (!Schema::hasColumn('vehicle_photos', 'description')) {
                $table->string('description')->nullable()->after('photo_type');
            }

            if (!Schema::hasColumn('vehicle_photos', 'sort_order')) {
                $table->integer('sort_order')->default(0)->after('description');
            }

            if (!Schema::hasColumn('vehicle_photos', 'is_primary')) {
                $table->boolean('is_primary')->default(false)->after('sort_order');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehicle_photos', function (Blueprint $table) {
            $table->dropForeign(['vehicle_id']);
            $table->dropColumn(['vehicle_id', 'description', 'sort_order', 'is_primary']);
        });
    }
};
