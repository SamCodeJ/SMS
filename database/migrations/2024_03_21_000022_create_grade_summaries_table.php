<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grade_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('subject_id')->constrained()->onDelete('cascade');
            $table->foreignId('academic_term_id')->constrained()->onDelete('cascade');
            $table->foreignId('grading_scale_id')->nullable()->constrained()->onDelete('set null');
            
            // Continuous Assessment
            $table->decimal('continuous_assessment_score', 5, 2)->nullable();
            $table->decimal('continuous_assessment_percentage', 5, 2)->nullable();
            $table->string('continuous_assessment_grade')->nullable();
            
            // Exam Scores
            $table->decimal('exam_score', 5, 2)->nullable();
            $table->decimal('exam_percentage', 5, 2)->nullable();
            $table->string('exam_grade')->nullable();
            
            // Final Calculated Results
            $table->decimal('total_score', 5, 2)->nullable();
            $table->decimal('final_percentage', 5, 2)->nullable();
            $table->string('final_grade')->nullable();
            $table->decimal('grade_points', 3, 2)->nullable();
            $table->string('status'); // Pass, Fail, Incomplete
            
            // Metadata
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->boolean('requires_fee_clearance')->default(true);
            $table->text('remarks')->nullable();
            $table->json('calculation_details')->nullable(); // Store how the grade was calculated
            
            $table->timestamps();
            
            $table->unique(['student_id', 'subject_id', 'academic_term_id']);
            $table->index(['academic_term_id', 'is_published']);
            $table->index(['student_id', 'academic_term_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grade_summaries');
    }
}; 