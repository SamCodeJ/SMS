<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fee_payment_id')->constrained()->onDelete('cascade');
            $table->string('transaction_reference')->unique();
            $table->decimal('amount', 10, 2);
            $table->string('payment_method'); // cash, bank_transfer, card, mobile_money, online
            $table->string('payment_gateway')->nullable(); // stripe, paypal, flutterwave, etc.
            $table->string('gateway_transaction_id')->nullable();
            $table->enum('status', ['pending', 'processing', 'completed', 'failed', 'cancelled', 'refunded'])->default('pending');
            $table->json('gateway_response')->nullable();
            $table->text('failure_reason')->nullable();
            $table->timestamp('initiated_at');
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('failed_at')->nullable();
            $table->json('metadata')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users');
            $table->timestamps();
            
            $table->index(['fee_payment_id']);
            $table->index(['status']);
            $table->index(['payment_method']);
            $table->index(['payment_gateway']);
            $table->index(['initiated_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_transactions');
    }
}; 