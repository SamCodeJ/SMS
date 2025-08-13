<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessment_types', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->onDelete('cascade');
            $table->string('name'); // e.g., "Quiz", "Midterm", "Final Exam"
            $table->string('code')->unique(); // e.g., "Q1", "MT", "FE"
            $table->text('description')->nullable();
            $table->decimal('default_weight', 3, 2)->default(1.00);
            $table->boolean('is_continuous_assessment')->default(false);
            $table->boolean('is_summative')->default(false);
            $table->boolean('requires_fee_clearance')->default(true);
            $table->string('category'); // 'formative', 'summative', 'diagnostic'
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index(['school_id', 'is_active']);
            $table->index(['category']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessment_types');
    }
}; 