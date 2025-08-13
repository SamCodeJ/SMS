<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            // Add new foreign key relationships
            $table->foreignId('class_id')->nullable()->after('admission_number')->constrained()->onDelete('set null');
            $table->foreignId('current_academic_term_id')->nullable()->after('class_id')->constrained('academic_terms')->onDelete('set null');
            
            // Add additional student information
            $table->string('blood_group')->nullable()->after('date_of_birth');
            $table->text('medical_conditions')->nullable()->after('blood_group');
            $table->string('emergency_contact')->nullable()->after('parent_id');
            $table->enum('status', ['active', 'inactive', 'transferred', 'graduated'])->default('active')->after('emergency_contact');
            $table->date('enrollment_date')->nullable()->after('status');
            
            // Add indexes
            $table->index(['class_id', 'status']);
            $table->index(['current_academic_term_id']);
            $table->index(['enrollment_date']);
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropForeign(['class_id']);
            $table->dropForeign(['current_academic_term_id']);
            $table->dropIndex(['class_id', 'status']);
            $table->dropIndex(['current_academic_term_id']);
            $table->dropIndex(['enrollment_date']);
            $table->dropColumn([
                'class_id', 
                'current_academic_term_id', 
                'blood_group', 
                'medical_conditions', 
                'emergency_contact', 
                'status', 
                'enrollment_date'
            ]);
        });
    }
}; 