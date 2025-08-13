<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_receipts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_transaction_id')->constrained()->onDelete('cascade');
            $table->string('receipt_number')->unique();
            $table->json('receipt_data'); // Complete receipt information
            $table->string('file_path')->nullable(); // PDF file path
            $table->enum('status', ['draft', 'issued', 'cancelled'])->default('draft');
            $table->timestamp('issued_at')->nullable();
            $table->foreignId('issued_by')->constrained('users');
            $table->timestamps();
            
            $table->index(['payment_transaction_id']);
            $table->index(['receipt_number']);
            $table->index(['status']);
            $table->index(['issued_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_receipts');
    }
}; 