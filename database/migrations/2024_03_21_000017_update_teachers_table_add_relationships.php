<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            // Add new relationships
            $table->foreignId('school_id')->nullable()->after('user_id')->constrained()->onDelete('cascade');
            
            // Add additional teacher information
            $table->decimal('salary', 10, 2)->nullable()->after('joining_date');
            $table->enum('employment_status', ['full_time', 'part_time', 'contract', 'substitute'])->default('full_time')->after('salary');
            $table->enum('status', ['active', 'inactive', 'on_leave', 'terminated'])->default('active')->after('employment_status');
            $table->text('certifications')->nullable()->after('status');
            $table->text('specializations')->nullable()->after('certifications');
            $table->string('department')->nullable()->after('specializations');
            
            // Add indexes
            $table->index(['school_id', 'status']);
            $table->index(['employment_status']);
            $table->index(['department']);
        });
    }

    public function down(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->dropForeign(['school_id']);
            $table->dropIndex(['school_id', 'status']);
            $table->dropIndex(['employment_status']);
            $table->dropIndex(['department']);
            $table->dropColumn([
                'school_id',
                'salary',
                'employment_status',
                'status',
                'certifications',
                'specializations',
                'department'
            ]);
        });
    }
}; 