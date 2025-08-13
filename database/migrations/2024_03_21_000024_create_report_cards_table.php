<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('academic_term_id')->constrained()->onDelete('cascade');
            $table->foreignId('generated_by')->constrained('users')->onDelete('cascade');
            $table->string('template_version', 50)->default('v1.0');
            
            // Academic Performance Summary
            $table->decimal('overall_average', 5, 2)->nullable();
            $table->string('overall_grade', 5)->nullable();
            $table->decimal('overall_gpa', 3, 2)->nullable();
            $table->integer('class_position')->nullable();
            $table->integer('total_students')->nullable();
            $table->decimal('class_average', 5, 2)->nullable();
            
            // Attendance Information
            $table->integer('days_present')->nullable();
            $table->integer('days_absent')->nullable();
            $table->integer('total_school_days')->nullable();
            $table->decimal('attendance_percentage', 5, 2)->nullable();
            
            // Conduct and Behavior
            $table->decimal('overall_conduct', 3, 1)->nullable(); // Out of 5.0
            $table->decimal('overall_effort', 3, 1)->nullable(); // Out of 5.0
            $table->text('achievements')->nullable();
            $table->text('areas_for_improvement')->nullable();
            
            // Fee Status
            $table->boolean('fees_cleared')->default(false);
            $table->decimal('outstanding_fees', 10, 2)->default(0);
            
            // Report Card Status
            $table->enum('status', ['draft', 'reviewed', 'approved', 'distributed'])->default('draft');
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->string('pdf_path')->nullable();
            
            // Approval Workflow
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('approved_at')->nullable();
            $table->text('review_notes')->nullable();
            
            // Next Term Information
            $table->date('next_term_begins')->nullable();
            $table->text('next_term_subjects')->nullable();
            
            $table->timestamps();
            
            $table->unique(['student_id', 'academic_term_id'], 'unique_student_term_report');
            $table->index(['academic_term_id', 'status']);
            $table->index(['class_position']);
            $table->index(['is_published', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_cards');
    }
}; 