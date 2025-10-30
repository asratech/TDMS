<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Modify the enum to include new photo types
        DB::statement("ALTER TABLE vehicle_photos MODIFY COLUMN photo_type ENUM('front', 'left', 'right', 'back', 'speedometer', 'interior', 'dashboard', 'damage')");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to original enum values
        DB::statement("ALTER TABLE vehicle_photos MODIFY COLUMN photo_type ENUM('front', 'left', 'right', 'back', 'speedometer')");
    }
};
