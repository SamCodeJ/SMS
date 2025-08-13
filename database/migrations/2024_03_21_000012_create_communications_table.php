<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('communications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sender_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('school_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('message');
            $table->enum('type', ['announcement', 'notice', 'message', 'alert', 'reminder'])->default('message');
            $table->enum('priority', ['low', 'normal', 'high', 'urgent'])->default('normal');
            $table->enum('target_audience', ['all', 'students', 'teachers', 'parents', 'staff', 'specific_class', 'specific_users'])->default('all');
            $table->json('target_classes')->nullable(); // Array of class IDs
            $table->json('target_users')->nullable(); // Array of user IDs
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->date('expires_at')->nullable();
            $table->json('attachments')->nullable(); // File paths/URLs
            $table->boolean('requires_acknowledgment')->default(false);
            $table->timestamps();
            
            $table->index(['school_id', 'type']);
            $table->index(['target_audience']);
            $table->index(['is_published', 'published_at']);
            $table->index(['expires_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('communications');
    }
}; 