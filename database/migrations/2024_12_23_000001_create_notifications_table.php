<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            
            // Additional fields for enhanced functionality
            $table->string('priority', 20)->default('medium');
            $table->json('channels')->nullable(); // Track which channels were used
            $table->json('delivery_status')->nullable(); // Track delivery status per channel
            $table->timestamp('scheduled_at')->nullable(); // For scheduled notifications
            $table->string('group_id')->nullable(); // For grouping related notifications
            $table->json('metadata')->nullable(); // Additional data
            
            // Indexes for better performance
            $table->index(['type', 'read_at']);
            $table->index(['created_at', 'priority']);
            $table->index('scheduled_at');
            $table->index('group_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
}; 