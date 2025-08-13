<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->boolean('email_messages')->default(true);
            $table->boolean('email_announcements')->default(true);
            $table->boolean('email_urgent_only')->default(false);
            $table->boolean('sms_messages')->default(false);
            $table->boolean('sms_announcements')->default(false);
            $table->boolean('sms_urgent_only')->default(true);
            $table->boolean('push_notifications')->default(true);
            $table->json('quiet_hours')->nullable(); // {start: "22:00", end: "07:00"}
            $table->json('blocked_users')->nullable(); // Array of user IDs
            $table->timestamps();
            
            $table->unique('user_id');
            $table->index(['email_messages']);
            $table->index(['sms_messages']);
            $table->index(['push_notifications']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_settings');
    }
}; 