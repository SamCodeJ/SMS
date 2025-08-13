<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->onDelete('cascade');
            $table->string('name'); // e.g., "Mathematics", "English Literature"
            $table->string('code')->nullable(); // e.g., "MATH101"
            $table->text('description')->nullable();
            $table->integer('credit_hours')->default(1);
            $table->enum('type', ['core', 'elective', 'extra_curricular'])->default('core');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
            
            $table->index(['school_id', 'type']);
            $table->index(['status']);
            $table->unique(['school_id', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subjects');
    }
}; 