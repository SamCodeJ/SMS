<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->onDelete('cascade');
            $table->string('title')->nullable();
            $table->enum('type', ['direct', 'group', 'parent_teacher', 'class_discussion'])->default('direct');
            $table->json('participants'); // Array of user IDs
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->boolean('is_encrypted')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_message_at')->nullable();
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();
            
            $table->index(['school_id', 'type']);
            $table->index(['created_by']);
            $table->index(['last_message_at']);
            $table->index(['is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conversations');
    }
};
