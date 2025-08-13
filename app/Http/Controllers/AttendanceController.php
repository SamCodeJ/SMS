<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\AcademicTerm;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    /**
     * Display attendance management interface.
     */
    public function index(Request $request): View
    {
        $teacher = Auth::user()->teacher;
        $currentTerm = AcademicTerm::where('is_current', true)->first();
        
        // Get teacher's classes and subjects
        $classes = $teacher->classes()->with('students.user')->get();
        $subjects = $teacher->subjects()->get();
        
        $selectedClassId = $request->get('class_id');
        $selectedSubjectId = $request->get('subject_id');
        $selectedDate = $request->get('date', now()->format('Y-m-d'));
        
        $attendanceRecords = [];
        $students = collect();
        
        if ($selectedClassId) {
            $students = Student::where('class_id', $selectedClassId)
                ->with('user')
                ->orderBy('roll_number')
                ->get();
                
            // Get existing attendance records for the selected date
            $attendanceRecords = Attendance::where('class_id', $selectedClassId)
                ->where('attendance_date', $selectedDate)
                ->when($selectedSubjectId, function ($query) use ($selectedSubjectId) {
                    return $query->where('subject_id', $selectedSubjectId);
                })
                ->get()
                ->keyBy('student_id');
        }

        return view('attendance.index', compact(
            'classes',
            'subjects',
            'students',
            'attendanceRecords',
            'selectedClassId',
            'selectedSubjectId',
            'selectedDate',
            'currentTerm'
        ));
    }

    /**
     * Mark attendance for students.
     */
    public function markAttendance(Request $request): RedirectResponse
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'attendance_date' => 'required|date',
            'period_type' => 'required|in:full_day,period,morning,afternoon',
            'period_number' => 'nullable|integer|min:1|max:10',
            'subject_id' => 'nullable|exists:subjects,id',
            'attendance' => 'required|array',
            'attendance.*.student_id' => 'required|exists:students,id',
            'attendance.*.status' => 'required|in:present,absent,late,excused,sick,suspended',
            'attendance.*.notes' => 'nullable|string|max:500',
            'attendance.*.arrival_time' => 'nullable|date_format:H:i',
            'attendance.*.departure_time' => 'nullable|date_format:H:i',
        ]);

        $teacher = Auth::user()->teacher;
        $currentTerm = AcademicTerm::where('is_current', true)->first();

        if (!$currentTerm) {
            return redirect()->back()->with('error', 'No current academic term found.');
        }

        DB::beginTransaction();
        try {
            foreach ($request->attendance as $attendanceData) {
                $attendanceData['class_id'] = $request->class_id;
                $attendanceData['teacher_id'] = $teacher->id;
                $attendanceData['academic_term_id'] = $currentTerm->id;
                $attendanceData['attendance_date'] = $request->attendance_date;
                $attendanceData['period_type'] = $request->period_type;
                $attendanceData['period_number'] = $request->period_number;
                $attendanceData['subject_id'] = $request->subject_id;

                // Update or create attendance record
                Attendance::updateOrCreate(
                    [
                        'student_id' => $attendanceData['student_id'],
                        'class_id' => $attendanceData['class_id'],
                        'attendance_date' => $attendanceData['attendance_date'],
                        'period_type' => $attendanceData['period_type'],
                        'period_number' => $attendanceData['period_number'],
                        'subject_id' => $attendanceData['subject_id'],
                    ],
                    $attendanceData
                );
            }

            DB::commit();
            return redirect()->back()->with('success', 'Attendance marked successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error marking attendance: ' . $e->getMessage());
        }
    }

    /**
     * View attendance records.
     */
    public function viewAttendance(Request $request): View
    {
        $user = Auth::user();
        $query = Attendance::with(['student.user', 'class', 'subject', 'teacher.user']);

        // Apply role-based filtering
        if ($user->hasRole('teacher')) {
            $query->where('teacher_id', $user->teacher->id);
        } elseif ($user->hasRole('student')) {
            $query->where('student_id', $user->student->id);
        } elseif ($user->hasRole('parent')) {
            $childrenIds = $user->studentParent->children->pluck('id');
            $query->whereIn('student_id', $childrenIds);
        }

        // Apply filters
        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('attendance_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('attendance_date', '<=', $request->end_date);
        }

        $attendanceRecords = $query->orderBy('attendance_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        // Get filter options
        $classes = SchoolClass::all();
        $subjects = Subject::all();
        $students = Student::with('user', 'schoolClass')->get();

        return view('attendance.view', compact(
            'attendanceRecords',
            'classes',
            'subjects',
            'students'
        ));
    }

    /**
     * Edit attendance record.
     */
    public function edit(Attendance $attendance): View
    {
        $this->authorize('update', $attendance);
        
        return view('attendance.edit', compact('attendance'));
    }

    /**
     * Update attendance record.
     */
    public function update(Request $request, Attendance $attendance): RedirectResponse
    {
        $this->authorize('update', $attendance);
        
        $request->validate([
            'status' => 'required|in:present,absent,late,excused,sick,suspended',
            'notes' => 'nullable|string|max:500',
            'arrival_time' => 'nullable|date_format:H:i',
            'departure_time' => 'nullable|date_format:H:i',
        ]);

        $attendance->update($request->only([
            'status',
            'notes',
            'arrival_time',
            'departure_time'
        ]));

        return redirect()->route('attendance.view')
            ->with('success', 'Attendance record updated successfully.');
    }

    /**
     * Delete attendance record.
     */
    public function destroy(Attendance $attendance): RedirectResponse
    {
        $this->authorize('delete', $attendance);
        
        $attendance->delete();

        return redirect()->back()
            ->with('success', 'Attendance record deleted successfully.');
    }

    /**
     * Verify attendance records.
     */
    public function verify(Request $request): RedirectResponse
    {
        $request->validate([
            'attendance_ids' => 'required|array',
            'attendance_ids.*' => 'exists:attendance,id',
        ]);

        $user = Auth::user();
        
        Attendance::whereIn('id', $request->attendance_ids)
            ->update([
                'is_verified' => true,
                'verified_by' => $user->id,
                'verified_at' => now(),
            ]);

        return redirect()->back()
            ->with('success', 'Attendance records verified successfully.');
    }

    /**
     * Bulk attendance marking interface.
     */
    public function bulkMark(Request $request): View
    {
        $teacher = Auth::user()->teacher;
        $classes = $teacher->classes()->with('students.user')->get();
        $subjects = $teacher->subjects()->get();
        
        $selectedClassId = $request->get('class_id');
        $selectedSubjectId = $request->get('subject_id');
        $startDate = $request->get('start_date', now()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        
        $students = collect();
        $dateRange = [];
        
        if ($selectedClassId && $startDate && $endDate) {
            $students = Student::where('class_id', $selectedClassId)
                ->with('user')
                ->orderBy('roll_number')
                ->get();
                
            $dateRange = $this->generateDateRange($startDate, $endDate);
        }

        return view('attendance.bulk-mark', compact(
            'classes',
            'subjects',
            'students',
            'dateRange',
            'selectedClassId',
            'selectedSubjectId',
            'startDate',
            'endDate'
        ));
    }

    /**
     * Process bulk attendance marking.
     */
    public function processBulkMark(Request $request): RedirectResponse
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'nullable|exists:subjects,id',
            'period_type' => 'required|in:full_day,period,morning,afternoon',
            'period_number' => 'nullable|integer|min:1|max:10',
            'attendance' => 'required|array',
            'attendance.*.student_id' => 'required|exists:students,id',
            'attendance.*.dates' => 'required|array',
            'attendance.*.dates.*' => 'required|date',
            'attendance.*.status' => 'required|in:present,absent,late,excused,sick,suspended',
        ]);

        $teacher = Auth::user()->teacher;
        $currentTerm = AcademicTerm::where('is_current', true)->first();

        if (!$currentTerm) {
            return redirect()->back()->with('error', 'No current academic term found.');
        }

        DB::beginTransaction();
        try {
            foreach ($request->attendance as $attendanceData) {
                foreach ($attendanceData['dates'] as $date) {
                    Attendance::updateOrCreate(
                        [
                            'student_id' => $attendanceData['student_id'],
                            'class_id' => $request->class_id,
                            'attendance_date' => $date,
                            'period_type' => $request->period_type,
                            'period_number' => $request->period_number,
                            'subject_id' => $request->subject_id,
                        ],
                        [
                            'teacher_id' => $teacher->id,
                            'academic_term_id' => $currentTerm->id,
                            'status' => $attendanceData['status'],
                        ]
                    );
                }
            }

            DB::commit();
            return redirect()->route('attendance.index')
                ->with('success', 'Bulk attendance marked successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error marking bulk attendance: ' . $e->getMessage());
        }
    }

    /**
     * Get attendance summary for a class.
     */
    public function classSummary(Request $request, int $classId): JsonResponse
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));

        $summary = Attendance::where('class_id', $classId)
            ->whereBetween('attendance_date', [$startDate, $endDate])
            ->selectRaw('
                student_id,
                COUNT(*) as total_days,
                SUM(CASE WHEN status = "present" THEN 1 ELSE 0 END) as present_days,
                SUM(CASE WHEN status IN ("absent", "suspended") THEN 1 ELSE 0 END) as absent_days,
                SUM(CASE WHEN status = "late" THEN 1 ELSE 0 END) as late_days,
                SUM(CASE WHEN status IN ("excused", "sick") THEN 1 ELSE 0 END) as excused_days
            ')
            ->groupBy('student_id')
            ->with('student.user')
            ->get();

        return response()->json([
            'summary' => $summary->map(function ($record) {
                return [
                    'student_id' => $record->student_id,
                    'student_name' => $record->student->user->name,
                    'total_days' => $record->total_days,
                    'present_days' => $record->present_days,
                    'absent_days' => $record->absent_days,
                    'late_days' => $record->late_days,
                    'excused_days' => $record->excused_days,
                    'attendance_rate' => $record->total_days > 0 ? 
                        round(($record->present_days / $record->total_days) * 100, 2) : 0,
                ];
            }),
        ]);
    }

    /**
     * Export attendance records.
     */
    public function export(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'format' => 'required|in:csv,xlsx,pdf',
        ]);

        // Implementation for exporting attendance data
        // This would typically use Laravel Excel or similar package
        
        return response()->json(['message' => 'Export functionality to be implemented']);
    }

    /**
     * Generate date range between two dates.
     */
    private function generateDateRange(string $startDate, string $endDate): array
    {
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        $dates = [];

        while ($start->lte($end)) {
            $dates[] = $start->format('Y-m-d');
            $start->addDay();
        }

        return $dates;
    }

    /**
     * Get attendance statistics for dashboard.
     */
    public function getAttendanceStats(Request $request): JsonResponse
    {
        $user = Auth::user();
        $classId = $request->get('class_id');
        $termId = $request->get('term_id');
        
        $query = Attendance::query();
        
        if ($termId) {
            $query->where('academic_term_id', $termId);
        }
        
        if ($classId) {
            $query->where('class_id', $classId);
        }
        
        // Apply role-based filtering
        if ($user->hasRole('teacher')) {
            $query->where('teacher_id', $user->teacher->id);
        } elseif ($user->hasRole('student')) {
            $query->where('student_id', $user->student->id);
        } elseif ($user->hasRole('parent')) {
            $childrenIds = $user->studentParent->children->pluck('id');
            $query->whereIn('student_id', $childrenIds);
        }

        $stats = $query->selectRaw('
            COUNT(*) as total_records,
            SUM(CASE WHEN status = "present" THEN 1 ELSE 0 END) as present_count,
            SUM(CASE WHEN status IN ("absent", "suspended") THEN 1 ELSE 0 END) as absent_count,
            SUM(CASE WHEN status = "late" THEN 1 ELSE 0 END) as late_count,
            SUM(CASE WHEN status IN ("excused", "sick") THEN 1 ELSE 0 END) as excused_count
        ')->first();

        return response()->json([
            'total_records' => $stats->total_records,
            'present_rate' => $stats->total_records > 0 ? 
                round(($stats->present_count / $stats->total_records) * 100, 2) : 0,
            'absent_rate' => $stats->total_records > 0 ? 
                round(($stats->absent_count / $stats->total_records) * 100, 2) : 0,
            'late_rate' => $stats->total_records > 0 ? 
                round(($stats->late_count / $stats->total_records) * 100, 2) : 0,
            'excused_rate' => $stats->total_records > 0 ? 
                round(($stats->excused_count / $stats->total_records) * 100, 2) : 0,
        ]);
    }
} 