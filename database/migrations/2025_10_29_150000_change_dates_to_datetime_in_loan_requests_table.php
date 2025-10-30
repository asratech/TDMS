<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Change loan_date and return_date from DATE to DATETIME
        // Using raw SQL to avoid dependency on doctrine/dbal for column change
        DB::statement('ALTER TABLE loan_requests MODIFY loan_date DATETIME NOT NULL');
        DB::statement('ALTER TABLE loan_requests MODIFY return_date DATETIME NOT NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to DATE
        DB::statement('ALTER TABLE loan_requests MODIFY loan_date DATE NOT NULL');
        DB::statement('ALTER TABLE loan_requests MODIFY return_date DATE NOT NULL');
    }
};