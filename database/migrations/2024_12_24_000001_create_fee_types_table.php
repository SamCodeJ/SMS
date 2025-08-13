<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fee_types', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->onDelete('cascade');
            $table->string('name'); // Tuition, Transport, Meals, Books, etc.
            $table->string('code')->unique(); // TUI, TRP, MEL, BOK, etc.
            $table->text('description')->nullable();
            $table->string('category'); // academic, transport, boarding, miscellaneous
            $table->boolean('is_mandatory')->default(true);
            $table->boolean('is_recurring')->default(true); // Recurring every term
            $table->decimal('default_amount', 10, 2)->nullable();
            $table->json('calculation_rules')->nullable(); // Complex calculation rules
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index(['school_id', 'category']);
            $table->index(['is_active']);
            $table->unique(['school_id', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fee_types');
    }
}; 