<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fee_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('fee_structure_id')->constrained()->onDelete('cascade');
            $table->decimal('custom_amount', 10, 2)->nullable(); // Override structure amount
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('waiver_amount', 10, 2)->default(0);
            $table->text('discount_reason')->nullable();
            $table->text('waiver_reason')->nullable();
            $table->date('custom_due_date')->nullable(); // Override structure due date
            $table->enum('status', ['active', 'waived', 'cancelled'])->default('active');
            $table->foreignId('assigned_by')->constrained('users');
            $table->timestamps();
            
            $table->index(['student_id']);
            $table->index(['fee_structure_id']);
            $table->index(['status']);
            $table->unique(['student_id', 'fee_structure_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fee_assignments');
    }
}; 