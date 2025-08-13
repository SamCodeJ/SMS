<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->onDelete('cascade');
            $table->foreignId('academic_term_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('event_type', [
                'holiday',
                'academic_activity',
                'examination',
                'sports',
                'cultural',
                'meeting',
                'deadline',
                'workshop',
                'ceremony',
                'other'
            ]);
            $table->enum('priority', ['low', 'medium', 'high', 'urgent'])->default('medium');
            $table->date('start_date');
            $table->date('end_date');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->boolean('is_all_day')->default(false);
            $table->string('location')->nullable();
            $table->string('color_code', 7)->default('#3498db');
            $table->boolean('is_recurring')->default(false);
            $table->enum('recurrence_type', ['daily', 'weekly', 'monthly', 'yearly'])->nullable();
            $table->integer('recurrence_interval')->nullable(); // e.g., every 2 weeks
            $table->date('recurrence_end_date')->nullable();
            $table->json('recurrence_days')->nullable(); // for weekly: [1,3,5] for Mon,Wed,Fri
            $table->json('target_roles')->nullable(); // ['student', 'teacher', 'parent', 'admin']
            $table->json('target_classes')->nullable(); // specific class IDs
            $table->boolean('send_notifications')->default(true);
            $table->integer('notification_days_before')->default(1);
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('cascade');
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->json('attachments')->nullable(); // file paths
            $table->timestamps();
            
            // Indexes
            $table->index(['school_id', 'event_type']);
            $table->index(['start_date', 'end_date']);
            $table->index(['is_published', 'is_active']);
            $table->index(['academic_term_id']);
            $table->index(['priority']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_events');
    }
}; 