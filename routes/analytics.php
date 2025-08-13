<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AcademicAnalyticsController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\FeeManagementController;

/*
|--------------------------------------------------------------------------
| Analytics Routes
|--------------------------------------------------------------------------
|
| Here are the routes for the academic analytics system including
| student performance, class analytics, teacher metrics, and attendance.
|
*/

// Analytics Dashboard
Route::middleware(['auth'])->prefix('analytics')->name('analytics.')->group(function () {
    
    // Main Analytics Dashboard
    Route::get('/', [AcademicAnalyticsController::class, 'dashboard'])->name('dashboard');
    
    // Student Performance Analytics
    Route::get('/student/{student}', [AcademicAnalyticsController::class, 'studentPerformance'])
        ->name('student-performance')
        ->middleware('permission:view_student_analytics');
    
    // Class Performance Analytics
    Route::get('/class/{class}', [AcademicAnalyticsController::class, 'classPerformance'])
        ->name('class-performance')
        ->middleware('permission:view_class_analytics');
    
    // Subject Performance Analytics
    Route::get('/subject/{subject}', [AcademicAnalyticsController::class, 'subjectPerformance'])
        ->name('subject-performance')
        ->middleware('permission:view_subject_analytics');
    
    // Teacher Performance Analytics
    Route::get('/teacher/{teacher}', [AcademicAnalyticsController::class, 'teacherPerformance'])
        ->name('teacher-performance')
        ->middleware('permission:view_teacher_analytics');
    
    // Attendance Analytics
    Route::get('/attendance', [AcademicAnalyticsController::class, 'attendanceAnalytics'])
        ->name('attendance')
        ->middleware('permission:view_attendance_analytics');
    
    // Predictive Analytics
    Route::get('/predictive/{student}', [AcademicAnalyticsController::class, 'predictiveAnalytics'])
        ->name('predictive')
        ->middleware('permission:view_predictive_analytics');
    
    // Comparative Analysis
    Route::get('/comparative', [AcademicAnalyticsController::class, 'comparativeAnalysis'])
        ->name('comparative')
        ->middleware('permission:view_comparative_analytics');
    
    // At-Risk Students Report
    Route::get('/at-risk-students', [AcademicAnalyticsController::class, 'atRiskStudents'])
        ->name('at-risk-students')
        ->middleware('permission:view_risk_analytics');
    
    // Performance Trends
    Route::get('/performance-trends', [AcademicAnalyticsController::class, 'performanceTrends'])
        ->name('performance-trends')
        ->middleware('permission:view_trend_analytics');
    
    // Attendance Report
    Route::get('/attendance-report', [AcademicAnalyticsController::class, 'attendanceReport'])
        ->name('attendance-report')
        ->middleware('permission:view_attendance_reports');
    
    // API Endpoints for Charts
    Route::get('/api/chart-data', [AcademicAnalyticsController::class, 'chartData'])
        ->name('chart-data');
    
    // Export Analytics
    Route::post('/export', [AcademicAnalyticsController::class, 'exportAnalytics'])
        ->name('export')
        ->middleware('permission:export_analytics');
});

// Attendance Management Routes
Route::middleware(['auth'])->prefix('attendance')->name('attendance.')->group(function () {
    
    // Attendance Management Interface
    Route::get('/', [AttendanceController::class, 'index'])
        ->name('index')
        ->middleware('permission:mark_attendance');
    
    // Mark Attendance
    Route::post('/mark', [AttendanceController::class, 'markAttendance'])
        ->name('mark')
        ->middleware('permission:mark_attendance');
    
    // View Attendance Records
    Route::get('/view', [AttendanceController::class, 'viewAttendance'])
        ->name('view')
        ->middleware('permission:view_attendance');
    
    // Edit Attendance Record
    Route::get('/{attendance}/edit', [AttendanceController::class, 'edit'])
        ->name('edit')
        ->middleware('permission:edit_attendance');
    
    // Update Attendance Record
    Route::put('/{attendance}', [AttendanceController::class, 'update'])
        ->name('update')
        ->middleware('permission:edit_attendance');
    
    // Delete Attendance Record
    Route::delete('/{attendance}', [AttendanceController::class, 'destroy'])
        ->name('destroy')
        ->middleware('permission:delete_attendance');
    
    // Verify Attendance Records
    Route::post('/verify', [AttendanceController::class, 'verify'])
        ->name('verify')
        ->middleware('permission:verify_attendance');
    
    // Bulk Attendance Marking
    Route::get('/bulk-mark', [AttendanceController::class, 'bulkMark'])
        ->name('bulk-mark')
        ->middleware('permission:bulk_mark_attendance');
    
    Route::post('/bulk-mark', [AttendanceController::class, 'processBulkMark'])
        ->name('bulk-mark.process')
        ->middleware('permission:bulk_mark_attendance');
    
    // Class Attendance Summary (API)
    Route::get('/api/class/{class}/summary', [AttendanceController::class, 'classSummary'])
        ->name('class-summary')
        ->middleware('permission:view_attendance');
    
    // Attendance Statistics (API)
    Route::get('/api/stats', [AttendanceController::class, 'getAttendanceStats'])
        ->name('stats')
        ->middleware('permission:view_attendance');
    
    // Export Attendance
    Route::post('/export', [AttendanceController::class, 'export'])
        ->name('export')
        ->middleware('permission:export_attendance');
});

// Role-specific Analytics Routes
Route::middleware(['auth'])->group(function () {
    
    // Teacher Analytics Routes
    Route::middleware(['roles:teacher,subject_teacher,class_teacher'])
        ->prefix('teacher/analytics')->name('teacher.analytics.')->group(function () {
        
        // Teacher's Personal Analytics Dashboard
        Route::get('/', function () {
            return redirect()->route('analytics.dashboard');
        })->name('dashboard');
        
        // My Class Performance
        Route::get('/my-classes', function () {
            $user = auth()->user();
            if (!$user || !$user->teacher) {
                abort(403, 'Access denied');
            }
            
            $teacher = $user->teacher;
            $classes = $teacher->classes;
            
            if ($classes->count() === 1) {
                return redirect()->route('analytics.class-performance', $classes->first()->id);
            }
            
            return view('analytics.my-classes', compact('classes'));
        })->name('my-classes');
        
        // My Subject Performance
        Route::get('/my-subjects', function () {
            $user = auth()->user();
            if (!$user || !$user->teacher) {
                abort(403, 'Access denied');
            }
            
            $teacher = $user->teacher;
            $subjects = $teacher->subjects;
            
            if ($subjects->count() === 1) {
                return redirect()->route('analytics.subject-performance', $subjects->first()->id);
            }
            
            return view('analytics.my-subjects', compact('subjects'));
        })->name('my-subjects');
    });
    
    // Student Analytics Routes
    Route::middleware('student.only')
        ->prefix('student/analytics')->name('student.analytics.')->group(function () {
        
        // Student's Personal Analytics
        Route::get('/', function () {
            $user = auth()->user();
            if (!$user || !$user->student) {
                abort(403, 'Access denied');
            }
            
            return redirect()->route('analytics.student-performance', $user->student->id);
        })->name('dashboard');
        
        // Student's Predictive Analytics
        Route::get('/predictive', function () {
            $user = auth()->user();
            if (!$user || !$user->student) {
                abort(403, 'Access denied');
            }
            
            return redirect()->route('analytics.predictive', $user->student->id);
        })->name('predictive');
    });
    
    // Parent Analytics Routes
    Route::middleware('parent.only')
        ->prefix('parent/analytics')->name('parent.analytics.')->group(function () {
        
        // Parent's Children Analytics
        Route::get('/', function () {
            return redirect()->route('analytics.dashboard');
        })->name('dashboard');
        
        // Child's Performance
        Route::get('/child/{student}', function ($studentId) {
            $user = auth()->user();
            if (!$user || $user->children()->count() === 0) {
                abort(403, 'Access denied');
            }
            
            $child = $user->children()->findOrFail($studentId);
            
            return redirect()->route('analytics.student-performance', $child->id);
        })->name('child-performance');
    });
    
    // Admin Analytics Routes
    Route::middleware('super.admin')
        ->prefix('admin/analytics')->name('admin.analytics.')->group(function () {
        
        // School-wide Analytics Dashboard
        Route::get('/', [\App\Http\Controllers\AdminController::class, 'systemAnalytics'])->name('dashboard');
        
        // All Classes Comparison
        Route::get('/all-classes', function () {
            return redirect()->route('analytics.comparative', ['type' => 'class']);
        })->name('all-classes');
        
        // All Subjects Comparison
        Route::get('/all-subjects', function () {
            return redirect()->route('analytics.comparative', ['type' => 'subject']);
        })->name('all-subjects');
        
        // All Teachers Comparison
        Route::get('/all-teachers', function () {
            return redirect()->route('analytics.comparative', ['type' => 'teacher']);
        })->name('all-teachers');
        
        // School Performance Report
        Route::get('/school-report', function () {
            // This would generate a comprehensive school report
            return view('analytics.school-report');
        })->name('school-report');
    });
});

Route::group(['middleware' => 'auth'], function () {
    // Analytics Dashboard
    Route::get('/analytics', [AcademicAnalyticsController::class, 'dashboard'])
        ->name('analytics.dashboard');

    // Student Performance Analytics
    Route::get('/analytics/student/{student}', [AcademicAnalyticsController::class, 'studentPerformance'])
        ->name('analytics.student-performance');

    // Class Performance Analytics  
    Route::get('/analytics/class/{class}', [AcademicAnalyticsController::class, 'classPerformance'])
        ->name('analytics.class-performance');

    // Subject Performance Analytics
    Route::get('/analytics/subject/{subject}', [AcademicAnalyticsController::class, 'subjectPerformance'])
        ->name('analytics.subject-performance');

    // Teacher Performance Analytics
    Route::get('/analytics/teacher/{teacher}', [AcademicAnalyticsController::class, 'teacherPerformance'])
        ->name('analytics.teacher-performance');

    // Attendance Analytics
    Route::get('/analytics/attendance', [AcademicAnalyticsController::class, 'attendanceAnalytics'])
        ->name('analytics.attendance');

    // Comparative Analysis
    Route::get('/analytics/comparative', [AcademicAnalyticsController::class, 'comparativeAnalysis'])
        ->name('analytics.comparative');

    // Predictive Analytics
    Route::get('/analytics/predictive/{student}', [AcademicAnalyticsController::class, 'predictiveAnalytics'])
        ->name('analytics.predictive');

    // Export functionality (placeholders for future implementation)
    Route::post('/analytics/export/student/{student}', [AcademicAnalyticsController::class, 'exportStudentReport'])
        ->name('analytics.export.student');
    
    Route::post('/analytics/export/class/{class}', [AcademicAnalyticsController::class, 'exportClassReport'])
        ->name('analytics.export.class');
    
    Route::post('/analytics/export/subject/{subject}', [AcademicAnalyticsController::class, 'exportSubjectReport'])
        ->name('analytics.export.subject');
    
    Route::post('/analytics/export/teacher/{teacher}', [AcademicAnalyticsController::class, 'exportTeacherReport'])
        ->name('analytics.export.teacher');
    
    Route::post('/analytics/export/attendance', [AcademicAnalyticsController::class, 'exportAttendanceReport'])
        ->name('analytics.export.attendance');

    // Additional export routes for analytics
    Route::post('/analytics/export/teacher-performance', [AcademicAnalyticsController::class, 'exportTeacherPerformance'])
        ->name('analytics.export.teacher-performance');
    Route::post('/analytics/export/subject-performance', [AcademicAnalyticsController::class, 'exportSubjectPerformance'])
        ->name('analytics.export.subject-performance');
    Route::post('/analytics/export/student-performance', [AcademicAnalyticsController::class, 'exportStudentPerformance'])
        ->name('analytics.export.student-performance');
    Route::post('/analytics/export/predictive', [AcademicAnalyticsController::class, 'exportPredictive'])
        ->name('analytics.export.predictive');
    Route::post('/analytics/export/comparative', [AcademicAnalyticsController::class, 'exportComparative'])
        ->name('analytics.export.comparative');
    Route::post('/analytics/export/class-performance', [AcademicAnalyticsController::class, 'exportClassPerformance'])
        ->name('analytics.export.class-performance');
    Route::post('/analytics/export/attendance-report', [AcademicAnalyticsController::class, 'exportAttendanceReport'])
        ->name('analytics.export.attendance-report');

    // Fee Analytics Export
    Route::post('/fee-analytics/export', [FeeManagementController::class, 'exportAnalytics'])
        ->name('fee-analytics.export');

    // Outstanding Fees Export
    Route::post('/outstanding-fees/export', [FeeManagementController::class, 'exportOutstanding'])
        ->name('outstanding-fees.export');
}); 