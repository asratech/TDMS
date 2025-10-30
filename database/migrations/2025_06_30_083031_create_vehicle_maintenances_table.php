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
        Schema::create('vehicle_maintenances', function (Blueprint $table) {
            $table->id();
            $table->string('maintenance_number')->unique();
            $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // User yang membuat maintenance
            $table->foreignId('branch_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['scheduled', 'emergency', 'repair', 'inspection'])->default('scheduled');
            $table->string('title');
            $table->text('description');
            $table->text('problem_description')->nullable();
            $table->decimal('cost_estimate', 15, 2)->nullable();
            $table->decimal('actual_cost', 15, 2)->nullable();
            $table->string('vendor_name')->nullable();
            $table->string('vendor_contact')->nullable();
            $table->date('scheduled_date');
            $table->date('start_date')->nullable();
            $table->date('completion_date')->nullable();
            $table->integer('current_km')->nullable();
            $table->enum('status', ['scheduled', 'in_progress', 'completed', 'cancelled'])->default('scheduled');
            $table->enum('priority', ['low', 'medium', 'high', 'urgent'])->default('medium');
            $table->json('checklist')->nullable(); // Checklist items
            $table->json('parts_used')->nullable(); // Parts yang digunakan
            $table->json('photos')->nullable(); // Photos before/after
            $table->text('notes')->nullable();
            $table->text('completion_notes')->nullable();
            $table->foreignId('completed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('completed_at')->nullable();
            $table->boolean('is_warranty')->default(false);
            $table->date('warranty_until')->nullable();
            $table->timestamps();

            $table->index(['vehicle_id', 'status']);
            $table->index(['scheduled_date']);
            $table->index(['status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_maintenances');
    }
};
