<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Populate role_user table with existing user-role relationships
        // Use datetime('now') for SQLite compatibility
        DB::statement("
            INSERT INTO role_user (user_id, role_id, created_at, updated_at)
            SELECT 
                users.id as user_id,
                users.role_id as role_id,
                datetime('now') as created_at,
                datetime('now') as updated_at
            FROM users 
            WHERE users.role_id IS NOT NULL 
            AND NOT EXISTS (
                SELECT 1 FROM role_user 
                WHERE role_user.user_id = users.id 
                AND role_user.role_id = users.role_id
            )
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Clear the role_user table (but keep the table structure)
        DB::table('role_user')->truncate();
    }
};
