<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('policy_acceptances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('privacy_policy_id')->constrained()->onDelete('cascade');
            $table->timestamp('accepted_at');
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->enum('acceptance_method', ['click', 'email', 'sms', 'phone', 'in_person']);
            $table->boolean('is_withdrawn')->default(false);
            $table->timestamp('withdrawn_at')->nullable();
            $table->text('withdrawal_reason')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            
            $table->unique(['user_id', 'privacy_policy_id']);
            $table->index(['user_id', 'accepted_at']);
            $table->index(['privacy_policy_id']);
            $table->index(['is_withdrawn']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('policy_acceptances');
    }
}; 