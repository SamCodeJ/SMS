<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notification_settings', function (Blueprint $table) {
            // Add more granular notification preferences
            $table->boolean('email_grades')->default(true)->after('email_urgent_only');
            $table->boolean('email_fees')->default(true)->after('email_grades');
            $table->boolean('email_events')->default(true)->after('email_fees');
            $table->boolean('email_digest')->default(false)->after('email_events');
            
            $table->boolean('sms_grades')->default(false)->after('sms_urgent_only');
            $table->boolean('sms_fees')->default(true)->after('sms_grades');
            $table->boolean('sms_events')->default(false)->after('sms_fees');
            
            // Push notification preferences
            $table->boolean('push_grades')->default(true)->after('push_notifications');
            $table->boolean('push_fees')->default(true)->after('push_grades');
            $table->boolean('push_events')->default(true)->after('push_fees');
            $table->boolean('push_messages')->default(true)->after('push_events');
            
            // Digest settings
            $table->enum('digest_frequency', ['daily', 'weekly', 'never'])->default('never')->after('push_messages');
            $table->time('digest_time')->default('08:00')->after('digest_frequency');
            $table->enum('digest_day', ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'])->default('monday')->after('digest_time');
            
            // Auto-delete settings
            $table->boolean('auto_delete_read')->default(false)->after('digest_day');
            $table->integer('auto_delete_after_days')->default(30)->after('auto_delete_read');
            
            // Sound preferences
            $table->boolean('sound_enabled')->default(true)->after('auto_delete_after_days');
            $table->string('notification_sound')->default('default')->after('sound_enabled');
            
            // Advanced settings
            $table->json('priority_overrides')->nullable()->after('notification_sound'); // Custom priority settings
            $table->json('category_settings')->nullable()->after('priority_overrides'); // Per-category settings
            
            // Indexes for better performance
            $table->index(['email_digest', 'digest_frequency']);
            $table->index(['auto_delete_read', 'auto_delete_after_days']);
        });
    }

    public function down(): void
    {
        Schema::table('notification_settings', function (Blueprint $table) {
            $table->dropIndex(['email_digest', 'digest_frequency']);
            $table->dropIndex(['auto_delete_read', 'auto_delete_after_days']);
            
            $table->dropColumn([
                'email_grades',
                'email_fees',
                'email_events',
                'email_digest',
                'sms_grades',
                'sms_fees',
                'sms_events',
                'push_grades',
                'push_fees',
                'push_events',
                'push_messages',
                'digest_frequency',
                'digest_time',
                'digest_day',
                'auto_delete_read',
                'auto_delete_after_days',
                'sound_enabled',
                'notification_sound',
                'priority_overrides',
                'category_settings'
            ]);
        });
    }
}; 