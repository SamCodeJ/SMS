<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('privacy_policies', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->longText('content');
            $table->string('version')->unique();
            $table->enum('type', ['privacy_policy', 'terms_of_service', 'cookie_policy', 'data_processing']);
            $table->boolean('is_active')->default(false);
            $table->timestamp('effective_from');
            $table->timestamp('effective_until')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->text('summary')->nullable(); // Summary of changes
            $table->json('metadata')->nullable();
            $table->timestamps();
            
            $table->index(['type', 'is_active']);
            $table->index(['version']);
            $table->index(['effective_from']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('privacy_policies');
    }
}; 