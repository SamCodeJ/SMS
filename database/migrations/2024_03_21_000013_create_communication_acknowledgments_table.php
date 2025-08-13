<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('communication_acknowledgments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('communication_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamp('read_at')->nullable();
            $table->timestamp('acknowledged_at')->nullable();
            $table->text('response')->nullable();
            $table->timestamps();
            
            $table->unique(['communication_id', 'user_id']);
            $table->index(['read_at']);
            $table->index(['acknowledged_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('communication_acknowledgments');
    }
}; 