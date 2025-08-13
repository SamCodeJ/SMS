<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('disaster_recovery_logs', function (Blueprint $table) {
            $table->id();
            $table->string('incident_id')->unique();
            $table->enum('type', ['test', 'actual_recovery', 'maintenance', 'failover']);
            $table->enum('severity', ['low', 'medium', 'high', 'critical'])->default('medium');
            $table->string('title');
            $table->text('description');
            $table->enum('status', ['initiated', 'in_progress', 'completed', 'failed', 'cancelled'])->default('initiated');
            $table->timestamp('started_at');
            $table->timestamp('completed_at')->nullable();
            $table->integer('duration_seconds')->nullable();
            $table->enum('recovery_type', ['full_restore', 'partial_restore', 'failover', 'rollback']);
            $table->string('backup_source')->nullable(); // Which backup was used
            $table->json('affected_systems')->nullable(); // Systems involved
            $table->json('recovery_steps')->nullable(); // Steps taken
            $table->text('success_criteria')->nullable();
            $table->boolean('is_successful')->nullable();
            $table->text('failure_reason')->nullable();
            $table->text('lessons_learned')->nullable();
            $table->foreignId('initiated_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('completed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->json('metrics')->nullable(); // RTO, RPO measurements
            $table->json('metadata')->nullable();
            $table->timestamps();
            
            $table->index(['incident_id']);
            $table->index(['type', 'status']);
            $table->index(['severity']);
            $table->index(['started_at']);
            $table->index(['is_successful']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('disaster_recovery_logs');
    }
}; 