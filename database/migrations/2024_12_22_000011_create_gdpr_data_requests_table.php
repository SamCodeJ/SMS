<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gdpr_data_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('requested_by')->nullable()->constrained('users')->onDelete('set null');
            $table->enum('request_type', ['access', 'rectification', 'erasure', 'restrict', 'portability', 'object']);
            $table->text('description')->nullable();
            $table->enum('status', ['pending', 'processing', 'completed', 'rejected', 'cancelled'])->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->json('requested_data_types')->nullable(); // What data types requested
            $table->timestamp('requested_at');
            $table->timestamp('due_date')->nullable(); // 30 days from request
            $table->timestamp('processed_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->string('export_file_path')->nullable(); // For data portability
            $table->text('processing_notes')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->boolean('is_verified')->default(false); // Identity verification
            $table->timestamp('verified_at')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            
            $table->index(['user_id', 'request_type']);
            $table->index(['status']);
            $table->index(['requested_at']);
            $table->index(['due_date']);
            $table->index(['is_verified']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gdpr_data_requests');
    }
}; 