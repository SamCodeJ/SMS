<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('class_id')->constrained('classes')->onDelete('cascade');
            $table->foreignId('subject_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('teacher_id')->constrained()->onDelete('cascade');
            $table->foreignId('academic_term_id')->constrained()->onDelete('cascade');
            $table->date('attendance_date');
            $table->enum('period_type', ['full_day', 'period', 'morning', 'afternoon'])->default('full_day');
            $table->integer('period_number')->nullable();
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->enum('status', ['present', 'absent', 'late', 'excused', 'sick', 'suspended'])->default('present');
            $table->text('notes')->nullable();
            $table->time('arrival_time')->nullable();
            $table->time('departure_time')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->foreignId('verified_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
            
            // Indexes for performance
            $table->index(['student_id', 'attendance_date']);
            $table->index(['class_id', 'attendance_date']);
            $table->index(['teacher_id', 'attendance_date']);
            $table->index(['academic_term_id', 'attendance_date']);
            $table->index(['attendance_date', 'status']);
            $table->index(['status']);
            
            // Unique constraint to prevent duplicate entries
            $table->unique(['student_id', 'attendance_date', 'period_type', 'period_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance');
    }
}; 