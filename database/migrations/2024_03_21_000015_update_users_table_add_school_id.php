<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Add role_id if it doesn't exist (for compatibility with default Laravel users table)
            if (!Schema::hasColumn('users', 'role_id')) {
                $table->foreignId('role_id')->after('password')->constrained('roles');
            }
            
            // Add additional fields if they don't exist
            if (!Schema::hasColumn('users', 'phone_number')) {
                $table->string('phone_number')->nullable()->after('role_id');
            }
            
            if (!Schema::hasColumn('users', 'address')) {
                $table->string('address')->nullable()->after('phone_number');
            }
            
            // Add school_id
            $table->foreignId('school_id')->nullable()->after('address')->constrained()->onDelete('cascade');
            $table->index(['school_id', 'role_id']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['school_id']);
            $table->dropIndex(['school_id', 'role_id']);
            $table->dropColumn(['school_id', 'address', 'phone_number']);
            
            // Only drop role_id if it was added by this migration
            // (Be careful not to drop it if it was part of the original schema)
        });
    }
}; 