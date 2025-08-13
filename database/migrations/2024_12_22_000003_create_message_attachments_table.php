<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('message_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('message_id')->constrained()->onDelete('cascade');
            $table->string('original_filename');
            $table->string('stored_filename');
            $table->string('file_path');
            $table->bigInteger('file_size');
            $table->string('mime_type');
            $table->string('file_hash'); // For duplicate detection (removed ->index())
            $table->boolean('is_encrypted')->default(false);
            $table->text('encryption_key')->nullable();
            $table->integer('download_count')->default(0);
            $table->string('content_hash')->nullable();
            $table->timestamps();
            
            $table->index(['message_id']);
            $table->index(['file_hash']);
            $table->index(['mime_type']);
            $table->index(['is_encrypted']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('message_attachments');
    }
}; 