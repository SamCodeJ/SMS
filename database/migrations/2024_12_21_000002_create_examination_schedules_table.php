<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('examination_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->onDelete('cascade');
            $table->foreignId('academic_term_id')->constrained()->onDelete('cascade');
            $table->string('examination_name'); // e.g., "First Term Exam", "Mid-term Test"
            $table->enum('examination_type', [
                'continuous_assessment',
                'mid_term',
                'final_exam',
                'quiz',
                'practical',
                'oral',
                'project_presentation',
                'mock_exam'
            ]);
            $table->foreignId('class_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('subject_id')->constrained()->onDelete('cascade');
            $table->foreignId('teacher_id')->constrained()->onDelete('cascade');
            $table->date('exam_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->integer('duration_minutes'); // calculated or manual
            $table->string('room_number')->nullable();
            $table->integer('max_students')->nullable();
            $table->json('student_list')->nullable(); // specific student IDs if not all class
            $table->json('invigilators')->nullable(); // teacher IDs
            $table->text('instructions')->nullable();
            $table->json('materials_allowed')->nullable(); // ['calculator', 'textbook', 'notes']
            $table->json('materials_prohibited')->nullable();
            $table->enum('status', ['scheduled', 'ongoing', 'completed', 'cancelled', 'postponed'])->default('scheduled');
            $table->integer('total_marks')->nullable();
            $table->integer('passing_marks')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->boolean('send_notifications')->default(true);
            $table->integer('notification_days_before')->default(7);
            $table->text('special_requirements')->nullable();
            $table->string('color_code', 7)->default('#e74c3c');
            $table->boolean('is_active')->default(true);
            $table->json('seating_arrangement')->nullable(); // room layout info
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('cascade');
            $table->timestamps();
            
            // Indexes
            $table->index(['school_id', 'academic_term_id']);
            $table->index(['exam_date', 'start_time']);
            $table->index(['examination_type', 'status']);
            $table->index(['class_id', 'subject_id']);
            $table->index(['teacher_id']);
            $table->index(['is_published', 'is_active']);
            
            // Ensure no scheduling conflicts
            $table->unique(['exam_date', 'start_time', 'room_number', 'academic_term_id'], 'no_room_conflicts');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('examination_schedules');
    }
}; 