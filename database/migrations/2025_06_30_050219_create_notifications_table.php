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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('loan_request_id')->nullable()->constrained('loan_requests')->onDelete('cascade');
            $table->string('type'); // 'overdue_reminder', 'return_reminder', 'general'
            $table->string('title');
            $table->text('message');
            $table->json('data')->nullable(); // Additional data like days overdue, etc.
            $table->timestamp('read_at')->nullable();
            $table->boolean('is_sent')->default(false); // For tracking if notification was sent via WhatsApp/Email
            $table->enum('priority', ['low', 'medium', 'high', 'urgent'])->default('medium');
            $table->timestamp('scheduled_at')->nullable(); // For scheduled notifications
            $table->timestamps();

            $table->index(['user_id', 'read_at']);
            $table->index(['type', 'created_at']);
            $table->index(['scheduled_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
