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
        Schema::table('users', function (Blueprint $table) {
            // Only add new columns that don't already exist
            $table->timestamp('two_factor_enabled_at')->nullable()->after('two_factor_confirmed_at');
            $table->timestamp('last_used_recovery_code_at')->nullable()->after('two_factor_enabled_at');
            
            $table->index(['two_factor_enabled']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'two_factor_enabled_at',
                'last_used_recovery_code_at'
            ]);
            $table->dropIndex(['two_factor_enabled']);
        });
    }
};
