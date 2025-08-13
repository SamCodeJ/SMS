<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financial_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->onDelete('cascade');
            $table->foreignId('student_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('fee_payment_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('transaction_type'); // income, expense, refund, adjustment
            $table->string('category'); // tuition, transport, meals, books, maintenance, etc.
            $table->decimal('amount', 10, 2);
            $table->string('reference_number')->unique();
            $table->text('description');
            $table->date('transaction_date');
            $table->string('payment_method')->nullable();
            $table->string('bank_details')->nullable();
            $table->enum('status', ['pending', 'completed', 'cancelled', 'refunded'])->default('completed');
            $table->foreignId('recorded_by')->constrained('users');
            $table->json('metadata')->nullable(); // Additional transaction details
            $table->timestamps();
            
            $table->index(['school_id', 'transaction_type']);
            $table->index(['student_id', 'transaction_date']);
            $table->index(['category']);
            $table->index(['transaction_date']);
            $table->index(['status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_records');
    }
}; 