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
            // Drop the existing unique constraint
            $table->dropUnique(['class_id', 'subject_id']);
            
            // Add a new unique constraint that includes teacher_id
            // This ensures a teacher can only be assigned to a subject once per class
            $table->unique(['class_id', 'subject_id', 'teacher_id'], 'unique_class_subject_teacher');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('class_subject', function (Blueprint $table) {
            // Drop the new unique constraint
            $table->dropUnique('unique_class_subject_teacher');
            
            // Restore the original unique constraint
            $table->unique(['class_id', 'subject_id']);
        });
    }
};
