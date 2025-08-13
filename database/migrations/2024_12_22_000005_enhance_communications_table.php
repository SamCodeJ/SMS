<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('communications', function (Blueprint $table) {
            $table->boolean('send_email')->default(true)->after('requires_acknowledgment');
            $table->boolean('send_sms')->default(false)->after('send_email');
            $table->timestamp('scheduled_at')->nullable()->after('send_sms');
            $table->boolean('is_encrypted')->default(false)->after('scheduled_at');
            $table->text('encrypted_message')->nullable()->after('is_encrypted');
            $table->json('delivery_status')->nullable()->after('encrypted_message'); // Track delivery status
            $table->foreignId('conversation_id')->nullable()->constrained()->onDelete('set null')->after('delivery_status');
        });
    }

    public function down(): void
    {
        Schema::table('communications', function (Blueprint $table) {
            $table->dropColumn([
                'send_email',
                'send_sms', 
                'scheduled_at',
                'is_encrypted',
                'encrypted_message',
                'delivery_status',
                'conversation_id'
            ]);
        });
    }
}; 