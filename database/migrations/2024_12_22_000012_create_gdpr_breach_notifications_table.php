<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gdpr_breach_notifications', function (Blueprint $table) {
            $table->id();
            $table->string('incident_id')->unique();
            $table->string('title');
            $table->text('description');
            $table->enum('severity', ['low', 'medium', 'high', 'critical'])->default('medium');
            $table->enum('breach_type', ['confidentiality', 'integrity', 'availability', 'combined']);
            $table->json('affected_data_types'); // Types of data affected
            $table->integer('estimated_affected_users')->default(0);
            $table->timestamp('detected_at');
            $table->timestamp('occurred_at')->nullable();
            $table->timestamp('contained_at')->nullable();
            $table->enum('status', ['detected', 'investigating', 'contained', 'resolved', 'reported'])->default('detected');
            $table->text('root_cause')->nullable();
            $table->text('impact_assessment')->nullable();
            $table->text('mitigation_measures')->nullable();
            $table->boolean('requires_dpa_notification')->default(false);
            $table->timestamp('dpa_notified_at')->nullable();
            $table->boolean('requires_user_notification')->default(false);
            $table->timestamp('users_notified_at')->nullable();
            $table->foreignId('reported_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('investigating_officer')->nullable()->constrained('users')->onDelete('set null');
            $table->text('lessons_learned')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            
            $table->index(['incident_id']);
            $table->index(['severity', 'status']);
            $table->index(['detected_at']);
            $table->index(['requires_dpa_notification']);
            $table->index(['requires_user_notification']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gdpr_breach_notifications');
    }
}; 