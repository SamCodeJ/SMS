<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('subject_id')->constrained()->onDelete('cascade');
            $table->foreignId('academic_term_id')->constrained()->onDelete('cascade');
            $table->foreignId('teacher_id')->constrained()->onDelete('cascade');
            $table->string('assessment_type'); // e.g., "midterm", "final", "assignment", "quiz"
            $table->decimal('score', 5, 2); // e.g., 85.50
            $table->decimal('max_score', 5, 2); // e.g., 100.00
            $table->decimal('percentage', 5, 2)->nullable(); // Auto-calculated
            $table->string('grade')->nullable(); // e.g., "A", "B+", "C"
            $table->decimal('grade_points', 3, 2)->nullable(); // e.g., 4.00
            $table->text('remarks')->nullable();
            $table->date('assessment_date');
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->boolean('requires_fee_clearance')->default(true);
            $table->json('assessment_criteria')->nullable(); // For detailed rubrics
            $table->decimal('weight', 3, 2)->default(1.00); // Assessment weight for final calculation
            $table->timestamps();
            
            $table->index(['student_id', 'academic_term_id']);
            $table->index(['subject_id', 'academic_term_id']);
            $table->index(['assessment_type']);
            $table->index(['is_published']);
            $table->index(['requires_fee_clearance']);
            $table->index(['teacher_id', 'subject_id']);
            
            // Create a virtual column that checks fee payment status
            // This will be used in queries to restrict access to results
            $table->index(['student_id', 'academic_term_id', 'is_published']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
}; 