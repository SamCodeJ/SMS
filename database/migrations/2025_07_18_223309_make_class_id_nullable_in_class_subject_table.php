<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('class_subject', function (Blueprint $table) {
            // Drop the existing foreign key constraint
            $table->dropForeign(['class_id']);
            
            // Modify the column to be nullable
            $table->unsignedBigInteger('class_id')->nullable()->change();
            
            // Recreate the foreign key constraint with nullable
            $table->foreign('class_id')->references('id')->on('classes')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('class_subject', function (Blueprint $table) {
            // Drop the nullable foreign key constraint
            $table->dropForeign(['class_id']);
            
            // Revert the column to be NOT NULL
            $table->unsignedBigInteger('class_id')->nullable(false)->change();
            
            // Recreate the original foreign key constraint
            $table->foreign('class_id')->references('id')->on('classes')->onDelete('cascade');
        });
    }
};
