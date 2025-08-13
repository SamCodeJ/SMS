<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gdpr_consents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('consent_type'); // cookies, data_processing, marketing, etc.
            $table->text('consent_text'); // What they consented to
            $table->boolean('is_granted')->default(false);
            $table->timestamp('granted_at')->nullable();
            $table->timestamp('withdrawn_at')->nullable();
            $table->string('version')->default('1.0'); // Policy version
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->json('metadata')->nullable(); // Additional consent data
            $table->timestamps();
            
            $table->index(['user_id', 'consent_type']);
            $table->index(['consent_type', 'is_granted']);
            $table->index(['granted_at']);
            $table->index(['withdrawn_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gdpr_consents');
    }
}; 