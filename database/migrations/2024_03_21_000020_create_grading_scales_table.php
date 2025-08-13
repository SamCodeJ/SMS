<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grading_scales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->onDelete('cascade');
            $table->string('name'); // e.g., "Standard Scale", "Advanced Placement"
            $table->string('type')->default('percentage'); // percentage, points, letter
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            $table->json('scale_ranges'); // JSON structure for grade ranges
            $table->text('description')->nullable();
            $table->timestamps();
            
            $table->index(['school_id', 'is_default']);
            $table->index(['is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grading_scales');
    }
}; 