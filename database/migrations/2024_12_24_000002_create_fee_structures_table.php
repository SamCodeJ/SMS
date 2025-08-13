<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fee_structures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->onDelete('cascade');
            $table->foreignId('academic_term_id')->constrained()->onDelete('cascade');
            $table->foreignId('fee_type_id')->constrained()->onDelete('cascade');
            $table->foreignId('school_class_id')->nullable()->constrained('classes')->onDelete('cascade');
            $table->decimal('amount', 10, 2);
            $table->date('due_date');
            $table->boolean('allow_partial_payment')->default(true);
            $table->decimal('late_fee_rate', 5, 2)->default(0); // Percentage
            $table->integer('late_fee_grace_days')->default(0);
            $table->decimal('discount_rate', 5, 2)->default(0); // Early payment discount
            $table->integer('discount_days')->default(0); // Days before due date for discount
            $table->json('payment_schedule')->nullable(); // Installment schedule
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index(['school_id', 'academic_term_id']);
            $table->index(['fee_type_id']);
            $table->index(['school_class_id']);
            $table->index(['is_active']);
            $table->unique(['academic_term_id', 'fee_type_id', 'school_class_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fee_structures');
    }
}; 