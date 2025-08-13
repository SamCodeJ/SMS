<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->onDelete('cascade');
            $table->string('name'); // e.g., "Grade 10", "Class 5A"
            $table->string('section')->nullable(); // e.g., "A", "B", "Science"
            $table->integer('grade_level'); // Numeric level for sorting
            $table->integer('capacity')->default(30);
            $table->foreignId('class_teacher_id')->nullable()->constrained('teachers')->onDelete('set null');
            $table->string('room_number')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->text('description')->nullable();
            $table->timestamps();
            
            $table->index(['school_id', 'grade_level']);
            $table->index(['status']);
            $table->unique(['school_id', 'name', 'section']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
}; 