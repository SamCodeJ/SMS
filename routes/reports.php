<?php

use App\Http\Controllers\ReportBuilderController;
use App\Http\Controllers\ReportTemplateController;
use App\Http\Controllers\ReportScheduleController;
use App\Http\Controllers\ReportShareController;
use App\Http\Controllers\ReportAnalyticsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Report System Routes
|--------------------------------------------------------------------------
|
| These routes handle the flexible report generation system including
| report builder, templates, scheduling, sharing, and collaboration.
|
*/

Route::middleware(['auth'])->prefix('reports')->name('reports.')->group(function () {
    
    // Main Report Builder Routes
    Route::get('/', [ReportBuilderController::class, 'index'])->name('index');
    Route::get('/create', [ReportBuilderController::class, 'create'])->name('create');
    Route::post('/', [ReportBuilderController::class, 'store'])->name('store');
    Route::get('/{report}', [ReportBuilderController::class, 'show'])->name('show');
    Route::get('/{report}/edit', [ReportBuilderController::class, 'edit'])->name('edit');
    Route::put('/{report}', [ReportBuilderController::class, 'update'])->name('update');
    Route::delete('/{report}', [ReportBuilderController::class, 'destroy'])->name('destroy');
    
    // Report Execution Routes
    Route::post('/{report}/execute', [ReportBuilderController::class, 'execute'])->name('execute');
    Route::post('/{report}/preview', [ReportBuilderController::class, 'preview'])->name('preview');
    Route::post('/{report}/clone', [ReportBuilderController::class, 'clone'])->name('clone');
    
    // Report Download Routes
    Route::get('/executions/{execution}/download', [ReportBuilderController::class, 'download'])->name('download');
    
    // Data Source API Routes
    Route::get('/api/data-sources', [ReportBuilderController::class, 'getDataSources'])->name('api.data-sources');
    Route::get('/api/data-sources/{dataSource}/fields', [ReportBuilderController::class, 'getDataSourceFields'])->name('api.data-source-fields');
    Route::get('/api/data-sources/{dataSource}/sample', [ReportBuilderController::class, 'getDataSourceSample'])->name('api.data-source-sample');
    
    // Report Categories and Filtering
    Route::get('/category/{category}', [ReportBuilderController::class, 'index'])->name('category');
    Route::get('/shared', [ReportBuilderController::class, 'shared'])->name('shared');
    Route::get('/public', [ReportBuilderController::class, 'public'])->name('public');
    Route::get('/bookmarked', [ReportBuilderController::class, 'bookmarked'])->name('bookmarked');
    
    // Report Templates Routes
    Route::prefix('templates')->name('templates.')->group(function () {
        Route::get('/', [ReportTemplateController::class, 'index'])->name('index');
        Route::get('/create', [ReportTemplateController::class, 'create'])->name('create');
        Route::post('/', [ReportTemplateController::class, 'store'])->name('store');
        Route::get('/{template}', [ReportTemplateController::class, 'show'])->name('show');
        Route::get('/{template}/edit', [ReportTemplateController::class, 'edit'])->name('edit');
        Route::put('/{template}', [ReportTemplateController::class, 'update'])->name('update');
        Route::delete('/{template}', [ReportTemplateController::class, 'destroy'])->name('destroy');
        Route::post('/{template}/clone', [ReportTemplateController::class, 'clone'])->name('clone');
        Route::get('/category/{category}', [ReportTemplateController::class, 'category'])->name('category');
    });
    
    // Report Scheduling Routes
    Route::prefix('schedules')->name('schedules.')->group(function () {
        Route::get('/', [ReportScheduleController::class, 'index'])->name('index');
        Route::get('/create', [ReportScheduleController::class, 'create'])->name('create');
        Route::post('/', [ReportScheduleController::class, 'store'])->name('store');
        Route::get('/{schedule}', [ReportScheduleController::class, 'show'])->name('show');
        Route::get('/{schedule}/edit', [ReportScheduleController::class, 'edit'])->name('edit');
        Route::put('/{schedule}', [ReportScheduleController::class, 'update'])->name('update');
        Route::delete('/{schedule}', [ReportScheduleController::class, 'destroy'])->name('destroy');
        Route::post('/{schedule}/toggle', [ReportScheduleController::class, 'toggle'])->name('toggle');
        Route::post('/{schedule}/run-now', [ReportScheduleController::class, 'runNow'])->name('run-now');
        
        // Schedule Recipients Management
        Route::post('/{schedule}/recipients', [ReportScheduleController::class, 'addRecipient'])->name('add-recipient');
        Route::delete('/{schedule}/recipients/{email}', [ReportScheduleController::class, 'removeRecipient'])->name('remove-recipient');
    });
    
    // Report Sharing and Collaboration Routes
    Route::prefix('shares')->name('shares.')->group(function () {
        Route::post('/{report}/share', [ReportShareController::class, 'share'])->name('share');
        Route::put('/{share}', [ReportShareController::class, 'update'])->name('update');
        Route::delete('/{share}', [ReportShareController::class, 'revoke'])->name('revoke');
        Route::post('/{share}/extend', [ReportShareController::class, 'extend'])->name('extend');
        
        // Report Comments
        Route::post('/{report}/comments', [ReportShareController::class, 'addComment'])->name('add-comment');
        Route::put('/comments/{comment}', [ReportShareController::class, 'updateComment'])->name('update-comment');
        Route::delete('/comments/{comment}', [ReportShareController::class, 'deleteComment'])->name('delete-comment');
        
        // Report Bookmarks
        Route::post('/{report}/bookmark', [ReportShareController::class, 'bookmark'])->name('bookmark');
        Route::delete('/{report}/unbookmark', [ReportShareController::class, 'unbookmark'])->name('unbookmark');
        
        // Collaboration Features
        Route::get('/{report}/collaborators', [ReportShareController::class, 'getCollaborators'])->name('collaborators');
        Route::post('/{report}/invite', [ReportShareController::class, 'inviteCollaborator'])->name('invite');
    });
    
    // Report Analytics and Statistics Routes
    Route::prefix('analytics')->name('analytics.')->group(function () {
        Route::get('/', [ReportAnalyticsController::class, 'index'])->name('index');
        Route::get('/usage-stats', [ReportAnalyticsController::class, 'usageStats'])->name('usage-stats');
        Route::get('/popular-reports', [ReportAnalyticsController::class, 'popularReports'])->name('popular-reports');
        Route::get('/execution-trends', [ReportAnalyticsController::class, 'executionTrends'])->name('execution-trends');
        Route::get('/performance-metrics', [ReportAnalyticsController::class, 'performanceMetrics'])->name('performance-metrics');
    });
    
    // Advanced Features Routes
    Route::prefix('advanced')->name('advanced.')->group(function () {
        // Bulk Operations
        Route::post('/bulk-execute', [ReportBuilderController::class, 'bulkExecute'])->name('bulk-execute');
        Route::post('/bulk-delete', [ReportBuilderController::class, 'bulkDelete'])->name('bulk-delete');
        Route::post('/bulk-share', [ReportShareController::class, 'bulkShare'])->name('bulk-share');
        
        // Import/Export
        Route::get('/export-config/{report}', [ReportBuilderController::class, 'exportConfig'])->name('export-config');
        Route::post('/import-config', [ReportBuilderController::class, 'importConfig'])->name('import-config');
        
        // Version Control
        Route::get('/{report}/versions', [ReportBuilderController::class, 'versions'])->name('versions');
        Route::post('/{report}/create-version', [ReportBuilderController::class, 'createVersion'])->name('create-version');
        Route::post('/{report}/restore-version/{version}', [ReportBuilderController::class, 'restoreVersion'])->name('restore-version');
        
        // Advanced Query Builder
        Route::post('/validate-query', [ReportBuilderController::class, 'validateQuery'])->name('validate-query');
        Route::post('/preview-query', [ReportBuilderController::class, 'previewQuery'])->name('preview-query');
        Route::get('/query-suggestions', [ReportBuilderController::class, 'querySuggestions'])->name('query-suggestions');
    });
    
    // Administration Routes (Super Admin only) - Commented out until controllers are implemented
    /*
    Route::middleware(['role:super_admin'])->prefix('admin')->name('admin.')->group(function () {
        // Data Source Management
        Route::resource('data-sources', DataSourceController::class);
        Route::post('/data-sources/{dataSource}/sync-fields', [DataSourceController::class, 'syncFields'])->name('data-sources.sync-fields');
        Route::post('/data-sources/{dataSource}/test-connection', [DataSourceController::class, 'testConnection'])->name('data-sources.test-connection');
        
        // System Templates Management
        Route::get('/system-templates', [ReportTemplateController::class, 'systemTemplates'])->name('system-templates');
        Route::post('/system-templates/{template}/publish', [ReportTemplateController::class, 'publish'])->name('system-templates.publish');
        Route::post('/system-templates/{template}/unpublish', [ReportTemplateController::class, 'unpublish'])->name('system-templates.unpublish');
        
        // System Configuration
        Route::get('/settings', [ReportAdminController::class, 'settings'])->name('settings');
        Route::post('/settings', [ReportAdminController::class, 'updateSettings'])->name('update-settings');
        
        // Audit Logs
        Route::get('/audit-logs', [ReportAdminController::class, 'auditLogs'])->name('audit-logs');
        Route::get('/execution-logs', [ReportAdminController::class, 'executionLogs'])->name('execution-logs');
        
        // System Maintenance
        Route::post('/cleanup-old-executions', [ReportAdminController::class, 'cleanupOldExecutions'])->name('cleanup-executions');
        Route::post('/regenerate-thumbnails', [ReportAdminController::class, 'regenerateThumbnails'])->name('regenerate-thumbnails');
        Route::get('/system-health', [ReportAdminController::class, 'systemHealth'])->name('system-health');
    });
    */
}); 