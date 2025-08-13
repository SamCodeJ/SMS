<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Add phone field if it doesn't exist (for SMS notifications)
            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone')->nullable()->after('email');
            }
            
            // Add mobile phone field as alternative
            if (!Schema::hasColumn('users', 'mobile_phone')) {
                $table->string('mobile_phone')->nullable()->after('phone');
            }
            
            // Add FCM token for push notifications
            $table->string('fcm_token')->nullable()->after('remember_token');
            
            // Add push token as alternative
            $table->string('push_token')->nullable()->after('fcm_token');
            
            // Add timezone for better notification timing
            $table->string('timezone')->default('UTC')->after('push_token');
            
            // Add last notification read timestamp
            $table->timestamp('last_notification_read_at')->nullable()->after('timezone');
            
            // Indexes for better performance
            $table->index('fcm_token');
            $table->index('phone');
            $table->index('last_notification_read_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['fcm_token']);
            $table->dropIndex(['phone']);
            $table->dropIndex(['last_notification_read_at']);
            
            $table->dropColumn([
                'fcm_token',
                'push_token',
                'timezone',
                'last_notification_read_at'
            ]);
            
            // Only drop phone columns if they were added by this migration
            if (Schema::hasColumn('users', 'mobile_phone')) {
                $table->dropColumn('mobile_phone');
            }
        });
    }
}; 