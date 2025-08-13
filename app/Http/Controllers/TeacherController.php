<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\User;
use App\Models\Role;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class TeacherController extends Controller
{
    public function index(): View
    {
        $teachers = Teacher::with(['user', 'school'])->paginate(10);
        return view('teachers.index', compact('teachers'));
    }

    public function create(): View
    {
        $roles = Role::where('slug', 'subject_teacher')->get();
        return view('teachers.create', compact('roles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'phone_number' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'employee_id' => 'required|string|unique:teachers',
            'qualification' => 'required|string',
            'subject_specialty' => 'required|string',
            'joining_date' => 'required|date',
            'salary' => 'nullable|numeric|min:0',
            'employment_status' => 'required|in:full_time,part_time,contract,substitute',
            'department' => 'nullable|string|max:255',
            'certifications' => 'nullable|string',
            'specializations' => 'nullable|string',
        ]);

        // Get teacher role - default to subject_teacher
        $teacherRole = Role::where('slug', 'subject_teacher')->first();
        
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role_id' => $teacherRole->id,
            'phone_number' => $request->phone_number,
            'address' => $request->address,
            'school_id' => Auth::user()->school_id, // Assign to same school as creator
        ]);

        $user->teacher()->create([
            'employee_id' => $request->employee_id,
            'qualification' => $request->qualification,
            'subject_specialty' => $request->subject_specialty,
            'joining_date' => $request->joining_date,
            'school_id' => Auth::user()->school_id,
            'salary' => $request->salary,
            'employment_status' => $request->employment_status,
            'department' => $request->department,
            'certifications' => $request->certifications,
            'specializations' => $request->specializations,
        ]);

        // Redirect based on user role
        if (Auth::user()->hasRole('super_admin')) {
            return redirect()->route('admin.teachers.index')
                ->with('success', 'Teacher created successfully.');
        }
        
        return redirect()->route('teachers.index')
            ->with('success', 'Teacher created successfully.');
    }

    public function show(Teacher $teacher): View
    {
        $teacher->load(['user', 'school', 'classSubjects.class', 'classSubjects.subject']);
        return view('teachers.show', compact('teacher'));
    }

    public function edit(Teacher $teacher): View
    {
        return view('teachers.edit', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $teacher->user_id,
            'phone_number' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'employee_id' => 'required|string|unique:teachers,employee_id,' . $teacher->id,
            'qualification' => 'required|string',
            'subject_specialty' => 'required|string',
            'joining_date' => 'required|date',
            'salary' => 'nullable|numeric|min:0',
            'employment_status' => 'required|in:full_time,part_time,contract,substitute',
            'status' => 'required|in:active,inactive,on_leave,terminated',
            'department' => 'nullable|string|max:255',
            'certifications' => 'nullable|string',
            'specializations' => 'nullable|string',
        ]);

        // Update user information
        $teacher->user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'address' => $request->address,
        ]);

        // Update teacher information
        $teacher->update([
            'employee_id' => $request->employee_id,
            'qualification' => $request->qualification,
            'subject_specialty' => $request->subject_specialty,
            'joining_date' => $request->joining_date,
            'salary' => $request->salary,
            'employment_status' => $request->employment_status,
            'status' => $request->status,
            'department' => $request->department,
            'certifications' => $request->certifications,
            'specializations' => $request->specializations,
        ]);

        // Redirect based on user role
        if (Auth::user()->hasRole('super_admin')) {
            return redirect()->route('admin.teachers.show', $teacher)
                ->with('success', 'Teacher updated successfully.');
        }
        
        return redirect()->route('teachers.show', $teacher)
            ->with('success', 'Teacher updated successfully.');
    }

    public function destroy(Teacher $teacher): RedirectResponse
    {
        $teacher->user->delete(); // This will cascade delete the teacher record
        // Redirect based on user role
        if (Auth::user()->hasRole('super_admin')) {
            return redirect()->route('admin.teachers.index')
                ->with('success', 'Teacher deleted successfully.');
        }
        
        return redirect()->route('teachers.index')
            ->with('success', 'Teacher deleted successfully.');
    }

    /**
     * Show the teacher dashboard.
     */
    public function dashboard(): View
    {
        $teacher = Auth::user()->teacher;
        
        if (!$teacher) {
            abort(403, 'Access denied. You must be a teacher to view this page.');
        }

        // Get basic stats with error handling
        try {
            $stats = [
                'total_classes' => $teacher->classes()->count(),
                'total_students' => $teacher->students()->distinct()->count(),
                'class_teacher_classes' => $teacher->classesAsClassTeacher()->count(),
                'total_subjects' => $teacher->subjects()->count(),
            ];
        } catch (\Exception $e) {
            $stats = [
                'total_classes' => 0,
                'total_students' => 0,
                'class_teacher_classes' => 0,
                'total_subjects' => 0,
            ];
        }

        // Get recent grades with error handling
        try {
            $recentGrades = $teacher->grades()
                ->with(['student.user', 'subject', 'assessmentType'])
                ->latest()
                ->limit(5)
                ->get();
        } catch (\Exception $e) {
            $recentGrades = collect();
        }

        // Get upcoming timetable with error handling
        try {
            $upcomingClasses = $teacher->timetables()
                ->with(['class', 'subject'])
                ->where('is_active', true)
                ->where('day_of_week', now()->dayOfWeek)
                ->where('start_time', '>', now()->format('H:i:s'))
                ->orderBy('start_time')
                ->limit(3)
                ->get();
        } catch (\Exception $e) {
            $upcomingClasses = collect();
        }

        // Check if teacher needs profile completion
        $needsProfileCompletion = $this->needsProfileCompletion($teacher);
        
        return view('teachers.enhanced-dashboard', compact('stats', 'recentGrades', 'upcomingClasses', 'teacher', 'needsProfileCompletion'));
    }

    /**
     * Show the teacher profile.
     */
    public function profile(): View
    {
        $teacher = Auth::user()->teacher;
        
        if (!$teacher) {
            abort(403, 'Access denied. You must be a teacher to view this page.');
        }

        $teacher->load(['user', 'school', 'classSubjects.class', 'classSubjects.subject']);
        
        return view('teachers.profile', compact('teacher'));
    }

    /**
     * Update the teacher profile.
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $teacher = Auth::user()->teacher;
        
        if (!$teacher) {
            abort(403, 'Access denied. You must be a teacher to update profile.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $teacher->user_id,
            'phone_number' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'qualification' => 'required|string',
            'subject_specialty' => 'required|string',
            'certifications' => 'nullable|string',
            'specializations' => 'nullable|string',
        ]);

        // Update user information
        $teacher->user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'address' => $request->address,
        ]);

        // Update teacher information
        $teacher->update([
            'qualification' => $request->qualification,
            'subject_specialty' => $request->subject_specialty,
            'certifications' => $request->certifications,
            'specializations' => $request->specializations,
        ]);

        return redirect()->route('teacher.profile')
            ->with('success', 'Profile updated successfully.');
    }

    public function myClasses(): View
    {
        $teacher = Auth::user()->teacher;
        
        if (!$teacher) {
            abort(403, 'Access denied. You must be a teacher to view this page.');
        }

        // Get classes assigned to this teacher through class_subject table
        $assignedClasses = $teacher->classSubjects()
            ->with(['class', 'subject', 'class.students'])
            ->where('status', 'active')
            ->get()
            ->groupBy('class_id');

        // Get classes where this teacher is the class teacher
        $classTeacherClasses = $teacher->classesAsClassTeacher()
            ->with(['students', 'subjects'])
            ->where('status', 'active')
            ->get();

        return view('teachers.my-classes', compact('assignedClasses', 'classTeacherClasses'));
    }

    public function myTimetable(): View
    {
        $teacher = Auth::user()->teacher;
        
        if (!$teacher) {
            abort(403, 'Access denied. You must be a teacher to view this page.');
        }

        $timetable = $teacher->timetables()
            ->with(['class', 'subject', 'academicTerm'])
            ->where('is_active', true)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get()
            ->groupBy('day_of_week');

        return view('teachers.timetable', compact('timetable'));
    }

    public function myStudents(): View
    {
        $teacher = Auth::user()->teacher;
        
        if (!$teacher) {
            abort(403, 'Access denied. You must be a teacher to view this page.');
        }

        // Get students from classes where teacher teaches subjects
        $subjectStudents = $teacher->classSubjects()
            ->with(['class.students.user', 'subject'])
            ->where('status', 'active')
            ->get()
            ->pluck('class.students')
            ->flatten()
            ->unique('id');

        // Get students from classes where teacher is class teacher
        $classStudents = $teacher->classesAsClassTeacher()
            ->with(['students.user'])
            ->where('status', 'active')
            ->get()
            ->pluck('students')
            ->flatten();

        $allStudents = $subjectStudents->merge($classStudents)->unique('id');

        return view('teachers.students', compact('allStudents'));
    }

    public function showStudent(\App\Models\Student $student): View
    {
        $teacher = Auth::user()->teacher;
        
        if (!$teacher) {
            abort(403, 'Access denied. You must be a teacher to view this page.');
        }

        // Verify teacher has access to this student
        $hasAccess = $teacher->classSubjects()
            ->whereHas('class.students', function($query) use ($student) {
                $query->where('student_id', $student->id);
            })
            ->exists() || 
            $teacher->classesAsClassTeacher()
            ->whereHas('students', function($query) use ($student) {
                $query->where('student_id', $student->id);
            })
            ->exists();

        if (!$hasAccess) {
            abort(403, 'Access denied. You do not have access to this student.');
        }

        $student->load(['user', 'schoolClass', 'grades.subject', 'attendances']);

        return view('teachers.student-profile', compact('student'));
    }

    /**
     * Show teacher's subjects.
     */
    public function subjects(): View
    {
        $teacher = Auth::user()->teacher;
        
        if (!$teacher) {
            abort(403, 'Access denied. You must be a teacher to view this page.');
        }

        // Get teacher's assigned subjects with pagination
        $subjects = $teacher->subjects()
            ->with(['classSubjects.class'])
            ->paginate(10);

        // Load students count for each subject
        foreach ($subjects as $subject) {
            $subject->students_count = $subject->classes()
                ->withCount('students')
                ->get()
                ->sum('students_count');
        }

        // Get all classes this teacher is involved with
        $classes = $teacher->classes()
            ->with(['subjects'])
            ->get();

        return view('teachers.subjects', compact('subjects', 'classes'));
    }

    public function showSubject(Subject $subject): View
    {
        $teacher = Auth::user()->teacher;
        
        if (!$teacher) {
            abort(403, 'Access denied. You must be a teacher to view this page.');
        }

        // Verify teacher is assigned to this subject
        if (!$teacher->subjects()->where('subjects.id', $subject->id)->exists()) {
            abort(403, 'Access denied. You are not assigned to this subject.');
        }

        $subject->load(['classSubjects.class.students']);

        // Calculate total students for this subject
        $totalStudents = $subject->classSubjects->sum(function($classSubject) {
            return $classSubject->class->students->count();
        });

        // Get recent grades for this subject
        $recentGrades = \App\Models\Grade::where('subject_id', $subject->id)
            ->whereHas('classSubject', function($query) use ($teacher) {
                $query->where('teacher_id', $teacher->id);
            })
            ->with(['student.user', 'assessmentType'])
            ->latest()
            ->limit(10)
            ->get();

        return view('teachers.subjects.show', compact('subject', 'totalStudents', 'recentGrades'));
    }

    public function subjectStudents(Subject $subject): View
    {
        $teacher = Auth::user()->teacher;
        
        if (!$teacher) {
            abort(403, 'Access denied. You must be a teacher to view this page.');
        }

        // Verify teacher is assigned to this subject
        if (!$teacher->subjects()->where('subjects.id', $subject->id)->exists()) {
            abort(403, 'Access denied. You are not assigned to this subject.');
        }

        $students = $subject->students()
            ->with(['user', 'schoolClass'])
            ->paginate(20);

        return view('teachers.subject-students', compact('subject', 'students'));
    }

    public function profileComplete(): View
    {
        $teacher = Auth::user()->teacher;
        
        if (!$teacher) {
            abort(403, 'Access denied. You must be a teacher to access this page.');
        }

        return view('teachers.profile-complete', compact('teacher'));
    }

    public function storeProfileComplete(Request $request): RedirectResponse
    {
        $teacher = Auth::user()->teacher;
        
        if (!$teacher) {
            abort(403, 'Access denied. You must be a teacher to complete profile.');
        }

        $request->validate([
            'phone_number' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'qualification' => 'required|string|max:255',
            'subject_specialty' => 'required|string|max:255',
            'certifications' => 'nullable|string',
            'specializations' => 'nullable|string',
        ]);

        // Update user information
        $teacher->user->update([
            'phone_number' => $request->phone_number,
            'address' => $request->address,
        ]);

        // Update teacher information
        $teacher->update([
            'qualification' => $request->qualification,
            'subject_specialty' => $request->subject_specialty,
            'certifications' => $request->certifications,
            'specializations' => $request->specializations,
        ]);

        return redirect()->route('teacher.dashboard')
            ->with('success', 'Profile completed successfully.');
    }

    /**
     * Attendance management methods
     */
    public function attendanceIndex(Request $request): View
    {
        $teacher = Auth::user()->teacher;
        
        if (!$teacher) {
            abort(403, 'Access denied. You must be a teacher to view this page.');
        }

        $query = \App\Models\Attendance::with(['student.user', 'class', 'subject'])
            ->whereHas('subject', function($q) use ($teacher) {
                $q->whereIn('id', $teacher->subjects()->pluck('subjects.id'));
            });

        // Filter by class if specified
        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        // Filter by subject if specified  
        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        // Filter by date if specified
        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        } else {
            // Default to current week
            $query->whereBetween('date', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ]);
        }

        $attendanceRecords = $query->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        // Get teacher's classes and subjects for filters
        $classes = $teacher->classes()->get();
        $subjects = $teacher->subjects()->get();

        return view('teachers.attendance.index', compact('attendanceRecords', 'classes', 'subjects'));
    }

    public function attendanceCreate(Request $request): View
    {
        $teacher = Auth::user()->teacher;
        
        if (!$teacher) {
            abort(403, 'Access denied. You must be a teacher to view this page.');
        }

        $classId = $request->get('class_id');
        $subjectId = $request->get('subject_id');
        $date = $request->get('date', now()->format('Y-m-d'));

        // Get teacher's classes and subjects
        $classes = $teacher->classes()->get();
        $subjects = $teacher->subjects()->get();

        $students = collect();
        $selectedClass = null;
        $selectedSubject = null;

        if ($classId && $subjectId) {
            $selectedClass = \App\Models\SchoolClass::find($classId);
            $selectedSubject = \App\Models\Subject::find($subjectId);
            
            // Verify teacher has access to this class and subject
            if ($selectedClass && $selectedSubject && 
                $teacher->classes()->where('classes.id', $classId)->exists() &&
                $teacher->subjects()->where('subjects.id', $subjectId)->exists()) {
                
                $students = $selectedClass->students()
                    ->with('user')
                    ->orderBy('users.name')
                    ->get();
            }
        }

        return view('teachers.attendance.create', compact(
            'classes', 
            'subjects', 
            'students', 
            'selectedClass', 
            'selectedSubject', 
            'date'
        ));
    }

    public function attendanceStore(Request $request): RedirectResponse
    {
        $teacher = Auth::user()->teacher;
        
        if (!$teacher) {
            abort(403, 'Access denied. You must be a teacher to mark attendance.');
        }

        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'date' => 'required|date',
            'attendance' => 'required|array',
            'attendance.*' => 'required|in:present,absent,late,excused'
        ]);

        // Verify teacher has access to this class and subject
        if (!$teacher->classes()->where('classes.id', $request->class_id)->exists() ||
            !$teacher->subjects()->where('subjects.id', $request->subject_id)->exists()) {
            abort(403, 'Access denied. You are not assigned to this class/subject.');
        }

        try {
            DB::beginTransaction();

            foreach ($request->attendance as $studentId => $status) {
                \App\Models\Attendance::updateOrCreate([
                    'student_id' => $studentId,
                    'class_id' => $request->class_id,
                    'subject_id' => $request->subject_id,
                    'date' => $request->date,
                ], [
                    'status' => $status,
                    'marked_by' => Auth::id(),
                    'notes' => $request->input("notes.{$studentId}")
                ]);
            }

            DB::commit();

            return redirect()->route('teacher.attendance.index')
                ->with('success', 'Attendance marked successfully.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Failed to mark attendance: ' . $e->getMessage());
        }
    }

    public function attendanceEdit(\App\Models\Attendance $attendance): View
    {
        $teacher = Auth::user()->teacher;
        
        if (!$teacher) {
            abort(403, 'Access denied. You must be a teacher to edit attendance.');
        }

        // Verify teacher has access to this attendance record
        if (!$teacher->subjects()->where('subjects.id', $attendance->subject_id)->exists()) {
            abort(403, 'Access denied. You are not assigned to this subject.');
        }

        $attendance->load(['student.user', 'class', 'subject']);

        return view('teachers.attendance.edit', compact('attendance'));
    }

    public function attendanceUpdate(Request $request, \App\Models\Attendance $attendance): RedirectResponse
    {
        $teacher = Auth::user()->teacher;
        
        if (!$teacher) {
            abort(403, 'Access denied. You must be a teacher to update attendance.');
        }

        // Verify teacher has access to this attendance record
        if (!$teacher->subjects()->where('subjects.id', $attendance->subject_id)->exists()) {
            abort(403, 'Access denied. You are not assigned to this subject.');
        }

        $request->validate([
            'status' => 'required|in:present,absent,late,excused',
            'notes' => 'nullable|string|max:500'
        ]);

        $attendance->update([
            'status' => $request->status,
            'notes' => $request->notes,
            'updated_by' => Auth::id(),
        ]);

        return redirect()->route('teacher.attendance.index')
            ->with('success', 'Attendance updated successfully.');
    }

    /**
     * Helper method to check if teacher needs profile completion
     */
    private function needsProfileCompletion($teacher): bool
    {
        return !$teacher->qualification || 
               !$teacher->subject_specialty || 
               !$teacher->joining_date ||
               !$teacher->user->phone_number;
    }
} 