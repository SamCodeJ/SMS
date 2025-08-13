<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Report templates table
        Schema::create('report_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('category'); // academic, financial, administrative, attendance
            $table->string('type'); // standard, custom, system
            $table->json('fields_config'); // Available fields configuration
            $table->json('layout_config'); // Layout and styling configuration
            $table->json('query_config'); // Base query configuration
            $table->json('permissions'); // Who can use this template
            $table->boolean('is_system_template')->default(false);
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });

        // Custom reports table
        Schema::create('custom_reports', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('category');
            $table->foreignId('template_id')->nullable()->constrained('report_templates');
            $table->foreignId('created_by')->constrained('users');
            $table->json('query_builder'); // Custom query configuration
            $table->json('fields_selection'); // Selected fields and order
            $table->json('filters'); // Applied filters
            $table->json('grouping'); // Grouping configuration
            $table->json('sorting'); // Sorting configuration
            $table->json('formatting'); // Formatting options
            $table->json('layout'); // Layout configuration
            $table->json('permissions'); // Access permissions
            $table->boolean('is_public')->default(false);
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });

        // Report schedules table
        Schema::create('report_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('report_id')->constrained('custom_reports');
            $table->foreignId('created_by')->constrained('users');
            $table->string('frequency'); // daily, weekly, monthly, quarterly, yearly
            $table->json('schedule_config'); // Cron-like configuration
            $table->json('recipients'); // Email recipients
            $table->json('export_formats'); // PDF, Excel, CSV
            $table->json('filters_override')->nullable(); // Override report filters
            $table->boolean('is_active')->default(true);
            $table->timestamp('next_run_at')->nullable();
            $table->timestamp('last_run_at')->nullable();
            $table->timestamps();
        });

        // Report executions table
        Schema::create('report_executions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained('custom_reports');
            $table->foreignId('schedule_id')->nullable()->constrained('report_schedules');
            $table->foreignId('executed_by')->constrained('users');
            $table->string('status'); // pending, running, completed, failed
            $table->json('parameters'); // Execution parameters
            $table->string('export_format'); // PDF, Excel, CSV
            $table->text('file_path')->nullable();
            $table->integer('record_count')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamps();
        });

        // Report shares table
        Schema::create('report_shares', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained('custom_reports');
            $table->foreignId('shared_by')->constrained('users');
            $table->foreignId('shared_with')->constrained('users');
            $table->string('permission_level'); // view, edit, execute
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Report comments table
        Schema::create('report_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained('custom_reports');
            $table->foreignId('user_id')->constrained('users');
            $table->text('comment');
            $table->json('metadata')->nullable(); // Additional metadata
            $table->timestamps();
        });

        // Report bookmarks table
        Schema::create('report_bookmarks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained('custom_reports');
            $table->foreignId('user_id')->constrained('users');
            $table->string('name')->nullable();
            $table->timestamps();
            
            $table->unique(['report_id', 'user_id']);
        });

        // Data sources table
        Schema::create('data_sources', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('type'); // table, view, query, api
            $table->string('source_identifier'); // table name, view name, etc.
            $table->json('fields_config'); // Available fields configuration
            $table->json('relationships'); // Relationships to other data sources
            $table->json('permissions'); // Access permissions
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Report audit log
        Schema::create('report_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained('custom_reports');
            $table->foreignId('user_id')->constrained('users');
            $table->string('action'); // created, updated, executed, shared, deleted
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_audit_logs');
        Schema::dropIfExists('data_sources');
        Schema::dropIfExists('report_bookmarks');
        Schema::dropIfExists('report_comments');
        Schema::dropIfExists('report_shares');
        Schema::dropIfExists('report_executions');
        Schema::dropIfExists('report_schedules');
        Schema::dropIfExists('custom_reports');
        Schema::dropIfExists('report_templates');
    }
}; 