<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\ReportCardController;
use App\Http\Controllers\TeacherCommentController;
use App\Http\Controllers\TimetableController;
use App\Http\Controllers\AcademicCalendarController;
use App\Http\Controllers\AcademicEventController;
use App\Http\Controllers\ExaminationScheduleController;
use App\Http\Controllers\CommunicationController;
use App\Http\Controllers\ConversationController;
use App\Http\Controllers\MessageAttachmentController;
use App\Http\Controllers\NotificationSettingsController;
// use App\Http\Controllers\ParentTeacherConferenceController;
// use App\Http\Controllers\ClassDiscussionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route to serve storage files
Route::get('files/{path}', [\App\Http\Controllers\FileController::class, 'serve'])
    ->where('path', '.*')
    ->middleware('auth');

Route::get('/', function () {
    return view('welcome');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    
    // Teacher-specific login routes
    Route::prefix('teacher')->name('teacher.')->group(function () {
        Route::get('/login', [\App\Http\Controllers\Auth\TeacherAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [\App\Http\Controllers\Auth\TeacherAuthController::class, 'login']);
        Route::get('/2fa/verify', [\App\Http\Controllers\Auth\TeacherAuthController::class, 'show2FAForm'])->name('2fa.verify');
        Route::post('/2fa/verify', [\App\Http\Controllers\Auth\TeacherAuthController::class, 'verify2FA']);
        Route::get('/password/request', function() { return view('auth.passwords.email'); })->name('password.request');
        Route::get('/help', [\App\Http\Controllers\Auth\TeacherHelpController::class, 'index'])->name('help');
    });
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    
    // Teacher logout route
    Route::post('/teacher/logout', [\App\Http\Controllers\Auth\TeacherAuthController::class, 'logout'])->name('teacher.logout');
    
    // Two-Factor Authentication routes
    Route::get('/2fa/setup', [\App\Http\Controllers\TwoFactorController::class, 'setup'])->name('2fa.setup');
    Route::post('/2fa/enable', [\App\Http\Controllers\TwoFactorController::class, 'enable'])->name('2fa.enable');
    Route::post('/2fa/verify-setup', [\App\Http\Controllers\TwoFactorController::class, 'verifySetup'])->name('2fa.verify-setup');
    Route::post('/2fa/disable', [\App\Http\Controllers\TwoFactorController::class, 'disable'])->name('2fa.disable');
    Route::get('/2fa/verify', [\App\Http\Controllers\TwoFactorController::class, 'verify'])->name('2fa.verify');
    Route::post('/2fa/verify', [\App\Http\Controllers\TwoFactorController::class, 'verifySubmit'])->name('2fa.verify.submit');
    Route::get('/2fa/recovery', [\App\Http\Controllers\TwoFactorController::class, 'recovery'])->name('2fa.recovery');
    Route::get('/2fa/recovery-codes', [\App\Http\Controllers\TwoFactorController::class, 'showRecoveryCodes'])->name('2fa.recovery-codes');
    Route::post('/2fa/recovery-codes/generate', [\App\Http\Controllers\TwoFactorController::class, 'generateRecoveryCodes'])->name('2fa.recovery-codes.generate');
    Route::get('/2fa/status', [\App\Http\Controllers\TwoFactorController::class, 'status'])->name('2fa.status');
    
    // Dashboard Routes - Available to all authenticated users
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Super Admin Routes - Full system access
    Route::middleware(['role:super_admin'])->prefix('admin')->name('admin.')->group(function () {
        // Admin Dashboard
        Route::get('/', [\App\Http\Controllers\AdminController::class, 'dashboard'])->name('dashboard');
        
        // School Management
        Route::get('/schools', [\App\Http\Controllers\AdminController::class, 'schools'])->name('schools');
        Route::get('/schools/create', [\App\Http\Controllers\AdminController::class, 'createSchool'])->name('schools.create');
        Route::post('/schools', [\App\Http\Controllers\AdminController::class, 'storeSchool'])->name('schools.store');
        Route::get('/schools/{school}/edit', [\App\Http\Controllers\AdminController::class, 'editSchool'])->name('schools.edit');
        Route::put('/schools/{school}', [\App\Http\Controllers\AdminController::class, 'updateSchool'])->name('schools.update');
        
        // User Management
        Route::get('/users', [\App\Http\Controllers\AdminController::class, 'users'])->name('users');
        Route::get('/users/create', [\App\Http\Controllers\AdminController::class, 'createUser'])->name('users.create');
        Route::post('/users', [\App\Http\Controllers\AdminController::class, 'storeUser'])->name('users.store');
        Route::get('/users/{user}/edit', [\App\Http\Controllers\AdminController::class, 'editUser'])->name('users.edit');
        Route::put('/users/{user}', [\App\Http\Controllers\AdminController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{user}', [\App\Http\Controllers\AdminController::class, 'deleteUser'])->name('users.delete');
        
        // Class Management
        Route::get('/classes', [\App\Http\Controllers\AdminController::class, 'classes'])->name('classes');
        Route::get('/classes/create', [\App\Http\Controllers\AdminController::class, 'createClass'])->name('classes.create');
        Route::post('/classes', [\App\Http\Controllers\AdminController::class, 'storeClass'])->name('classes.store');
        Route::get('/classes/{class}/edit', [\App\Http\Controllers\AdminController::class, 'editClass'])->name('classes.edit');
        Route::put('/classes/{class}', [\App\Http\Controllers\AdminController::class, 'updateClass'])->name('classes.update');
        Route::delete('/classes/{class}', [\App\Http\Controllers\AdminController::class, 'deleteClass'])->name('classes.delete');
        
        // System Settings
        Route::get('/settings', [\App\Http\Controllers\AdminController::class, 'settings'])->name('settings');
        
        // Teacher Management
        Route::prefix('teachers')->name('teachers.')->group(function () {
            Route::get('/', [\App\Http\Controllers\AdminController::class, 'teachers'])->name('index');
            Route::get('/dashboard', [\App\Http\Controllers\AdminController::class, 'teacherDashboard'])->name('dashboard');
            Route::get('/{teacher}', [\App\Http\Controllers\AdminController::class, 'showTeacher'])->name('show');
            Route::get('/assignments/manage', [\App\Http\Controllers\AdminController::class, 'teacherAssignments'])->name('assignments');
            Route::post('/assignments/update', [\App\Http\Controllers\AdminController::class, 'updateTeacherAssignments'])->name('assignments.update');
            Route::get('/workload/analysis', [\App\Http\Controllers\AdminController::class, 'teacherWorkload'])->name('workload');
            Route::get('/performance/report', [\App\Http\Controllers\AdminController::class, 'teacherPerformanceReport'])->name('performance.report');
            Route::post('/bulk-action', [\App\Http\Controllers\AdminController::class, 'bulkTeacherAction'])->name('bulk-action');
            Route::get('/export', [\App\Http\Controllers\AdminController::class, 'exportTeachers'])->name('export');
            Route::post('/export-selected', [\App\Http\Controllers\AdminController::class, 'exportSelectedTeachers'])->name('export-selected');
        });
        
        // Parent Management
        Route::prefix('parents')->name('parents.')->group(function () {
            Route::get('/', [\App\Http\Controllers\AdminController::class, 'parents'])->name('index');
            Route::get('/create', [\App\Http\Controllers\AdminController::class, 'createParent'])->name('create');
            Route::post('/', [\App\Http\Controllers\AdminController::class, 'storeParent'])->name('store');
            Route::get('/{user}/edit', [\App\Http\Controllers\AdminController::class, 'editParent'])->name('edit');
            Route::put('/{user}', [\App\Http\Controllers\AdminController::class, 'updateParent'])->name('update');
            Route::delete('/{user}', [\App\Http\Controllers\AdminController::class, 'deleteParent'])->name('delete');
            Route::get('/{user}', [\App\Http\Controllers\AdminController::class, 'showParent'])->name('show');
            Route::post('/bulk-action', [\App\Http\Controllers\AdminController::class, 'bulkParentAction'])->name('bulk-action');
            Route::get('/export', [\App\Http\Controllers\AdminController::class, 'exportParents'])->name('export');
        });
        
        // Subject Management
        Route::resource('subjects', \App\Http\Controllers\SubjectController::class);
        Route::get('subjects-api', [\App\Http\Controllers\SubjectController::class, 'getSubjects'])->name('subjects.api');

        // Communication Management
        Route::prefix('communications')->name('communications.')->group(function () {
            Route::get('/', [CommunicationController::class, 'adminIndex'])->name('index');
            Route::get('/create', [CommunicationController::class, 'create'])->name('create');
            Route::post('/', [CommunicationController::class, 'store'])->name('store');
            Route::get('/{communication}', [CommunicationController::class, 'show'])->name('show');
            Route::get('/{communication}/edit', [CommunicationController::class, 'edit'])->name('edit');
            Route::put('/{communication}', [CommunicationController::class, 'update'])->name('update');
            Route::delete('/{communication}', [CommunicationController::class, 'destroy'])->name('destroy');
            Route::post('/{communication}/acknowledge', [CommunicationController::class, 'acknowledge'])->name('acknowledge');
            
            // Bulk messaging
            Route::get('/bulk/create', [CommunicationController::class, 'bulkCreate'])->name('bulk.create');
            Route::post('/bulk/send', [CommunicationController::class, 'bulkSend'])->name('bulk.send');
            
            // Analytics
            Route::get('/analytics/dashboard', [CommunicationController::class, 'analyticsIndex'])->name('analytics.index');
            Route::get('/analytics/engagement', [CommunicationController::class, 'engagementAnalytics'])->name('analytics.engagement');
        });

        // Conversation Management
        Route::prefix('conversations')->name('conversations.')->group(function () {
            Route::get('/', [ConversationController::class, 'adminIndex'])->name('index');
            Route::get('/{conversation}', [ConversationController::class, 'adminShow'])->name('show');
            Route::post('/{conversation}/moderate', [ConversationController::class, 'moderate'])->name('moderate');
        });
    });
    
    // Teacher Routes - Both Subject and Class Teachers
    Route::middleware(['auth', 'roles:teacher,subject_teacher,class_teacher'])->prefix('teacher')->name('teacher.')->group(function () {
        // Basic teacher functions
        Route::get('dashboard', [TeacherController::class, 'dashboard'])->name('dashboard');
        Route::get('profile', [TeacherController::class, 'profile'])->name('profile');
        Route::put('profile', [TeacherController::class, 'updateProfile'])->name('profile.update');
        Route::get('profile/complete', [TeacherController::class, 'profileComplete'])->name('profile.complete');
        Route::post('profile/complete', [TeacherController::class, 'storeProfileComplete'])->name('profile.complete.store');
        
        // Classes assigned to teacher
        Route::get('classes', [TeacherController::class, 'myClasses'])->name('classes');
        
        // Students management
        Route::get('students', [TeacherController::class, 'myStudents'])->name('students.index');
        Route::get('students/{student}', [TeacherController::class, 'showStudent'])->name('students.show');
        
        // Comments management
        Route::get('comments', [\App\Http\Controllers\TeacherCommentController::class, 'index'])->name('comments.index');
        Route::get('comments/create', [\App\Http\Controllers\TeacherCommentController::class, 'create'])->name('comments.create');
        Route::post('comments', [\App\Http\Controllers\TeacherCommentController::class, 'store'])->name('comments.store');
        Route::get('comments/{comment}/edit', [\App\Http\Controllers\TeacherCommentController::class, 'edit'])->name('comments.edit');
        Route::put('comments/{comment}', [\App\Http\Controllers\TeacherCommentController::class, 'update'])->name('comments.update');
        Route::delete('comments/{comment}', [\App\Http\Controllers\TeacherCommentController::class, 'destroy'])->name('comments.destroy');
        
        // Report Cards management
        Route::get('report-cards', [\App\Http\Controllers\ReportCardController::class, 'index'])->name('report-cards.index');
        Route::get('report-cards/create', [\App\Http\Controllers\ReportCardController::class, 'create'])->name('report-cards.create');
        Route::post('report-cards', [\App\Http\Controllers\ReportCardController::class, 'store'])->name('report-cards.store');
        Route::get('report-cards/{reportCard}', [\App\Http\Controllers\ReportCardController::class, 'show'])->name('report-cards.show');
        Route::get('report-cards/{reportCard}/edit', [\App\Http\Controllers\ReportCardController::class, 'edit'])->name('report-cards.edit');
        Route::put('report-cards/{reportCard}', [\App\Http\Controllers\ReportCardController::class, 'update'])->name('report-cards.update');
        Route::delete('report-cards/{reportCard}', [\App\Http\Controllers\ReportCardController::class, 'destroy'])->name('report-cards.destroy');
        
        // Timetables management
        Route::get('timetables', [\App\Http\Controllers\TimetableController::class, 'index'])->name('timetables.index');
        Route::get('timetables/create', [\App\Http\Controllers\TimetableController::class, 'create'])->name('timetables.create');
        Route::post('timetables', [\App\Http\Controllers\TimetableController::class, 'store'])->name('timetables.store');
        Route::get('timetables/{timetable}', [\App\Http\Controllers\TimetableController::class, 'show'])->name('timetables.show');
        Route::get('timetables/{timetable}/edit', [\App\Http\Controllers\TimetableController::class, 'edit'])->name('timetables.edit');
        Route::put('timetables/{timetable}', [\App\Http\Controllers\TimetableController::class, 'update'])->name('timetables.update');
        Route::delete('timetables/{timetable}', [\App\Http\Controllers\TimetableController::class, 'destroy'])->name('timetables.destroy');
        
        // Timetable
        Route::get('timetable', [TeacherController::class, 'myTimetable'])->name('timetable');
        
        // Help page
        Route::get('help', [\App\Http\Controllers\Auth\TeacherHelpController::class, 'index'])->name('help');
        
        // Attendance management
        Route::get('attendance', [TeacherController::class, 'attendanceIndex'])->name('attendance.index');
        Route::get('attendance/create', [TeacherController::class, 'attendanceCreate'])->name('attendance.create');
        Route::post('attendance', [TeacherController::class, 'attendanceStore'])->name('attendance.store');
        Route::get('attendance/{attendance}/edit', [TeacherController::class, 'attendanceEdit'])->name('attendance.edit');
        Route::put('attendance/{attendance}', [TeacherController::class, 'attendanceUpdate'])->name('attendance.update');
        
        // Temporary test route without permission check
        Route::get('grades-test', function() {
            return redirect()->route('teacher.grades.create');
        })->name('grades.test');
        
        // Enhanced Grade management - Subject teachers can manage grades for their subjects
        Route::middleware('permission:manage_subject_grades')->group(function () {
            // Standard CRUD routes
            Route::resource('grades', \App\Http\Controllers\GradeController::class);
            
            // Enhanced grade routes
            Route::get('grades-bulk/create', [\App\Http\Controllers\GradeController::class, 'bulkCreate'])->name('grades.bulk-create');
            Route::post('grades-bulk/store', [\App\Http\Controllers\GradeController::class, 'bulkStore'])->name('grades.bulk-store');
            Route::post('grades/publish', [\App\Http\Controllers\GradeController::class, 'publish'])->name('grades.publish');
            Route::post('grades/unpublish', [\App\Http\Controllers\GradeController::class, 'unpublish'])->name('grades.unpublish');
            Route::get('grades-analytics', [\App\Http\Controllers\GradeController::class, 'analytics'])->name('grades.analytics');
            Route::get('grades-export', [\App\Http\Controllers\GradeController::class, 'export'])->name('grades.export');
            Route::post('grades-import', [\App\Http\Controllers\GradeController::class, 'import'])->name('grades.import');
            Route::get('grades-students', [\App\Http\Controllers\GradeController::class, 'getStudents'])->name('grades.students');
            
            // Grade summary management
            Route::get('grade-summaries', [\App\Http\Controllers\GradeSummaryController::class, 'index'])->name('grade-summaries.index');
            Route::post('grade-summaries/calculate', [\App\Http\Controllers\GradeSummaryController::class, 'calculate'])->name('grade-summaries.calculate');
            Route::post('grade-summaries/publish', [\App\Http\Controllers\GradeSummaryController::class, 'publish'])->name('grade-summaries.publish');
            Route::get('grade-summaries/export', [\App\Http\Controllers\GradeSummaryController::class, 'export'])->name('grade-summaries.export');
        });
        
        // Communication
        Route::middleware('permission:send_messages_to_parents,send_messages_to_students')->group(function () {
            // Route::resource('communications', \App\Http\Controllers\CommunicationController::class);
        });
        
        // Subject management
        Route::get('subjects', [TeacherController::class, 'subjects'])->name('subjects');
        Route::get('subjects/{subject}', [TeacherController::class, 'showSubject'])->name('subjects.show');
        Route::get('subjects/{subject}/students', [TeacherController::class, 'subjectStudents'])->name('subjects.students');

        // Communication Routes
        Route::prefix('communications')->name('communications.')->group(function () {
            Route::get('/', [CommunicationController::class, 'teacherIndex'])->name('index');
            Route::get('/create', [CommunicationController::class, 'teacherCreate'])->name('create');
            Route::post('/', [CommunicationController::class, 'teacherStore'])->name('store');
            Route::get('/{communication}', [CommunicationController::class, 'show'])->name('show');
            Route::get('/{communication}/edit', [CommunicationController::class, 'teacherEdit'])->name('edit');
            Route::put('/{communication}', [CommunicationController::class, 'teacherUpdate'])->name('update');
            Route::delete('/{communication}', [CommunicationController::class, 'teacherDestroy'])->name('destroy');
            Route::post('/{communication}/acknowledge', [CommunicationController::class, 'acknowledge'])->name('acknowledge');
            
            // Class messaging
            Route::get('/class-messages/create', [CommunicationController::class, 'createClassMessage'])->name('class-messages.create');
            Route::post('/class-messages', [CommunicationController::class, 'storeClassMessage'])->name('class-messages.store');
        });

        // Conversation Routes
        Route::prefix('conversations')->name('conversations.')->group(function () {
            Route::get('/', [ConversationController::class, 'teacherIndex'])->name('index');
            Route::get('/create', [ConversationController::class, 'create'])->name('create');
            Route::post('/', [ConversationController::class, 'store'])->name('store');
            Route::get('/{conversation}', [ConversationController::class, 'show'])->name('show');
            Route::post('/{conversation}/messages', [ConversationController::class, 'sendMessage'])->name('send-message');
            Route::put('/{conversation}/archive', [ConversationController::class, 'archive'])->name('archive');
            Route::delete('/{conversation}/archive', [ConversationController::class, 'unarchive'])->name('unarchive');
            
            // Start conversation with specific user
            Route::get('/start-with/{user}', [ConversationController::class, 'startWith'])->name('start-with');
        });
    });
    
    // Class Teacher specific routes - Additional permissions for class management
    Route::middleware(['auth', 'roles:class_teacher'])->prefix('class-teacher')->name('class.teacher.')->group(function () {
        // Class management
        Route::get('class-overview', [TeacherController::class, 'classOverview'])->name('overview');
        Route::get('attendance', [TeacherController::class, 'attendance'])->name('attendance');
        Route::post('attendance', [TeacherController::class, 'markAttendance'])->name('attendance.mark');
        
        // Student monitoring
        Route::middleware('permission:monitor_student_progress')->group(function () {
            Route::get('students/{student}/progress', [TeacherController::class, 'studentProgress'])->name('student.progress');
            Route::post('students/{student}/behavior', [TeacherController::class, 'addBehaviorRecord'])->name('student.behavior');
        });
        
        // Financial information (limited access)
        Route::middleware('permission:view_class_financial_info')->group(function () {
            Route::get('financial-summary', [TeacherController::class, 'financialSummary'])->name('financial.summary');
        });
    });
    
    // Parent Routes - Access to children's information
    Route::middleware('parent.only')->prefix('parent')->name('parent.')->group(function () {
        // Route::get('dashboard', [\App\Http\Controllers\ParentController::class, 'dashboard'])->name('dashboard');
        // Route::get('profile', [\App\Http\Controllers\ParentController::class, 'profile'])->name('profile');
        // Route::put('profile', [\App\Http\Controllers\ParentController::class, 'updateProfile'])->name('profile.update');
        
        // Children information
        Route::get('children', [\App\Http\Controllers\ParentController::class, 'children'])->name('children');
        Route::get('children/{student}', [\App\Http\Controllers\ParentController::class, 'showChild'])->name('children.show');
        // Route::get('children/{student}/grades', [\App\Http\Controllers\ParentController::class, 'childGrades'])->name('children.grades');
        // Route::get('children/{student}/attendance', [\App\Http\Controllers\ParentController::class, 'childAttendance'])->name('children.attendance');
        // Route::get('children/{student}/timetable', [\App\Http\Controllers\ParentController::class, 'childTimetable'])->name('children.timetable');
        
        // Fee payments
        Route::middleware('permission:view_children_fee_payments')->group(function () {
            // Route::get('fees', [\App\Http\Controllers\ParentController::class, 'fees'])->name('fees');
            // Route::get('children/{student}/fees', [\App\Http\Controllers\ParentController::class, 'childFees'])->name('children.fees');
        });
        
        // Communications
        Route::prefix('communications')->name('communications.')->group(function () {
            Route::get('/', [CommunicationController::class, 'parentIndex'])->name('index');
            Route::get('/create', [CommunicationController::class, 'parentCreate'])->name('create');
            Route::post('/', [CommunicationController::class, 'parentStore'])->name('store');
            Route::get('/{communication}', [CommunicationController::class, 'show'])->name('show');
            Route::post('/{communication}/acknowledge', [CommunicationController::class, 'acknowledge'])->name('acknowledge');
        });

        // Conversations (messaging with teachers)
        Route::prefix('conversations')->name('conversations.')->group(function () {
            Route::get('/', [ConversationController::class, 'parentIndex'])->name('index');
            Route::get('/create', [ConversationController::class, 'parentCreate'])->name('create');
            Route::post('/', [ConversationController::class, 'parentStore'])->name('store');
            Route::get('/{conversation}', [ConversationController::class, 'show'])->name('show');
            Route::post('/{conversation}/messages', [ConversationController::class, 'sendMessage'])->name('send-message');
            
            // Start conversation with child's teacher
            Route::get('/start-with-teacher/{teacher}', [ConversationController::class, 'startWithTeacher'])->name('start-with-teacher');
        });
    });
    
    // Subject Management Routes - For Teachers and Admins
    Route::middleware('roles:super_admin,teacher,class_teacher,subject_teacher')->group(function () {
        Route::resource('subjects', \App\Http\Controllers\SubjectController::class);
        Route::get('subjects-api', [\App\Http\Controllers\SubjectController::class, 'getSubjects'])->name('subjects.api');
    });

    // Student Management Routes - For Teachers and Admins
    Route::middleware('roles:super_admin,teacher,class_teacher,subject_teacher')->prefix('students')->name('students.')->group(function () {
        Route::get('/', [StudentController::class, 'index'])->name('index');
        Route::get('/create', [StudentController::class, 'create'])->name('create');
        Route::post('/', [StudentController::class, 'store'])->name('store');
        Route::get('/{student}', [StudentController::class, 'show'])->name('show');
        Route::get('/{student}/edit', [StudentController::class, 'edit'])->name('edit');
        Route::put('/{student}', [StudentController::class, 'update'])->name('update');
        Route::delete('/{student}', [StudentController::class, 'destroy'])->name('destroy');
        
        // Academic history and fee management
        Route::get('/{student}/academic-history', [StudentController::class, 'academicHistory'])->name('academic-history');
        Route::get('/{student}/fee-history', [StudentController::class, 'feeHistory'])->name('fee-history');
        
        // Bulk import functionality
        Route::get('/import/form', [StudentController::class, 'showImportForm'])->name('import.form');
        Route::post('/import', [StudentController::class, 'import'])->name('import');
        Route::get('/import/template', [StudentController::class, 'downloadTemplate'])->name('import.template');
    });

    // Student Routes - Limited access to own information
    Route::middleware('student.only')->prefix('student')->name('student.')->group(function () {
        Route::get('dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
        Route::get('profile', [StudentController::class, 'profile'])->name('profile');
        Route::put('profile', [StudentController::class, 'updateProfile'])->name('profile.update');
        Route::put('profile/password', [StudentController::class, 'updatePassword'])->name('profile.password.update');
        Route::put('profile/settings', [StudentController::class, 'updateSettings'])->name('profile.settings.update');
        Route::delete('profile/photo', [StudentController::class, 'deleteProfilePhoto'])->name('profile.photo.delete');
        
        // Own academic information
        Route::middleware('permission:view_own_grades')->group(function () {
            Route::get('grades', [StudentController::class, 'grades'])->name('grades');
        });
        
        Route::middleware('permission:view_own_attendance')->group(function () {
            Route::get('attendance', [StudentController::class, 'attendance'])->name('attendance');
        });
        
        Route::middleware('permission:view_own_timetable')->group(function () {
            Route::get('timetable', [StudentController::class, 'timetable'])->name('timetable');
        });
        
        Route::middleware('permission:view_own_fee_payments')->group(function () {
            Route::get('fees', [StudentController::class, 'fees'])->name('fees');
        });
        
        // Enhanced Messaging System - Full CRUD functionality
        Route::prefix('conversations')->name('conversations.')->group(function () {
            Route::get('/', [ConversationController::class, 'studentIndex'])->name('index');
            Route::get('/create', [ConversationController::class, 'create'])->name('create');
            Route::post('/', [ConversationController::class, 'store'])->name('store');
            Route::get('/{conversation}', [ConversationController::class, 'show'])->name('show');
            Route::post('/{conversation}/messages', [ConversationController::class, 'sendMessage'])->name('send-message');
            Route::put('/{conversation}/archive', [ConversationController::class, 'archive'])->name('archive');
            Route::delete('/{conversation}/archive', [ConversationController::class, 'unarchive'])->name('unarchive');
            Route::put('/{conversation}/read', [ConversationController::class, 'markAsRead'])->name('mark-read');
            
            // Start conversation with teacher
            Route::get('/start-with-teacher/{teacher}', [ConversationController::class, 'startWithTeacher'])->name('start-with-teacher');
        });
        
        // Communications (school announcements and messages)
        Route::prefix('communications')->name('communications.')->group(function () {
            Route::get('/', [CommunicationController::class, 'studentIndex'])->name('index');
            Route::get('/{communication}', [CommunicationController::class, 'show'])->name('show');
            Route::post('/{communication}/acknowledge', [CommunicationController::class, 'acknowledge'])->name('acknowledge');
        });
        
        // Messages (unified messaging interface)
        Route::prefix('messages')->name('messages.')->group(function () {
            Route::get('/', [StudentController::class, 'messages'])->name('index');
            Route::get('/search', [StudentController::class, 'searchMessages'])->name('search');
            
            // Conversations sub-routes
            Route::prefix('conversations')->name('conversations.')->group(function () {
                Route::get('/create', [StudentController::class, 'createConversation'])->name('create');
                Route::post('/store', [StudentController::class, 'storeConversation'])->name('store');
                Route::get('/{conversation}', [StudentController::class, 'showConversation'])->name('show');
                Route::post('/{conversation}/send', [StudentController::class, 'sendMessage'])->name('send');
                Route::post('/{conversation}/archive', [StudentController::class, 'archiveConversation'])->name('archive');
                Route::post('/{conversation}/unarchive', [StudentController::class, 'unarchiveConversation'])->name('unarchive');
                Route::post('/{conversation}/read', [StudentController::class, 'markConversationAsRead'])->name('read');
            });
            
            // Message management
            Route::post('/message/{message}/edit', [StudentController::class, 'editMessage'])->name('message.edit');
            Route::post('/message/{message}/delete', [StudentController::class, 'deleteMessage'])->name('message.delete');
        });
        
        // Academic calendar
        Route::middleware('permission:view_academic_calendar')->group(function () {
            Route::get('calendar', [StudentController::class, 'calendar'])->name('calendar');
        });
    });
    
    // Mixed role routes - Multiple roles can access
    Route::middleware('roles:super_admin,class_teacher,subject_teacher')->prefix('academic')->name('academic.')->group(function () {
        // Route::get('reports', [\App\Http\Controllers\AcademicController::class, 'reports'])->name('reports');
        // Route::get('statistics', [\App\Http\Controllers\AcademicController::class, 'statistics'])->name('statistics');
    });
    
    // Global Communication Routes (accessible by multiple roles)
    Route::middleware(['auth'])->group(function () {
        // Communication acknowledgment (for all users)
        Route::post('/communications/{communication}/acknowledge', [CommunicationController::class, 'acknowledge'])->name('communications.acknowledge');
        
        // File attachments
        Route::get('/message-attachments/{attachment}/download', [MessageAttachmentController::class, 'download'])->name('message-attachments.download');
        
        // Conversation participants
        Route::get('/conversations/{conversation}/participants', [ConversationController::class, 'getParticipants'])->name('conversations.participants');
        
        // Search for users to message
        Route::get('/users/search-for-messaging', [ConversationController::class, 'searchUsers'])->name('users.search-messaging');
    });

    // Communication routes accessible by teachers and parents
    Route::middleware('roles:class_teacher,subject_teacher,parent')->prefix('communications')->name('communications.')->group(function () {
        Route::get('announcements', [CommunicationController::class, 'announcements'])->name('announcements');
    });
    
    // Profile routes accessible by all authenticated users
    Route::middleware('permission:edit_own_profile,view_own_profile')->group(function () {
        // Route::get('my-profile', [\App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');
    });

    // Route to handle both admin and teacher access  
    Route::get('timetables', [\App\Http\Controllers\TimetableController::class, 'index'])->name('timetables.index');
    Route::post('timetables', [\App\Http\Controllers\TimetableController::class, 'store'])->name('timetables.store');
    Route::get('timetables/create', [\App\Http\Controllers\TimetableController::class, 'create'])->name('timetables.create');
    Route::get('timetables/{timetable}', [\App\Http\Controllers\TimetableController::class, 'show'])->name('timetables.show');
    Route::get('timetables/{timetable}/edit', [\App\Http\Controllers\TimetableController::class, 'edit'])->name('timetables.edit');
    Route::put('timetables/{timetable}', [\App\Http\Controllers\TimetableController::class, 'update'])->name('timetables.update');
    Route::delete('timetables/{timetable}', [\App\Http\Controllers\TimetableController::class, 'destroy'])->name('timetables.destroy');
    
    // Notification Settings - Available to all authenticated users
    Route::get('notification-settings', [NotificationSettingsController::class, 'show'])->name('notification-settings.show');
    Route::patch('notification-settings', [NotificationSettingsController::class, 'update'])->name('notification-settings.update');
    Route::post('notification-settings/block-user', [NotificationSettingsController::class, 'blockUser'])->name('notification-settings.block-user');
    Route::delete('notification-settings/unblock-user/{userId}', [NotificationSettingsController::class, 'unblockUser'])->name('notification-settings.unblock-user');
    Route::get('notification-settings/get-available-users', [NotificationSettingsController::class, 'getAvailableUsers'])->name('notification-settings.available-users');
    Route::post('notification-settings/test', [NotificationSettingsController::class, 'testNotifications'])->name('notification-settings.test');
    Route::get('notification-settings/export', [NotificationSettingsController::class, 'export'])->name('notification-settings.export');
    Route::post('notification-settings/reset', [NotificationSettingsController::class, 'reset'])->name('notification-settings.reset');
    
    // Admin specific timetable routes
    Route::middleware(['auth', 'roles:super_admin,school_admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('timetables', [\App\Http\Controllers\TimetableController::class, 'adminIndex'])->name('timetables.index');
        Route::get('timetables/create', [\App\Http\Controllers\TimetableController::class, 'create'])->name('timetables.create');
        Route::post('timetables', [\App\Http\Controllers\TimetableController::class, 'store'])->name('timetables.store');
        Route::get('timetables/{timetable}', [\App\Http\Controllers\TimetableController::class, 'show'])->name('timetables.show');
        Route::get('timetables/{timetable}/edit', [\App\Http\Controllers\TimetableController::class, 'edit'])->name('timetables.edit');
        Route::put('timetables/{timetable}', [\App\Http\Controllers\TimetableController::class, 'update'])->name('timetables.update');
        Route::delete('timetables/{timetable}', [\App\Http\Controllers\TimetableController::class, 'destroy'])->name('timetables.destroy');
        Route::post('timetables/bulk-action', [\App\Http\Controllers\TimetableController::class, 'bulkAction'])->name('timetables.bulk-action');
        Route::get('timetables/conflicts/check', [\App\Http\Controllers\TimetableController::class, 'checkConflicts'])->name('timetables.conflicts.check');
    });

    // Role-specific communication routes
    Route::middleware(['auth', 'role:super_admin|class_teacher|subject_teacher'])->group(function () {
        // Teacher/Admin specific communication features
        Route::get('communications/create/announcement', [CommunicationController::class, 'createAnnouncement'])->name('communications.create.announcement');
        Route::get('communications/{communication}/analytics', [CommunicationController::class, 'analytics'])->name('communications.analytics');
        Route::get('communications/export/analytics', [CommunicationController::class, 'exportAnalytics'])->name('communications.export.analytics');
    });

    // Route::middleware(['auth', 'role:parent'])->group(function () {
    //     // Parent-specific communication features
    //     Route::get('parent-teacher-conferences', [ParentTeacherConferenceController::class, 'index'])->name('parent-teacher-conferences.index');
    //     Route::post('parent-teacher-conferences/request', [ParentTeacherConferenceController::class, 'request'])->name('parent-teacher-conferences.request');
    // });

    // Route::middleware(['auth', 'role:student'])->group(function () {
    //     // Student-specific communication features
    //     Route::get('class-discussions', [ClassDiscussionController::class, 'index'])->name('class-discussions.index');
    //     Route::post('class-discussions/{discussion}/participate', [ClassDiscussionController::class, 'participate'])->name('class-discussions.participate');
    // });
});

// Report Cards and Teacher Comments - For Teachers and Super Admins
Route::middleware(['auth', 'role:teacher,super_admin'])->group(function () {
    // Report Cards
    Route::get('/report-cards', [ReportCardController::class, 'index'])->name('report-cards.index');
    Route::get('/report-cards/create', [ReportCardController::class, 'create'])->name('report-cards.create');
    Route::post('/report-cards', [ReportCardController::class, 'store'])->name('report-cards.store');
    Route::get('/report-cards/{reportCard}', [ReportCardController::class, 'show'])->name('report-cards.show');
    Route::get('/report-cards/{reportCard}/edit', [ReportCardController::class, 'edit'])->name('report-cards.edit');
    Route::put('/report-cards/{reportCard}', [ReportCardController::class, 'update'])->name('report-cards.update');
    Route::delete('/report-cards/{reportCard}', [ReportCardController::class, 'destroy'])->name('report-cards.destroy');
    
    // Report Card specific actions
    Route::post('/report-cards/{reportCard}/approve', [ReportCardController::class, 'approve'])->name('report-cards.approve');
    Route::post('/report-cards/{reportCard}/distribute', [ReportCardController::class, 'distribute'])->name('report-cards.distribute');
    Route::post('/report-cards/{reportCard}/recalculate', [ReportCardController::class, 'recalculate'])->name('report-cards.recalculate');
    Route::get('/report-cards/{reportCard}/pdf', [ReportCardController::class, 'generatePDF'])->name('report-cards.pdf');
    
    // Bulk operations
    Route::post('/report-cards/bulk-generate', [ReportCardController::class, 'bulkGenerate'])->name('report-cards.bulk-generate');
    Route::post('/report-cards/bulk-approve', [ReportCardController::class, 'bulkApprove'])->name('report-cards.bulk-approve');
    Route::post('/report-cards/bulk-distribute', [ReportCardController::class, 'bulkDistribute'])->name('report-cards.bulk-distribute');
    
    // Teacher Comments
    Route::get('/teacher-comments', [TeacherCommentController::class, 'index'])->name('teacher-comments.index');
    Route::get('/teacher-comments/create', [TeacherCommentController::class, 'create'])->name('teacher-comments.create');
    Route::post('/teacher-comments', [TeacherCommentController::class, 'store'])->name('teacher-comments.store');
    Route::get('/teacher-comments/{teacherComment}/edit', [TeacherCommentController::class, 'edit'])->name('teacher-comments.edit');
    Route::put('/teacher-comments/{teacherComment}', [TeacherCommentController::class, 'update'])->name('teacher-comments.update');
    Route::delete('/teacher-comments/{teacherComment}', [TeacherCommentController::class, 'destroy'])->name('teacher-comments.destroy');
    
    // Teacher comment actions
    Route::post('/teacher-comments/{teacherComment}/approve', [TeacherCommentController::class, 'approve'])->name('teacher-comments.approve');
    Route::post('/teacher-comments/{teacherComment}/unapprove', [TeacherCommentController::class, 'unapprove'])->name('teacher-comments.unapprove');
    
    // Bulk teacher comments
    Route::get('/teacher-comments/bulk-create', [TeacherCommentController::class, 'bulkCreate'])->name('teacher-comments.bulk-create');
    Route::post('/teacher-comments/bulk-store', [TeacherCommentController::class, 'bulkStore'])->name('teacher-comments.bulk-store');
});

// Teacher Management Routes - For Super Admins
Route::middleware('roles:super_admin')->group(function () {
    Route::resource('teachers', TeacherController::class);
});

// Teacher Comment Routes - For Teachers (individual routes already defined above)

// Report Card Routes - For Teachers and Admins (individual routes already defined above)

// Academic Calendar System Routes
Route::middleware('auth')->group(function () {
    // Academic Calendar Main Routes - Available to all authenticated users
    Route::get('/academic-calendar', [\App\Http\Controllers\AcademicCalendarController::class, 'index'])->name('academic-calendar.index');
    Route::get('/academic-calendar/data', [\App\Http\Controllers\AcademicCalendarController::class, 'calendarData'])->name('academic-calendar.data');
    Route::get('/academic-calendar/dashboard', [\App\Http\Controllers\AcademicCalendarController::class, 'dashboard'])->name('academic-calendar.dashboard');
    
    // Academic Events Management - For Teachers and Super Admins
    Route::middleware('roles:super_admin,class_teacher,subject_teacher')->prefix('academic-events')->name('academic-events.')->group(function () {
        Route::get('/', [\App\Http\Controllers\AcademicEventController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\AcademicEventController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\AcademicEventController::class, 'store'])->name('store');
        Route::get('/{academicEvent}', [\App\Http\Controllers\AcademicEventController::class, 'show'])->name('show');
        Route::get('/{academicEvent}/edit', [\App\Http\Controllers\AcademicEventController::class, 'edit'])->name('edit');
        Route::put('/{academicEvent}', [\App\Http\Controllers\AcademicEventController::class, 'update'])->name('update');
        Route::delete('/{academicEvent}', [\App\Http\Controllers\AcademicEventController::class, 'destroy'])->name('destroy');
        
        // Event actions
        Route::post('/{academicEvent}/toggle-publish', [\App\Http\Controllers\AcademicEventController::class, 'togglePublish'])->name('toggle-publish');
        Route::post('/bulk-action', [\App\Http\Controllers\AcademicEventController::class, 'bulkAction'])->name('bulk-action');
    });
    
    // Examination Schedule Management - For Teachers and Super Admins
    Route::middleware('roles:super_admin,class_teacher,subject_teacher')->prefix('examinations')->name('examinations.')->group(function () {
        Route::get('/', [\App\Http\Controllers\ExaminationScheduleController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\ExaminationScheduleController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\ExaminationScheduleController::class, 'store'])->name('store');
        Route::get('/{examination}', [\App\Http\Controllers\ExaminationScheduleController::class, 'show'])->name('show');
        Route::get('/{examination}/edit', [\App\Http\Controllers\ExaminationScheduleController::class, 'edit'])->name('edit');
        Route::put('/{examination}', [\App\Http\Controllers\ExaminationScheduleController::class, 'update'])->name('update');
        Route::delete('/{examination}', [\App\Http\Controllers\ExaminationScheduleController::class, 'destroy'])->name('destroy');
        
        // Examination calendar data
        Route::get('/calendar/data', [\App\Http\Controllers\ExaminationScheduleController::class, 'calendarData'])->name('calendar.data');
        
        // Bulk actions
        Route::post('/bulk-action', [\App\Http\Controllers\ExaminationScheduleController::class, 'bulkAction'])->name('bulk-action');
    });
});

// Fee Management Routes
Route::middleware(['auth'])->group(function () {
    
    // Fee Management Dashboard
    Route::prefix('fee-management')->name('fee-management.')->group(function () {
        Route::get('/', [App\Http\Controllers\FeeManagementController::class, 'index'])->name('index');
        
        // Fee Types Management
        Route::get('/fee-types', [App\Http\Controllers\FeeManagementController::class, 'feeTypes'])->name('fee-types');
        Route::post('/fee-types', [App\Http\Controllers\FeeManagementController::class, 'storeFeeType'])->name('fee-types.store');
        
        // Fee Structures Management
        Route::get('/fee-structures', [App\Http\Controllers\FeeManagementController::class, 'feeStructures'])->name('fee-structures');
        Route::post('/fee-structures', [App\Http\Controllers\FeeManagementController::class, 'storeFeeStructure'])->name('fee-structures.store');
        Route::post('/fee-structures/generate', [App\Http\Controllers\FeeManagementController::class, 'generateFeeStructures'])->name('fee-structures.generate');
        
        // Fee Assignments Management
        Route::get('/fee-assignments', [App\Http\Controllers\FeeManagementController::class, 'feeAssignments'])->name('fee-assignments');
        Route::post('/fee-assignments/bulk-assign', [App\Http\Controllers\FeeManagementController::class, 'bulkAssignFees'])->name('fee-assignments.bulk-assign');
        Route::post('/fee-assignments/bulk-discount', [App\Http\Controllers\FeeManagementController::class, 'bulkApplyDiscount'])->name('fee-assignments.bulk-discount');
        Route::post('/fee-assignments/bulk-waiver', [App\Http\Controllers\FeeManagementController::class, 'bulkApplyWaiver'])->name('fee-assignments.bulk-waiver');
        
        // Outstanding and Overdue Fees
        Route::get('/outstanding', [App\Http\Controllers\FeeManagementController::class, 'outstandingFees'])->name('outstanding');
        Route::get('/overdue', [App\Http\Controllers\FeeManagementController::class, 'overdueFees'])->name('overdue');
        
        // Fee Processing
        Route::post('/process-late-fees', [App\Http\Controllers\FeeManagementController::class, 'processLateFees'])->name('process-late-fees');
        
        // Reports and Analytics
        Route::get('/student-summary', [App\Http\Controllers\FeeManagementController::class, 'getStudentFeeSummary'])->name('student-summary');
        Route::get('/statistics', [App\Http\Controllers\FeeManagementController::class, 'getStatistics'])->name('statistics');
        Route::post('/export', [App\Http\Controllers\FeeManagementController::class, 'exportFees'])->name('export');
    });

    // Payment Routes
    Route::prefix('payments')->name('payments.')->group(function () {
        Route::get('/{feePayment}', [App\Http\Controllers\PaymentController::class, 'show'])->name('show');
        Route::post('/manual', [App\Http\Controllers\PaymentController::class, 'processManualPayment'])->name('manual');
        Route::post('/initialize', [App\Http\Controllers\PaymentController::class, 'initializeOnlinePayment'])->name('initialize');
        Route::post('/refund', [App\Http\Controllers\PaymentController::class, 'refundPayment'])->name('refund');
        Route::post('/validate-amount', [App\Http\Controllers\PaymentController::class, 'validatePaymentAmount'])->name('validate-amount');
        
        // Payment History
        Route::get('/history', [App\Http\Controllers\PaymentController::class, 'paymentHistory'])->name('history');
        Route::get('/statistics', [App\Http\Controllers\PaymentController::class, 'getStatistics'])->name('statistics');
        
        // Payment Status Pages
        Route::get('/success/{transaction}', [App\Http\Controllers\PaymentController::class, 'paymentSuccess'])->name('success');
        Route::get('/failed/{transaction}', [App\Http\Controllers\PaymentController::class, 'paymentFailed'])->name('failed');
        
        // Payment Callbacks and Webhooks
        Route::get('/callback/{gateway}/{transaction}', [App\Http\Controllers\PaymentController::class, 'handleCallback'])->name('callback');
        Route::post('/webhook/{gateway}', [App\Http\Controllers\PaymentController::class, 'handleWebhook'])->name('webhook');
        
        // Receipts
        Route::get('/receipt/{receipt}', [App\Http\Controllers\PaymentController::class, 'receipt'])->name('receipt');
        Route::get('/receipt/{receipt}/download', [App\Http\Controllers\PaymentController::class, 'downloadReceipt'])->name('receipt.download');
        Route::post('/receipt/{receipt}/email', [App\Http\Controllers\PaymentController::class, 'emailReceipt'])->name('receipt.email');
    });

    // Fee Analytics Routes
    Route::prefix('fee-analytics')->name('fee-analytics.')->group(function () {
        Route::get('/', [App\Http\Controllers\FeeAnalyticsController::class, 'index'])->name('index');
        Route::get('/dashboard-data', [App\Http\Controllers\FeeAnalyticsController::class, 'getDashboardData'])->name('dashboard-data');
        Route::get('/payment-methods', [App\Http\Controllers\FeeAnalyticsController::class, 'getPaymentMethodAnalysis'])->name('payment-methods');
        Route::get('/class-analysis', [App\Http\Controllers\FeeAnalyticsController::class, 'getClassAnalysis'])->name('class-analysis');
        Route::get('/overdue-analysis', [App\Http\Controllers\FeeAnalyticsController::class, 'getOverdueAnalysis'])->name('overdue-analysis');
        Route::get('/revenue-projections', [App\Http\Controllers\FeeAnalyticsController::class, 'getRevenueProjections'])->name('revenue-projections');
        Route::get('/defaulters', [App\Http\Controllers\FeeAnalyticsController::class, 'getDefaultersList'])->name('defaulters');
        Route::post('/generate-report', [App\Http\Controllers\FeeAnalyticsController::class, 'generateReport'])->name('generate-report');
    });

    // Student Fee Access (temporarily disabled fee checking)
    // Route::middleware(['check.fee.status:academic'])->group(function () {
        Route::get('/student/grades', [App\Http\Controllers\GradeController::class, 'studentGrades'])->name('student.grades');
        Route::get('/student/timetable', [App\Http\Controllers\TimetableController::class, 'studentTimetable'])->name('student.timetable');
        // Add other academic resources that should be restricted
    // });

    // Results Access (temporarily disabled fee checking)
    // Route::middleware(['check.fee.status:results'])->group(function () {
        Route::get('/student/results', [App\Http\Controllers\ReportCardController::class, 'studentResults'])->name('student.results');
        Route::get('/student/report-cards', [App\Http\Controllers\ReportCardController::class, 'studentReportCards'])->name('student.report-cards');
    // });

    // Certificate Access (temporarily disabled fee checking)
    // Route::middleware(['check.fee.status:certificates'])->group(function () {
        Route::get('/student/certificates', [App\Http\Controllers\StudentController::class, 'certificates'])->name('student.certificates');
        Route::get('/student/certificates/download/{id}', [App\Http\Controllers\StudentController::class, 'downloadCertificate'])->name('student.certificates.download');
    // });

    // Student Fee Dashboard (no restrictions - students need to see their fees)
    Route::get('/student/fees', [App\Http\Controllers\StudentController::class, 'fees'])->name('students.fees');
});

// Enhanced Financial Reports and Analytics
Route::prefix('financial-reports')->name('financial-reports.')->middleware(['auth', 'role:super_admin|admin|finance'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\FinancialReportsController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard-data', [App\Http\Controllers\FinancialReportsController::class, 'getDashboardData'])->name('dashboard-data');
    Route::post('/generate-report', [App\Http\Controllers\FinancialReportsController::class, 'generateReport'])->name('generate-report');
    Route::post('/export-accounting', [App\Http\Controllers\FinancialReportsController::class, 'exportForAccounting'])->name('export-accounting');
    Route::get('/download/{type}/{format}/{term}', [App\Http\Controllers\FinancialReportsController::class, 'downloadReport'])->name('download');
    Route::get('/accounting-export/{software}/{term}', [App\Http\Controllers\FinancialReportsController::class, 'downloadAccountingExport'])->name('accounting-export');
    Route::get('/defaulters', [App\Http\Controllers\FeeAnalyticsController::class, 'getDefaultersList'])->name('defaulters');
});

// Include Analytics Routes
require __DIR__.'/analytics.php';

// Include Fee Management Routes
require __DIR__.'/fee_management.php';

// Include Report Builder Routes
require __DIR__.'/reports.php';

// Temporary test route for modal debugging
Route::get('/test-modal', function () {
    return view('fee-management.test-modal');
})->name('test-modal');

// Student Routes
Route::middleware(['auth', 'roles:admin,super_admin'])->prefix('admin/students')->name('admin.students.')->group(function () {
    Route::get('/', [\App\Http\Controllers\AdminController::class, 'students'])->name('index');
    Route::get('/create', [\App\Http\Controllers\AdminController::class, 'createStudent'])->name('create');
    Route::post('/', [\App\Http\Controllers\AdminController::class, 'storeStudent'])->name('store');
    Route::get('/{student}', [\App\Http\Controllers\AdminController::class, 'showStudent'])->name('show');
    Route::get('/{student}/edit', [\App\Http\Controllers\AdminController::class, 'editStudent'])->name('edit');
    Route::put('/{student}', [\App\Http\Controllers\AdminController::class, 'updateStudent'])->name('update');
    Route::delete('/{student}', [\App\Http\Controllers\AdminController::class, 'deleteStudent'])->name('delete');
    Route::post('/bulk-action', [\App\Http\Controllers\AdminController::class, 'bulkStudentAction'])->name('bulk-action');
    Route::get('/export', [\App\Http\Controllers\AdminController::class, 'exportStudents'])->name('export');
    Route::post('/export-selected', [\App\Http\Controllers\AdminController::class, 'exportSelectedStudents'])->name('export-selected');
});

// Subject Routes
Route::middleware(['auth', 'roles:admin,super_admin'])->prefix('admin/subjects')->name('admin.subjects.')->group(function () {
    Route::get('/', [\App\Http\Controllers\AdminController::class, 'subjects'])->name('index');
    Route::get('/create', [\App\Http\Controllers\AdminController::class, 'createSubject'])->name('create');
    Route::post('/', [\App\Http\Controllers\AdminController::class, 'storeSubject'])->name('store');
    Route::get('/{subject}/edit', [\App\Http\Controllers\AdminController::class, 'editSubject'])->name('edit');
    Route::put('/{subject}', [\App\Http\Controllers\AdminController::class, 'updateSubject'])->name('update');
    Route::delete('/{subject}', [\App\Http\Controllers\AdminController::class, 'deleteSubject'])->name('delete');
    Route::post('/bulk-action', [\App\Http\Controllers\AdminController::class, 'bulkSubjectAction'])->name('bulk-action');
    Route::get('/export', [\App\Http\Controllers\AdminController::class, 'exportSubjects'])->name('export');
    Route::post('/export-selected', [\App\Http\Controllers\AdminController::class, 'exportSelectedSubjects'])->name('export-selected');
});

// Timetable Routes
Route::middleware(['auth', 'roles:admin,super_admin'])->prefix('admin/timetables')->name('admin.timetables.')->group(function () {
    Route::get('/', [\App\Http\Controllers\TimetableController::class, 'index'])->name('index');
    Route::get('/create', [\App\Http\Controllers\TimetableController::class, 'create'])->name('create');
    Route::post('/', [\App\Http\Controllers\TimetableController::class, 'store'])->name('store');
    Route::get('/{timetable}/edit', [\App\Http\Controllers\TimetableController::class, 'edit'])->name('edit');
    Route::put('/{timetable}', [\App\Http\Controllers\TimetableController::class, 'update'])->name('update');
    Route::delete('/{timetable}', [\App\Http\Controllers\TimetableController::class, 'destroy'])->name('delete');
    Route::get('/export', [\App\Http\Controllers\TimetableController::class, 'export'])->name('export');
    Route::post('/export-selected', [\App\Http\Controllers\TimetableController::class, 'exportSelected'])->name('export-selected');
    Route::get('/export-pdf', [\App\Http\Controllers\TimetableController::class, 'exportPDF'])->name('export-pdf');
    Route::get('/export-calendar', [\App\Http\Controllers\TimetableController::class, 'exportCalendar'])->name('export-calendar');
});
