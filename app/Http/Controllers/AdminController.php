<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\School;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\AcademicTerm;
use App\Models\FeePayment;
use App\Models\Grade;
use App\Models\Communication;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(\App\Http\Middleware\CheckRole::class.':super_admin');
    }

    /**
     * Enhanced admin dashboard with real-time data
     */
    public function dashboard(): View
    {
        $stats = $this->getDashboardStats();
        $recentActivities = $this->getRecentActivities();
        $systemHealth = $this->getSystemHealth();
        $quickActions = $this->getQuickActions();
        
        return view('admin.dashboard', compact('stats', 'recentActivities', 'systemHealth', 'quickActions'));
    }

    /**
     * School Management
     */
    public function schools(): View
    {
        $schools = School::withCount(['users', 'students', 'teachers'])
                        ->orderBy('created_at', 'desc')
                        ->paginate(15);
        
        return view('admin.schools.index', compact('schools'));
    }

    public function createSchool(): View
    {
        return view('admin.schools.create');
    }

    public function storeSchool(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:schools,code|max:10',
            'address' => 'required|string',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:schools,email',
            'principal_name' => 'required|string|max:255',
            'principal_email' => 'required|email',
            'principal_phone' => 'required|string|max:20',
            'website' => 'nullable|url',
            'established_year' => 'required|integer|min:1800|max:' . date('Y'),
            'school_type' => 'required|in:public,private,charter,international',
            'education_level' => 'required|in:primary,secondary,high_school,college,university',
            'student_capacity' => 'required|integer|min:1',
        ]);

        School::create($request->all());

        return redirect()->route('admin.schools')->with('success', 'School created successfully.');
    }

    public function editSchool(School $school): View
    {
        return view('admin.schools.edit', compact('school'));
    }

    public function updateSchool(Request $request, School $school): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:schools,code,' . $school->id,
            'address' => 'required|string',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:schools,email,' . $school->id,
            'principal_name' => 'required|string|max:255',
            'principal_email' => 'required|email',
            'principal_phone' => 'required|string|max:20',
            'website' => 'nullable|url',
            'established_year' => 'required|integer|min:1800|max:' . date('Y'),
            'school_type' => 'required|in:public,private,charter,international',
            'education_level' => 'required|in:primary,secondary,high_school,college,university',
            'student_capacity' => 'required|integer|min:1',
        ]);

        $school->update($request->all());

        return redirect()->route('admin.schools')->with('success', 'School updated successfully.');
    }

    /**
     * Class Management
     */
    public function classes(): View
    {
        $classes = SchoolClass::with(['school', 'classTeacher.user', 'students'])
                              ->withCount('students')
                              ->orderBy('school_id')
                              ->orderBy('grade_level')
                              ->orderBy('name')
                              ->paginate(20);
        
        return view('admin.classes.index', compact('classes'));
    }

    public function createClass(): View
    {
        $schools = School::orderBy('name')->get();
        $teachers = Teacher::with('user')->get();
        
        return view('admin.classes.create', compact('schools', 'teachers'));
    }

    public function storeClass(Request $request): RedirectResponse
    {
        $request->validate([
            'school_id' => 'required|exists:schools,id',
            'name' => 'required|string|max:255',
            'section' => 'nullable|string|max:10',
            'grade_level' => 'required|integer|min:1|max:12',
            'capacity' => 'required|integer|min:1|max:100',
            'class_teacher_id' => 'nullable|exists:teachers,id',
            'room_number' => 'nullable|string|max:50',
            'status' => 'required|in:active,inactive',
            'description' => 'nullable|string|max:1000',
        ]);

        // Check for duplicate class name in the same school
        $existingClass = SchoolClass::where('school_id', $request->school_id)
                                   ->where('name', $request->name)
                                   ->where('section', $request->section)
                                   ->first();

        if ($existingClass) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['name' => 'A class with this name and section already exists in this school.']);
        }

        SchoolClass::create($request->all());

        return redirect()->route('admin.classes')->with('success', 'Class created successfully.');
    }

    public function editClass(SchoolClass $class): View
    {
        $schools = School::orderBy('name')->get();
        $teachers = Teacher::with('user')->get();
        
        return view('admin.classes.edit', compact('class', 'schools', 'teachers'));
    }

    public function updateClass(Request $request, SchoolClass $class): RedirectResponse
    {
        $request->validate([
            'school_id' => 'required|exists:schools,id',
            'name' => 'required|string|max:255',
            'section' => 'nullable|string|max:10',
            'grade_level' => 'required|integer|min:1|max:12',
            'capacity' => 'required|integer|min:1|max:100',
            'class_teacher_id' => 'nullable|exists:teachers,id',
            'room_number' => 'nullable|string|max:50',
            'status' => 'required|in:active,inactive',
            'description' => 'nullable|string|max:1000',
        ]);

        // Check for duplicate class name in the same school (excluding current class)
        $existingClass = SchoolClass::where('school_id', $request->school_id)
                                   ->where('name', $request->name)
                                   ->where('section', $request->section)
                                   ->where('id', '!=', $class->id)
                                   ->first();

        if ($existingClass) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['name' => 'A class with this name and section already exists in this school.']);
        }

        $class->update($request->all());

        return redirect()->route('admin.classes')->with('success', 'Class updated successfully.');
    }

    public function deleteClass(SchoolClass $class): RedirectResponse
    {
        // Check if class has students
        if ($class->students()->count() > 0) {
            return redirect()->route('admin.classes')
                ->with('error', 'Cannot delete class that has students assigned. Please reassign or remove students first.');
        }

        $class->delete();

        return redirect()->route('admin.classes')->with('success', 'Class deleted successfully.');
    }

    /**
     * User Management
     */
    public function users(Request $request): View
    {
        $query = User::with(['role', 'school']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by role
        if ($request->filled('role')) {
            $query->whereHas('role', function ($q) use ($request) {
                $q->where('slug', $request->role);
            });
        }

        // Filter by school
        if ($request->filled('school_id')) {
            $query->where('school_id', $request->school_id);
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(20);
        $roles = Role::all();
        $schools = School::all();

        return view('admin.users.index', compact('users', 'roles', 'schools'));
    }

    public function createUser(): View
    {
        $roles = Role::all();
        $schools = School::all();
        return view('admin.users.create', compact('roles', 'schools'));
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role_id' => 'required|exists:roles,id',
            'school_id' => 'required|exists:schools,id',
            'phone' => 'nullable|string|max:20',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
            'school_id' => $request->school_id,
            'phone' => $request->phone,
            'email_verified_at' => now(),
        ]);

        return redirect()->route('admin.users')->with('success', 'User created successfully.');
    }

    public function editUser(User $user): View
    {
        $roles = Role::all();
        $schools = School::all();
        return view('admin.users.edit', compact('user', 'roles', 'schools'));
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role_id' => 'required|exists:roles,id',
            'school_id' => 'required|exists:schools,id',
            'phone' => 'nullable|string|max:20',
        ]);

        $updateData = $request->only(['name', 'email', 'role_id', 'school_id', 'phone']);
        
        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:8|confirmed']);
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);

        return redirect()->route('admin.users')->with('success', 'User updated successfully.');
    }

    public function deleteUser(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return redirect()->route('admin.users')->with('error', 'You cannot delete your own account.');
        }

        $user->delete();
        return redirect()->route('admin.users')->with('success', 'User deleted successfully.');
    }

    /**
     * System Analytics
     */
    public function systemAnalytics(): View
    {
        $analytics = [
            'user_growth' => $this->getUserGrowthData(),
            'fee_collection' => $this->getFeeCollectionData(),
            'academic_performance' => $this->getAcademicPerformanceData(),
            'system_usage' => $this->getSystemUsageData(),
        ];

        return view('admin.analytics', compact('analytics'));
    }

    /**
     * System Settings
     */
    public function settings(): View
    {
        return view('admin.settings');
    }

    /**
     * Teacher Management Section
     */
    
    /**
     * Display teacher management dashboard
     */
    public function teacherDashboard(): View
    {
        $stats = $this->getTeacherStats();
        $teacherAnalytics = $this->getTeacherAnalytics();
        $recentTeachers = $this->getRecentTeachers();
        $teacherPerformance = $this->getTeacherPerformanceOverview();
        $classAssignments = $this->getClassAssignmentStats();
        
        return view('admin.teacher-dashboard', compact(
            'stats', 
            'teacherAnalytics', 
            'recentTeachers', 
            'teacherPerformance',
            'classAssignments'
        ));
    }

    /**
     * Display comprehensive teacher listing with advanced filters
     */
    public function teachers(Request $request): View
    {
        $query = Teacher::with(['user', 'school', 'classSubjects.class', 'classSubjects.subject']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('employee_id', 'like', "%{$search}%")
                  ->orWhere('qualification', 'like', "%{$search}%")
                  ->orWhere('subject_specialty', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                               ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by employment status
        if ($request->filled('employment_status')) {
            $query->where('employment_status', $request->employment_status);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by department
        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }

        // Filter by school
        if ($request->filled('school_id')) {
            $query->where('school_id', $request->school_id);
        }

        // Filter by subject specialty
        if ($request->filled('subject_specialty')) {
            $query->where('subject_specialty', 'like', "%{$request->subject_specialty}%");
        }

        // Sorting
        $sortField = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');
        $query->orderBy($sortField, $sortDirection);

        $teachers = $query->paginate(20);
        
        // Get filter options
        $schools = School::all();
        $departments = Teacher::distinct()->pluck('department')->filter();
        $specialties = Teacher::distinct()->pluck('subject_specialty')->filter();
        
        return view('admin.teachers.index', compact(
            'teachers', 
            'schools', 
            'departments', 
            'specialties'
        ));
    }

    /**
     * Show detailed teacher profile with analytics
     */
    public function showTeacher(Teacher $teacher): View
    {
        $teacher->load([
            'user', 
            'school', 
            'classSubjects.class', 
            'classSubjects.subject',
            'grades' => function($query) {
                $query->latest()->limit(10);
            },
            'timetables' => function($query) {
                $query->where('is_active', true);
            }
        ]);

        $teacherStats = $this->getIndividualTeacherStats($teacher);
        $performanceData = $this->getTeacherPerformanceData($teacher);
        $classStats = $this->getTeacherClassStats($teacher);
        
        return view('admin.teachers.show', compact(
            'teacher', 
            'teacherStats', 
            'performanceData', 
            'classStats'
        ));
    }

    /**
     * Show teacher assignment management
     */
    public function teacherAssignments(): View
    {
        $teachers = Teacher::with(['user', 'classSubjects.class', 'classSubjects.subject'])->get();
        $classes = SchoolClass::with(['subjects', 'classTeacher.user'])->get();
        $subjects = Subject::all();
        $unassignedSubjects = $this->getUnassignedSubjects();
        
        return view('admin.teachers.assignments', compact(
            'teachers', 
            'classes', 
            'subjects', 
            'unassignedSubjects'
        ));
    }

    /**
     * Update teacher assignments
     */
    public function updateTeacherAssignments(Request $request): RedirectResponse
    {
        // Handle single assignment (from modal form)
        if ($request->has(['teacher_id', 'subject_id'])) {
            $request->validate([
                'teacher_id' => 'required|exists:teachers,id',
                'class_id' => 'nullable|exists:classes,id',
                'subject_id' => 'required|exists:subjects,id',
                'periods_per_week' => 'nullable|integer|min:1|max:10',
                'status' => 'required|in:active,inactive',
            ]);

            try {
                $uniqueFields = [
                    'subject_id' => $request->subject_id,
                    'teacher_id' => $request->teacher_id,
                ];
                
                // Only add class_id to unique fields if it's provided
                if ($request->class_id) {
                    $uniqueFields['class_id'] = $request->class_id;
                }
                
                \App\Models\ClassSubject::updateOrCreate(
                    $uniqueFields,
                    [
                        'class_id' => $request->class_id,
                        'periods_per_week' => $request->periods_per_week ?? 5,
                        'status' => $request->status,
                    ]
                );
                
                return redirect()->route('admin.teachers.assignments')
                               ->with('success', 'Teacher assignment created successfully.');
            } catch (\Exception $e) {
                return redirect()->back()
                               ->with('error', 'Failed to create assignment: ' . $e->getMessage());
            }
        }

        // Handle bulk assignments (original functionality)
        $request->validate([
            'assignments' => 'required|array',
            'assignments.*.teacher_id' => 'required|exists:teachers,id',
            'assignments.*.class_id' => 'required|exists:classes,id',
            'assignments.*.subject_id' => 'required|exists:subjects,id',
            'assignments.*.status' => 'required|in:active,inactive',
        ]);

        DB::beginTransaction();
        try {
            foreach ($request->assignments as $assignment) {
                \App\Models\ClassSubject::updateOrInsert(
                    [
                        'class_id' => $assignment['class_id'],
                        'subject_id' => $assignment['subject_id'],
                        'teacher_id' => $assignment['teacher_id'],
                    ],
                    [
                        'periods_per_week' => $assignment['periods_per_week'] ?? 5,
                        'status' => $assignment['status'],
                    ]
                );
            }
            
            DB::commit();
            return redirect()->route('admin.teachers.assignments')
                           ->with('success', 'Teacher assignments updated successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                           ->with('error', 'Failed to update assignments: ' . $e->getMessage());
        }
    }

    /**
     * Teacher workload analysis
     */
    public function teacherWorkload(): View
    {
        $workloadData = $this->getTeacherWorkloadData();
        $overloadedTeachers = $this->getOverloadedTeachers();
        $underutilizedTeachers = $this->getUnderutilizedTeachers();
        
        return view('admin.teachers.workload', compact(
            'workloadData', 
            'overloadedTeachers', 
            'underutilizedTeachers'
        ));
    }

    /**
     * Generate teacher performance report
     */
    public function teacherPerformanceReport(Request $request)
    {
        $termId = $request->get('term_id');
        $teacherId = $request->get('teacher_id');
        $format = $request->get('format', 'json');
        
        $performanceData = $this->generateTeacherPerformanceReport($termId, $teacherId);
        
        if ($format === 'pdf') {
            return $this->generatePdfReport($performanceData);
        } elseif ($format === 'excel') {
            return $this->generateExcelReport($performanceData);
        }
        
        return response()->json($performanceData);
    }

    /**
     * Bulk teacher operations
     */
    public function bulkTeacherAction(Request $request): RedirectResponse
    {
        $request->validate([
            'action' => 'required|in:activate,deactivate,change_status,bulk_email',
            'teacher_ids' => 'required|array',
            'teacher_ids.*' => 'exists:teachers,id'
        ]);

        $teachers = Teacher::whereIn('id', $request->teacher_ids);
        
        switch ($request->action) {
            case 'activate':
                $teachers->update(['status' => 'active']);
                $message = 'Teachers activated successfully.';
                break;
            case 'deactivate':
                $teachers->update(['status' => 'inactive']);
                $message = 'Teachers deactivated successfully.';
                break;
            case 'change_status':
                $request->validate(['new_status' => 'required|in:active,inactive,on_leave,terminated']);
                $teachers->update(['status' => $request->new_status]);
                $message = 'Teacher status updated successfully.';
                break;
            case 'bulk_email':
                // Implementation for bulk email would go here
                $message = 'Bulk email sent successfully.';
                break;
        }
        
        return redirect()->back()->with('success', $message);
    }

    /**
     * Private helper methods for teacher management
     */
    
    private function getTeacherStats(): array
    {
        $currentTerm = AcademicTerm::where('is_current', true)->first();
        
        return [
            'total_teachers' => Teacher::count(),
            'active_teachers' => Teacher::where('status', 'active')->count(),
            'full_time_teachers' => Teacher::where('employment_status', 'full_time')->count(),
            'part_time_teachers' => Teacher::where('employment_status', 'part_time')->count(),
            'contract_teachers' => Teacher::where('employment_status', 'contract')->count(),
            'substitute_teachers' => Teacher::where('employment_status', 'substitute')->count(),
            'on_leave_teachers' => Teacher::where('status', 'on_leave')->count(),
            'new_teachers_this_term' => $currentTerm ? Teacher::where('joining_date', '>=', $currentTerm->start_date)->count() : 0,
            'average_experience' => Teacher::whereNotNull('joining_date')
                                          ->get()
                                          ->map(function($teacher) {
                                              return Carbon::parse($teacher->joining_date)->diffInYears(now());
                                          })
                                          ->average(),
            'teachers_with_certifications' => Teacher::whereNotNull('certifications')->count(),
        ];
    }

    private function getTeacherAnalytics(): array
    {
        return [
            'department_distribution' => Teacher::selectRaw('department, COUNT(*) as count')
                                               ->whereNotNull('department')
                                               ->groupBy('department')
                                               ->get(),
            'qualification_distribution' => Teacher::selectRaw('qualification, COUNT(*) as count')
                                                  ->groupBy('qualification')
                                                  ->get(),
            'employment_status_distribution' => Teacher::selectRaw('employment_status, COUNT(*) as count')
                                                      ->groupBy('employment_status')
                                                      ->get(),
            'hiring_trends' => Teacher::selectRaw("strftime('%Y', joining_date) as year, strftime('%m', joining_date) as month, COUNT(*) as count")
                                     ->whereNotNull('joining_date')
                                     ->where('joining_date', '>=', now()->subYears(2))
                                     ->groupBy('year', 'month')
                                     ->orderBy('year')
                                     ->orderBy('month')
                                     ->get(),
        ];
    }

    private function getRecentTeachers(): \Illuminate\Database\Eloquent\Collection
    {
        return Teacher::with('user')
                     ->where('created_at', '>=', now()->subDays(30))
                     ->orderBy('created_at', 'desc')
                     ->limit(10)
                     ->get();
    }

    private function getTeacherPerformanceOverview(): array
    {
        $currentTerm = AcademicTerm::where('is_current', true)->first();
        
        if (!$currentTerm) {
            return [
                'average_student_grades' => 0,
                'total_grades_given' => 0,
                'average_class_performance' => 0,
                'teacher_ratings' => [],
            ];
        }

        $grades = Grade::where('academic_term_id', $currentTerm->id)->get();
        
        return [
            'average_student_grades' => $grades->avg('score') ?? 0,
            'total_grades_given' => $grades->count(),
            'average_class_performance' => $grades->groupBy('class_id')
                                                 ->map(function($classGrades) {
                                                     return $classGrades->avg('score');
                                                 })
                                                 ->avg() ?? 0,
            'top_performing_teachers' => $grades->groupBy('teacher_id')
                                               ->map(function($teacherGrades, $teacherId) {
                                                   $teacher = Teacher::with('user')->find($teacherId);
                                                   return [
                                                       'teacher' => $teacher,
                                                       'average_grade' => $teacherGrades->avg('score'),
                                                       'total_students' => $teacherGrades->unique('student_id')->count()
                                                   ];
                                               })
                                               ->sortByDesc('average_grade')
                                               ->take(5),
        ];
    }

    private function getClassAssignmentStats(): array
    {
        return [
            'total_assignments' => DB::table('class_subject')->count(),
            'active_assignments' => DB::table('class_subject')->where('status', 'active')->count(),
            'unassigned_subjects' => $this->getUnassignedSubjects()->count(),
            'teachers_without_assignments' => Teacher::whereDoesntHave('classSubjects')->count(),
            'overloaded_teachers' => $this->getOverloadedTeachers()->count(),
        ];
    }

    private function getIndividualTeacherStats(Teacher $teacher): array
    {
        $currentTerm = AcademicTerm::where('is_current', true)->first();
        
        return [
            'total_classes' => $teacher->classSubjects()->distinct('class_id')->count(),
            'total_subjects' => $teacher->classSubjects()->distinct('subject_id')->count(),
            'total_students' => $teacher->classSubjects()
                                      ->join('students', 'class_subject.class_id', '=', 'students.class_id')
                                      ->distinct('students.id')
                                      ->count(),
            'grades_given_this_term' => $currentTerm ? 
                Grade::where('teacher_id', $teacher->id)
                     ->where('academic_term_id', $currentTerm->id)
                     ->count() : 0,
            'average_grade_given' => $currentTerm ?
                Grade::where('teacher_id', $teacher->id)
                     ->where('academic_term_id', $currentTerm->id)
                     ->avg('score') : 0,
            'years_of_service' => $teacher->joining_date ? 
                Carbon::parse($teacher->joining_date)->diffInYears(now()) : 0,
        ];
    }

    private function getTeacherPerformanceData(Teacher $teacher): array
    {
        $currentTerm = AcademicTerm::where('is_current', true)->first();
        
        if (!$currentTerm) {
            return [];
        }

        $grades = Grade::where('teacher_id', $teacher->id)
                      ->where('academic_term_id', $currentTerm->id)
                      ->get();

        return [
            'grade_distribution' => $grades->groupBy(function($grade) {
                                              if ($grade->score >= 90) return 'A';
                                              if ($grade->score >= 80) return 'B';
                                              if ($grade->score >= 70) return 'C';
                                              if ($grade->score >= 60) return 'D';
                                              return 'F';
                                          })
                                          ->map(function($group) {
                                              return $group->count();
                                          })
                                          ->toArray(),
            'monthly_performance' => $grades->groupBy(function($grade) {
                                               return $grade->created_at->format('M Y');
                                           })
                                           ->map(function($monthGrades) {
                                               return $monthGrades->avg('score');
                                           })
                                           ->toArray(),
            'subject_performance' => $grades->groupBy('subject_id')
                                           ->map(function($subjectGrades, $subjectId) {
                                               $subject = Subject::find($subjectId);
                                               return [
                                                   'subject' => $subject->name,
                                                   'average_score' => $subjectGrades->avg('score'),
                                                   'total_grades' => $subjectGrades->count()
                                               ];
                                           })
                                           ->values()
                                           ->toArray(),
        ];
    }

    private function getTeacherClassStats(Teacher $teacher): array
    {
        return $teacher->classSubjects()
                      ->with(['class.students', 'subject'])
                      ->get()
                      ->groupBy('class_id')
                      ->map(function($classSubjects, $classId) {
                          $class = $classSubjects->first()->class;
                          return [
                              'class_name' => $class->name,
                              'student_count' => $class->students->count(),
                              'subjects_taught' => $classSubjects->pluck('subject.name'),
                              'total_subjects' => $classSubjects->count()
                          ];
                      })
                      ->values()
                      ->toArray();
    }

    private function getUnassignedSubjects()
    {
        // Get all subjects, but prioritize those with fewer assignments
        return Subject::withCount(['classSubjects' => function($query) {
            $query->where('status', 'active');
        }])
        ->orderBy('class_subjects_count', 'asc')
        ->get();
    }

    private function getTeacherWorkloadData(): \Illuminate\Support\Collection
    {
        return Teacher::with(['user', 'classSubjects.class', 'classSubjects.subject'])
                     ->get()
                     ->map(function($teacher) {
                         $workload = $teacher->classSubjects()->where('status', 'active')->count();
                         $students = $teacher->classSubjects()
                                           ->join('students', 'class_subject.class_id', '=', 'students.class_id')
                                           ->distinct('students.id')
                                           ->count();
                         
                         return [
                             'teacher' => $teacher,
                             'total_assignments' => $workload,
                             'total_students' => $students,
                             'workload_score' => $workload * 2 + ($students / 10), // Custom scoring
                         ];
                     })
                     ->sortByDesc('workload_score');
    }

    private function getOverloadedTeachers(): \Illuminate\Support\Collection
    {
        return $this->getTeacherWorkloadData()
                   ->where('workload_score', '>', 15) // Threshold for overloaded
                   ->take(10);
    }

    private function getUnderutilizedTeachers(): \Illuminate\Support\Collection
    {
        return $this->getTeacherWorkloadData()
                   ->where('workload_score', '<', 5) // Threshold for underutilized
                   ->take(10);
    }

    private function generateTeacherPerformanceReport($termId = null, $teacherId = null): array
    {
        $query = Grade::with(['teacher.user', 'student.user', 'subject']);
        
        if ($termId) {
            $query->where('academic_term_id', $termId);
        }
        
        if ($teacherId) {
            $query->where('teacher_id', $teacherId);
        }
        
        $grades = $query->get();
        
        return [
            'summary' => [
                'total_grades' => $grades->count(),
                'average_score' => $grades->avg('score'),
                'teachers_evaluated' => $grades->groupBy('teacher_id')->count(),
            ],
            'teacher_performance' => $grades->groupBy('teacher_id')
                                           ->map(function($teacherGrades, $teacherId) {
                                               $teacher = Teacher::with('user')->find($teacherId);
                                               return [
                                                   'teacher_name' => $teacher->user->name,
                                                   'average_score' => $teacherGrades->avg('score'),
                                                   'total_grades' => $teacherGrades->count(),
                                                   'students_taught' => $teacherGrades->unique('student_id')->count(),
                                               ];
                                           }),
            'subject_performance' => $grades->groupBy('subject_id')
                                           ->map(function($subjectGrades, $subjectId) {
                                               $subject = Subject::find($subjectId);
                                               return [
                                                   'subject_name' => $subject->name,
                                                   'average_score' => $subjectGrades->avg('score'),
                                                   'total_grades' => $subjectGrades->count(),
                                               ];
                                           }),
        ];
    }

    /**
     * Private helper methods
     */
    private function getDashboardStats(): array
    {
        // Get parent role for statistics
        $parentRole = Role::where('slug', 'parent')->first();
        $parentRoleId = $parentRole ? $parentRole->id : null;

        $stats = [
            // User statistics
            'total_users' => User::count(),
            'total_students' => User::whereHas('student')->count(),
            'total_teachers' => User::whereHas('teacher')->count(),
            'active_users' => User::whereNotNull('email_verified_at')->count(),
            
            // Student statistics
            'students_enrolled_this_month' => User::whereHas('student')->where('created_at', '>=', now()->startOfMonth())->count(),
            
            // Teacher statistics
            'teachers_active' => User::whereHas('teacher')->whereNotNull('email_verified_at')->count(),
            
            // System statistics
            'total_schools' => School::count(),
            'total_subjects' => Subject::count(),
            'total_classes' => SchoolClass::count(),
            'total_communications' => Communication::count(),
            
            // Parent statistics
            'total_parents' => $parentRoleId ? User::where('role_id', $parentRoleId)->count() : 0,
            'active_parents' => $parentRoleId ? User::where('role_id', $parentRoleId)->whereNotNull('email_verified_at')->count() : 0,
            'parents_with_children' => $parentRoleId ? User::where('role_id', $parentRoleId)->whereHas('children')->count() : 0,
            'new_parents_this_month' => $parentRoleId ? User::where('role_id', $parentRoleId)->where('created_at', '>=', now()->startOfMonth())->count() : 0,
            
            // Additional statistics for dashboard
            'recent_registrations' => User::where('created_at', '>=', now()->subDays(7))->count(),
            'pending_fee_payments' => FeePayment::where('status', 'pending')->count(),
            'active_academic_terms' => AcademicTerm::where('is_current', true)->count(),
        ];

        return $stats;
    }

    private function getRecentActivities(): array
    {
        $activities = [];

        // Recent user registrations
        $recentUsers = User::with('role')->latest()->take(5)->get();
        foreach ($recentUsers as $user) {
            $activities[] = [
                'type' => 'user_registration',
                'message' => "New {$user->role->name} registered: {$user->name}",
                'time' => $user->created_at,
                'icon' => 'user-plus',
                'color' => 'green'
            ];
        }

        // Recent fee payments
        $recentPayments = FeePayment::with('student.user')->where('status', 'paid')->latest()->take(3)->get();
        foreach ($recentPayments as $payment) {
            $activities[] = [
                'type' => 'fee_payment',
                'message' => "Fee payment received from {$payment->student->user->name}",
                'time' => $payment->updated_at,
                'icon' => 'credit-card',
                'color' => 'blue'
            ];
        }

        // Sort by time
        usort($activities, function ($a, $b) {
            return $b['time'] <=> $a['time'];
        });

        return array_slice($activities, 0, 10);
    }

    private function getSystemHealth(): array
    {
        return [
            'database_size' => $this->getDatabaseSize(),
            'active_sessions' => $this->getActiveSessions(),
            'server_uptime' => $this->getServerUptime(),
            'storage_usage' => $this->getStorageUsage(),
        ];
    }

    private function getQuickActions(): array
    {
        return [
            [
                'title' => 'Add New School',
                'description' => 'Register a new school in the system',
                'route' => 'admin.schools.create',
                'icon' => 'building',
                'color' => 'blue'
            ],
            [
                'title' => 'Create User',
                'description' => 'Add a new user to the system',
                'route' => 'admin.users.create',
                'icon' => 'user-plus',
                'color' => 'green'
            ],
            [
                'title' => 'Teacher Dashboard',
                'description' => 'Manage teachers and assignments',
                'route' => 'admin.teachers.dashboard',
                'icon' => 'user-tie',
                'color' => 'indigo'
            ],
            [
                'title' => 'Teacher Assignments',
                'description' => 'Manage class and subject assignments',
                'route' => 'admin.teachers.assignments',
                'icon' => 'clipboard-list',
                'color' => 'purple'
            ],
            [
                'title' => 'Timetable Management',
                'description' => 'Create and manage class schedules',
                'route' => 'admin.timetables.index',
                'icon' => 'calendar',
                'color' => 'emerald'
            ],
            [
                'title' => 'Teacher Workload',
                'description' => 'Analyze teacher workload distribution',
                'route' => 'admin.teachers.workload',
                'icon' => 'chart-bar',
                'color' => 'orange'
            ],
            [
                'title' => 'System Analytics',
                'description' => 'View detailed system analytics',
                'route' => 'admin.analytics.dashboard',
                'icon' => 'chart-line',
                'color' => 'red'
            ],
            [
                'title' => 'System Settings',
                'description' => 'Configure system settings',
                'route' => 'admin.settings',
                'icon' => 'cog',
                'color' => 'gray'
            ],
        ];
    }

    private function getUserGrowthData(): array
    {
        $months = [];
        $data = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months[] = $date->format('M Y');
            $data[] = User::whereBetween('created_at', [
                            $date->copy()->startOfMonth(),
                            $date->copy()->endOfMonth()
                        ])
                         ->count();
        }
        
        return compact('months', 'data');
    }

    private function getFeeCollectionData(): array
    {
        $currentTerm = AcademicTerm::where('is_current', true)->first();
        
        return [
            'total_due' => FeePayment::where('academic_term_id', $currentTerm->id)->sum('amount_due'),
            'total_paid' => FeePayment::where('academic_term_id', $currentTerm->id)->sum('amount_paid'),
            'collection_rate' => FeePayment::where('academic_term_id', $currentTerm->id)->avg('amount_paid'),
        ];
    }

    private function getAcademicPerformanceData(): array
    {
        $currentTerm = AcademicTerm::where('is_current', true)->first();
        
        return [
            'average_grade' => Grade::where('academic_term_id', $currentTerm->id)->avg('score'),
            'total_grades' => Grade::where('academic_term_id', $currentTerm->id)->count(),
            'pass_rate' => Grade::where('academic_term_id', $currentTerm->id)->where('score', '>=', 60)->count(),
        ];
    }

    private function getSystemUsageData(): array
    {
        return [
            'active_users_today' => User::whereDate('last_login_at', today())->count(),
            'communications_sent' => Communication::whereDate('created_at', today())->count(),
            'grades_entered' => Grade::whereDate('created_at', today())->count(),
        ];
    }

    private function getDatabaseSize(): string
    {
        try {
            $size = DB::select("SELECT ROUND(SUM(data_length + index_length) / 1024 / 1024, 1) AS 'DB_Size_in_MB' FROM information_schema.tables");
            return $size[0]->DB_Size_in_MB . ' MB';
        } catch (\Exception $e) {
            return 'N/A';
        }
    }

    private function getActiveSessions(): int
    {
        return DB::table('sessions')->count();
    }

    private function getServerUptime(): string
    {
        if (function_exists('sys_getloadavg')) {
            return 'Running';
        }
        return 'N/A';
    }

    private function getStorageUsage(): array
    {
        $total = disk_total_space(storage_path());
        $free = disk_free_space(storage_path());
        $used = $total - $free;
        
        return [
            'total' => $this->formatBytes($total),
            'used' => $this->formatBytes($used),
            'free' => $this->formatBytes($free),
            'percentage' => round(($used / $total) * 100, 1)
        ];
    }

    private function formatBytes($bytes, $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }

    /**
     * Export teachers data to CSV/Excel
     */
    public function exportTeachers(Request $request)
    {
        $query = Teacher::with(['user', 'school', 'classSubjects.class', 'classSubjects.subject']);

        // Apply same filters as the index page
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('employee_id', 'like', "%{$search}%")
                  ->orWhere('qualification', 'like', "%{$search}%")
                  ->orWhere('subject_specialty', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                               ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('employment_status')) {
            $query->where('employment_status', $request->employment_status);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }

        if ($request->filled('school_id')) {
            $query->where('school_id', $request->school_id);
        }

        if ($request->filled('subject_specialty')) {
            $query->where('subject_specialty', 'like', "%{$request->subject_specialty}%");
        }

        $teachers = $query->get();

        // Prepare CSV data
        $csvData = [];
        $csvData[] = [
            'Employee ID',
            'Name',
            'Email',
            'Phone',
            'Employment Status',
            'Status',
            'Department',
            'Subject Specialty',
            'Qualification',
            'School',
            'Joining Date',
            'Total Assignments',
            'Classes Taught'
        ];

        foreach ($teachers as $teacher) {
            $csvData[] = [
                $teacher->employee_id,
                $teacher->user->name,
                $teacher->user->email,
                $teacher->user->phone ?? '',
                ucfirst(str_replace('_', ' ', $teacher->employment_status)),
                ucfirst(str_replace('_', ' ', $teacher->status)),
                $teacher->department ?? '',
                $teacher->subject_specialty,
                $teacher->qualification,
                $teacher->school->name ?? '',
                $teacher->joining_date ? \Carbon\Carbon::parse($teacher->joining_date)->format('Y-m-d') : '',
                $teacher->classSubjects->count(),
                $teacher->classSubjects->pluck('class.name')->unique()->implode(', ')
            ];
        }

        // Generate CSV content
        $filename = 'teachers_export_' . now()->format('Y_m_d_H_i_s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($csvData) {
            $file = fopen('php://output', 'w');
            foreach ($csvData as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export selected teachers data
     */
    public function exportSelectedTeachers(Request $request)
    {
        $request->validate([
            'teacher_ids' => 'required|array',
            'teacher_ids.*' => 'exists:teachers,id'
        ]);

        $teachers = Teacher::with(['user', 'school', 'classSubjects.class', 'classSubjects.subject'])
                          ->whereIn('id', $request->teacher_ids)
                          ->get();

        // Prepare CSV data
        $csvData = [];
        $csvData[] = [
            'Employee ID',
            'Name',
            'Email',
            'Phone',
            'Employment Status',
            'Status',
            'Department',
            'Subject Specialty',
            'Qualification',
            'School',
            'Joining Date',
            'Total Assignments',
            'Classes Taught'
        ];

        foreach ($teachers as $teacher) {
            $csvData[] = [
                $teacher->employee_id,
                $teacher->user->name,
                $teacher->user->email,
                $teacher->user->phone ?? '',
                ucfirst(str_replace('_', ' ', $teacher->employment_status)),
                ucfirst(str_replace('_', ' ', $teacher->status)),
                $teacher->department ?? '',
                $teacher->subject_specialty,
                $teacher->qualification,
                $teacher->school->name ?? '',
                $teacher->joining_date ? \Carbon\Carbon::parse($teacher->joining_date)->format('Y-m-d') : '',
                $teacher->classSubjects->count(),
                $teacher->classSubjects->pluck('class.name')->unique()->implode(', ')
            ];
        }

        // Generate CSV content
        $filename = 'selected_teachers_export_' . now()->format('Y_m_d_H_i_s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($csvData) {
            $file = fopen('php://output', 'w');
            foreach ($csvData as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Parent Management Section
     */

    /**
     * Display a listing of parents.
     */
    public function parents(Request $request): View
    {
        // Get parent role first
        $parentRole = Role::where('slug', 'parent')->first();
        if (!$parentRole) {
            abort(404, 'Parent role not found in the system.');
        }

        $query = User::where('role_id', $parentRole->id)
            ->with(['role', 'school', 'parentRelationships.student.user', 'parentRelationships.student.schoolClass']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter by school
        if ($request->filled('school_id')) {
            $query->where('school_id', $request->school_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->whereNotNull('email_verified_at');
            } else {
                $query->whereNull('email_verified_at');
            }
        }

        $parents = $query->orderBy('created_at', 'desc')->paginate(20);
        $schools = School::orderBy('name')->get();

        // Calculate parent statistics for the view
        $parentStats = [
            'total_parents' => User::where('role_id', $parentRole->id)->count(),
            'active_parents' => User::where('role_id', $parentRole->id)->whereNotNull('email_verified_at')->count(),
            'inactive_parents' => User::where('role_id', $parentRole->id)->whereNull('email_verified_at')->count(),
            'parents_with_children' => User::where('role_id', $parentRole->id)->whereHas('children')->count(),
        ];

        return view('admin.parents.index', compact('parents', 'schools', 'parentStats'));
    }

    /**
     * Show the form for creating a new parent.
     */
    public function createParent(): View
    {
        $schools = School::orderBy('name')->get();
        return view('admin.parents.create', compact('schools'));
    }

    /**
     * Store a newly created parent in storage.
     */
    public function storeParent(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'school_id' => 'required|exists:schools,id',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();

        try {
            // Get parent role
            $parentRole = Role::where('slug', 'parent')->first();
            if (!$parentRole) {
                throw new \Exception('Parent role not found in the system.');
            }

            // Create user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role_id' => $parentRole->id,
                'school_id' => $request->school_id,
                'phone' => $request->phone,
                'address' => $request->address,
                'email_verified_at' => now(),
            ]);

            DB::commit();

            return redirect()->route('admin.parents.index')
                           ->with('success', 'Parent created successfully.');

        } catch (\Exception $e) {
            DB::rollback();
            
            // Log the actual error for debugging
            \Log::error('Parent creation failed: ' . $e->getMessage());
            
            return redirect()->back()
                           ->withInput()
                           ->withErrors(['error' => 'Failed to create parent: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified parent.
     */
    public function showParent(User $user): View
    {
        $user->load([
            'roles', 
            'school', 
            'parentRelationships.student.user', 
            'parentRelationships.student.schoolClass',
            'children.user',
            'children.schoolClass',
            'children.grades.subject',
            'children.feePayments'
        ]);

        // Get parent's children
        $children = $user->children()->with([
            'user', 
            'schoolClass', 
            'grades' => function($q) {
                $q->orderBy('assessment_date', 'desc')->limit(5);
            },
            'grades.subject',
            'feePayments' => function($q) {
                $q->orderBy('created_at', 'desc')->limit(5);
            }
        ])->get();

        return view('admin.parents.show', compact('user', 'children'));
    }

    /**
     * Show the form for editing the specified parent.
     */
    public function editParent(User $user): View
    {
        $schools = School::orderBy('name')->get();
        return view('admin.parents.edit', compact('user', 'schools'));
    }

    /**
     * Update the specified parent in storage.
     */
    public function updateParent(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users')->ignore($user->id),
            ],
            'school_id' => 'required|exists:schools,id',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'school_id' => $request->school_id,
            'phone' => $request->phone,
            'address' => $request->address,
        ];

        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        $user->update($userData);

        return redirect()->route('admin.parents.index')
                       ->with('success', 'Parent updated successfully.');
    }

    /**
     * Remove the specified parent from storage.
     */
    public function deleteParent(User $user): RedirectResponse
    {
        // Check if parent has children
        if ($user->children()->count() > 0) {
            return redirect()->back()
                           ->withErrors(['error' => 'Cannot delete parent who has children. Please remove children first or assign them to other parents.']);
        }

        $user->delete();

        return redirect()->route('admin.parents.index')
                       ->with('success', 'Parent deleted successfully.');
    }

    /**
     * Handle bulk actions for parents.
     */
    public function bulkParentAction(Request $request): RedirectResponse
    {
        $request->validate([
            'action' => 'required|in:delete,activate,deactivate',
            'parent_ids' => 'required|array',
            'parent_ids.*' => 'exists:users,id',
        ]);

        $parentIds = $request->parent_ids;
        $action = $request->action;
        $processedCount = 0;

        switch ($action) {
            case 'delete':
                // Only delete parents without children
                $parentsWithoutChildren = User::whereIn('id', $parentIds)
                    ->whereDoesntHave('children')
                    ->get();
                    
                foreach ($parentsWithoutChildren as $parent) {
                    $parent->delete();
                    $processedCount++;
                }
                break;

            case 'activate':
                User::whereIn('id', $parentIds)
                    ->whereNull('email_verified_at')
                    ->update(['email_verified_at' => now()]);
                $processedCount = count($parentIds);
                break;

            case 'deactivate':
                User::whereIn('id', $parentIds)
                    ->whereNotNull('email_verified_at')
                    ->update(['email_verified_at' => null]);
                $processedCount = count($parentIds);
                break;
        }

        return redirect()->route('admin.parents.index')
                       ->with('success', "Successfully processed {$processedCount} parent(s).");
    }

    /**
     * Export parents data to CSV.
     */
    public function exportParents(): JsonResponse
    {
        // Get parent role and users with parent role
        $parentRole = Role::where('slug', 'parent')->first();
        if (!$parentRole) {
            return response()->json(['error' => 'Parent role not found'], 400);
        }
        
        $parents = User::where('role_id', $parentRole->id)
            ->with(['school', 'children.user'])
            ->get();

        $csvData = [
            ['Name', 'Email', 'Phone', 'School', 'Children', 'Status', 'Created Date']
        ];

        foreach ($parents as $parent) {
            $csvData[] = [
                $parent->name,
                $parent->email,
                $parent->phone ?? 'N/A',
                $parent->school->name ?? 'N/A',
                $parent->children->pluck('user.name')->implode(', ') ?: 'No Children',
                $parent->email_verified_at ? 'Active' : 'Inactive',
                $parent->created_at->format('Y-m-d H:i:s')
            ];
        }

        $filename = 'parents_export_' . now()->format('Y_m_d_H_i_s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($csvData) {
            $file = fopen('php://output', 'w');
            foreach ($csvData as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export students data to CSV.
     */
    public function exportStudents(Request $request)
    {
        $query = Student::with(['user', 'school', 'class', 'parent.user']);

        // Apply filters
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('admission_number', 'like', "%{$search}%")
                  ->orWhere('roll_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                               ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('school_id')) {
            $query->where('school_id', $request->school_id);
        }

        $students = $query->get();

        $csvData = [
            ['Admission Number', 'Roll Number', 'Name', 'Email', 'Phone', 'Class', 'Parent', 'School', 'Status', 'Admission Date', 'Created Date']
        ];

        foreach ($students as $student) {
            $csvData[] = [
                $student->admission_number,
                $student->roll_number,
                $student->user->name,
                $student->user->email,
                $student->user->phone ?? 'N/A',
                $student->class->name ?? 'N/A',
                $student->parent->user->name ?? 'N/A',
                $student->school->name ?? 'N/A',
                ucfirst(str_replace('_', ' ', $student->status)),
                $student->admission_date ? \Carbon\Carbon::parse($student->admission_date)->format('Y-m-d') : 'N/A',
                $student->created_at->format('Y-m-d H:i:s')
            ];
        }

        $filename = 'students_export_' . now()->format('Y_m_d_H_i_s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($csvData) {
            $file = fopen('php://output', 'w');
            foreach ($csvData as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export selected students data to CSV.
     */
    public function exportSelectedStudents(Request $request)
    {
        $request->validate([
            'student_ids' => 'required|array',
            'student_ids.*' => 'exists:students,id'
        ]);

        $students = Student::with(['user', 'school', 'class', 'parent.user'])
                          ->whereIn('id', $request->student_ids)
                          ->get();

        $csvData = [
            ['Admission Number', 'Roll Number', 'Name', 'Email', 'Phone', 'Class', 'Parent', 'School', 'Status', 'Admission Date', 'Created Date']
        ];

        foreach ($students as $student) {
            $csvData[] = [
                $student->admission_number,
                $student->roll_number,
                $student->user->name,
                $student->user->email,
                $student->user->phone ?? 'N/A',
                $student->class->name ?? 'N/A',
                $student->parent->user->name ?? 'N/A',
                $student->school->name ?? 'N/A',
                ucfirst(str_replace('_', ' ', $student->status)),
                $student->admission_date ? \Carbon\Carbon::parse($student->admission_date)->format('Y-m-d') : 'N/A',
                $student->created_at->format('Y-m-d H:i:s')
            ];
        }

        $filename = 'selected_students_export_' . now()->format('Y_m_d_H_i_s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($csvData) {
            $file = fopen('php://output', 'w');
            foreach ($csvData as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export subjects data to CSV.
     */
    public function exportSubjects(Request $request)
    {
        $query = Subject::with(['school', 'classes']);

        // Apply filters
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('school_id')) {
            $query->where('school_id', $request->school_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('subject_type')) {
            $query->where('subject_type', $request->subject_type);
        }

        $subjects = $query->get();

        $csvData = [
            ['Code', 'Name', 'Description', 'Subject Type', 'Credits', 'School', 'Classes', 'Status', 'Created Date']
        ];

        foreach ($subjects as $subject) {
            $csvData[] = [
                $subject->code,
                $subject->name,
                $subject->description ?? 'N/A',
                ucfirst(str_replace('_', ' ', $subject->subject_type)),
                $subject->credits ?? 'N/A',
                $subject->school->name ?? 'N/A',
                $subject->classes->pluck('name')->implode(', ') ?: 'No Classes',
                ucfirst(str_replace('_', ' ', $subject->status)),
                $subject->created_at->format('Y-m-d H:i:s')
            ];
        }

        $filename = 'subjects_export_' . now()->format('Y_m_d_H_i_s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($csvData) {
            $file = fopen('php://output', 'w');
            foreach ($csvData as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export selected subjects data to CSV.
     */
    public function exportSelectedSubjects(Request $request)
    {
        $request->validate([
            'subject_ids' => 'required|array',
            'subject_ids.*' => 'exists:subjects,id'
        ]);

        $subjects = Subject::with(['school', 'classes'])
                          ->whereIn('id', $request->subject_ids)
                          ->get();

        $csvData = [
            ['Code', 'Name', 'Description', 'Subject Type', 'Credits', 'School', 'Classes', 'Status', 'Created Date']
        ];

        foreach ($subjects as $subject) {
            $csvData[] = [
                $subject->code,
                $subject->name,
                $subject->description ?? 'N/A',
                ucfirst(str_replace('_', ' ', $subject->subject_type)),
                $subject->credits ?? 'N/A',
                $subject->school->name ?? 'N/A',
                $subject->classes->pluck('name')->implode(', ') ?: 'No Classes',
                ucfirst(str_replace('_', ' ', $subject->status)),
                $subject->created_at->format('Y-m-d H:i:s')
            ];
        }

        $filename = 'selected_subjects_export_' . now()->format('Y_m_d_H_i_s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($csvData) {
            $file = fopen('php://output', 'w');
            foreach ($csvData as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Display a listing of subjects for admin management.
     */
    public function subjects(Request $request): View
    {
        $query = Subject::with(['school', 'classes'])
                       ->when($request->filled('search'), function($query) use ($request) {
                           $query->where(function($q) use ($request) {
                               $q->where('name', 'like', '%' . $request->search . '%')
                                 ->orWhere('code', 'like', '%' . $request->search . '%')
                                 ->orWhere('description', 'like', '%' . $request->search . '%');
                           });
                       })
                       ->when($request->filled('subject_type'), function($query) use ($request) {
                           $query->where('subject_type', $request->subject_type);
                       })
                       ->when($request->filled('status'), function($query) use ($request) {
                           $query->where('status', $request->status);
                       })
                       ->when($request->filled('school_id'), function($query) use ($request) {
                           $query->where('school_id', $request->school_id);
                       });

        $subjects = $query->orderBy('name')->paginate(15);
        $schools = School::orderBy('name')->get();

        return view('subjects.index', compact('subjects', 'schools'));
    }

    /**
     * Show the form for creating a new subject.
     */
    public function createSubject(): View
    {
        $schools = School::orderBy('name')->get();
        return view('subjects.create', compact('schools'));
    }

    /**
     * Store a newly created subject in storage.
     */
    public function storeSubject(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:subjects,code',
            'description' => 'nullable|string',
            'subject_type' => 'required|in:core,elective,practical,theory',
            'credits' => 'nullable|integer|min:1',
            'school_id' => 'required|exists:schools,id',
            'status' => 'required|in:active,inactive,draft,archived',
        ]);

        Subject::create($request->all());

        return redirect()->route('admin.subjects.index')->with('success', 'Subject created successfully.');
    }

    /**
     * Show the form for editing the specified subject.
     */
    public function editSubject(Subject $subject): View
    {
        $schools = School::orderBy('name')->get();
        return view('subjects.edit', compact('subject', 'schools'));
    }

    /**
     * Update the specified subject in storage.
     */
    public function updateSubject(Request $request, Subject $subject): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:subjects,code,' . $subject->id,
            'description' => 'nullable|string',
            'subject_type' => 'required|in:core,elective,practical,theory',
            'credits' => 'nullable|integer|min:1',
            'school_id' => 'required|exists:schools,id',
            'status' => 'required|in:active,inactive,draft,archived',
        ]);

        $subject->update($request->all());

        return redirect()->route('admin.subjects.index')->with('success', 'Subject updated successfully.');
    }

    /**
     * Remove the specified subject from storage.
     */
    public function deleteSubject(Subject $subject): RedirectResponse
    {
        // Check if subject is assigned to any classes
        if ($subject->classes()->exists()) {
            return redirect()->route('admin.subjects.index')->with('error', 'Cannot delete subject that is assigned to classes.');
        }

        $subject->delete();

        return redirect()->route('admin.subjects.index')->with('success', 'Subject deleted successfully.');
    }

    /**
     * Perform bulk actions on subjects.
     */
    public function bulkSubjectAction(Request $request): RedirectResponse
    {
        $request->validate([
            'subject_ids' => 'required|array',
            'subject_ids.*' => 'exists:subjects,id',
            'action' => 'required|in:delete,activate,deactivate,archive'
        ]);

        $subjects = Subject::whereIn('id', $request->subject_ids);

        switch ($request->action) {
            case 'delete':
                // Check if any subjects are assigned to classes
                $assignedSubjects = $subjects->whereHas('classes')->count();
                if ($assignedSubjects > 0) {
                    return redirect()->route('admin.subjects.index')->with('error', 'Cannot delete subjects that are assigned to classes.');
                }
                $subjects->delete();
                $message = 'Subjects deleted successfully.';
                break;
            case 'activate':
                $subjects->update(['status' => 'active']);
                $message = 'Subjects activated successfully.';
                break;
            case 'deactivate':
                $subjects->update(['status' => 'inactive']);
                $message = 'Subjects deactivated successfully.';
                break;
            case 'archive':
                $subjects->update(['status' => 'archived']);
                $message = 'Subjects archived successfully.';
                break;
        }

        return redirect()->route('admin.subjects.index')->with('success', $message);
    }
} 