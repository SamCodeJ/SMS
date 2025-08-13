<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calendar_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->onDelete('cascade');
            $table->enum('notifiable_type', ['academic_event', 'examination_schedule', 'timetable', 'term']);
            $table->unsignedBigInteger('notifiable_id');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('message');
            $table->enum('notification_type', [
                'reminder',
                'schedule_change',
                'cancellation',
                'new_event',
                'deadline_approaching',
                'exam_reminder',
                'term_start',
                'term_end',
                'holiday_reminder'
            ]);
            $table->enum('delivery_method', ['in_app', 'email', 'sms', 'push'])->default('in_app');
            $table->datetime('scheduled_at');
            $table->datetime('sent_at')->nullable();
            $table->enum('status', ['pending', 'sent', 'failed', 'cancelled'])->default('pending');
            $table->text('failure_reason')->nullable();
            $table->boolean('is_read')->default(false);
            $table->datetime('read_at')->nullable();
            $table->json('metadata')->nullable(); // extra data like retry count, etc.
            $table->enum('priority', ['low', 'medium', 'high', 'urgent'])->default('medium');
            $table->timestamps();
            
            // Indexes
            $table->index(['notifiable_type', 'notifiable_id']);
            $table->index(['user_id', 'is_read']);
            $table->index(['scheduled_at', 'status']);
            $table->index(['school_id', 'notification_type']);
            $table->index(['delivery_method', 'status']);
            $table->index(['priority']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calendar_notifications');
    }
}; 