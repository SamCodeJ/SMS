<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('timetables', function (Blueprint $table) {
            // Add period number if not exists
            if (!Schema::hasColumn('timetables', 'period_number')) {
                $table->integer('period_number')->default(1)->after('end_time');
            }
            
            // Add versioning and control
            $table->string('version')->default('1.0')->after('notes');
            $table->boolean('is_published')->default(false)->after('is_active');
            $table->timestamp('published_at')->nullable()->after('is_published');
            $table->foreignId('created_by')->nullable()->constrained('users')->after('published_at');
            $table->foreignId('updated_by')->nullable()->constrained('users')->after('created_by');
            
            // Add color coding for visual display
            $table->string('color_code', 7)->default('#3498db')->after('updated_by');
            
            // Add recurring schedule support
            $table->boolean('recurring')->default(true)->after('color_code');
            
            // Add room capacity and features
            $table->integer('room_capacity')->nullable()->after('room_number');
            $table->json('room_features')->nullable()->after('room_capacity');
            
            // Add break periods support
            $table->boolean('is_break')->default(false)->after('room_features');
            
            // Update indexes
            $table->index(['is_published', 'is_active']);
            $table->index(['version']);
        });
    }

    public function down(): void
    {
        Schema::table('timetables', function (Blueprint $table) {
            $table->dropColumn([
                'period_number',
                'version',
                'is_published',
                'published_at',
                'created_by',
                'updated_by',
                'color_code',
                'recurring',
                'room_capacity',
                'room_features',
                'is_break'
            ]);
        });
    }
}; 