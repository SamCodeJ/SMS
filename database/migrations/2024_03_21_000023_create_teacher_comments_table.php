<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teacher_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('teacher_id')->constrained()->onDelete('cascade');
            $table->foreignId('academic_term_id')->constrained()->onDelete('cascade');
            $table->foreignId('subject_id')->nullable()->constrained()->onDelete('cascade');
            $table->enum('comment_type', ['subject', 'class_teacher', 'head_teacher', 'general']);
            $table->text('comment');
            $table->text('recommendation')->nullable();
            $table->decimal('conduct_grade', 3, 1)->nullable(); // Out of 5.0
            $table->decimal('effort_grade', 3, 1)->nullable(); // Out of 5.0
            $table->enum('attendance_rating', ['excellent', 'good', 'satisfactory', 'needs_improvement'])->nullable();
            $table->boolean('approved')->default(false);
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
            
            $table->unique(['student_id', 'teacher_id', 'academic_term_id', 'subject_id', 'comment_type'], 'unique_teacher_comment');
            $table->index(['student_id', 'academic_term_id']);
            $table->index(['teacher_id', 'academic_term_id']);
            $table->index(['comment_type', 'approved']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teacher_comments');
    }
}; 