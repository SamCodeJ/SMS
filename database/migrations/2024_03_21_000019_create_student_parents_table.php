<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_parents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('parent_id')->constrained('users')->onDelete('cascade');
            $table->enum('relationship', ['father', 'mother', 'guardian', 'other'])->default('father');
            $table->boolean('is_primary_contact')->default(false);
            $table->boolean('can_pick_up')->default(true);
            $table->boolean('receives_notifications')->default(true);
            $table->boolean('financial_responsibility')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->unique(['student_id', 'parent_id']);
            $table->index(['parent_id']);
            $table->index(['is_primary_contact']);
            $table->index(['financial_responsibility']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_parents');
    }
}; 