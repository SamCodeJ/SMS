<?php

namespace App\Http\Controllers;

use App\Models\ExaminationSchedule;
use App\Models\AcademicTerm;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\CalendarNotification;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class ExaminationScheduleController extends Controller
{
    /**
     * Display a listing of examination schedules.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        
        $query = ExaminationSchedule::with([
            'subject',
            'class',
            'academicTerm',
            'invigilators.teacher',
            'creator',
            'updater'
        ])->visibleToUser($user);
        
        // Apply filters
        if ($request->filled('examination_type')) {
            $query->byType($request->examination_type);
        }
        
        if ($request->filled('subject_id')) {
            $query->bySubject($request->subject_id);
        }
        
        if ($request->filled('class_id')) {
            $query->byClass($request->class_id);
        }
        
        if ($request->filled('academic_term_id')) {
            $query->byTerm($request->academic_term_id);
        }
        
        if ($request->filled('exam_date')) {
            $query->byDate($request->exam_date);
        }
        
        if ($request->filled('date_from')) {
            $query->where('exam_date', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->where('exam_date', '<=', $request->date_to);
        }
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('examination_name', 'LIKE', "%{$search}%")
                  ->orWhere('room_number', 'LIKE', "%{$search}%")
                  ->orWhere('instructions', 'LIKE', "%{$search}%");
            });
        }
        
        $exams = $query->orderBy('exam_date', 'desc')
                      ->orderBy('start_time', 'asc')
                      ->paginate(20);
        
        // Get filter options
        $academicTerms = AcademicTerm::orderBy('start_date', 'desc')->get();
        $subjects = Subject::orderBy('name')->get();
        $classes = SchoolClass::orderBy('name')->get();
        
        $examinationTypes = [
            'midterm' => 'Midterm Exam',
            'final' => 'Final Exam',
            'quiz' => 'Quiz',
            'test' => 'Test',
            'assignment' => 'Assignment Test',
            'practical' => 'Practical Exam',
            'oral' => 'Oral Exam',
            'project' => 'Project Presentation',
            'other' => 'Other'
        ];
        
        return view('examinations.index', compact(
            'exams',
            'academicTerms',
            'subjects',
            'classes',
            'examinationTypes'
        ));
    }

    /**
     * Show the form for creating a new examination schedule.
     */
    public function create(): View
    {
        $academicTerms = AcademicTerm::orderBy('start_date', 'desc')->get();
        $subjects = Subject::orderBy('name')->get();
        $classes = SchoolClass::orderBy('name')->get();
        $teachers = Teacher::with('user')->orderBy('employee_id')->get();
        
        $examinationTypes = [
            'midterm' => 'Midterm Exam',
            'final' => 'Final Exam',
            'quiz' => 'Quiz',
            'test' => 'Test',
            'assignment' => 'Assignment Test',
            'practical' => 'Practical Exam',
            'oral' => 'Oral Exam',
            'project' => 'Project Presentation',
            'other' => 'Other'
        ];
        
        $seatingTypes = [
            'rows' => 'Rows',
            'columns' => 'Columns',
            'random' => 'Random',
            'alphabetical' => 'Alphabetical',
            'custom' => 'Custom'
        ];
        
        return view('examinations.create', compact(
            'academicTerms',
            'subjects',
            'classes',
            'teachers',
            'examinationTypes',
            'seatingTypes'
        ));
    }

    /**
     * Store a newly created examination schedule.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'examination_name' => 'required|string|max:255',
            'examination_type' => 'required|in:midterm,final,quiz,test,assignment,practical,oral,project,other',
            'subject_id' => 'required|exists:subjects,id',
            'class_id' => 'required|exists:classes,id',
            'academic_term_id' => 'required|exists:academic_terms,id',
            'exam_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'duration_minutes' => 'required|integer|min:15|max:480',
            'room_number' => 'required|string|max:100',
            'max_students' => 'required|integer|min:1|max:200',
            'total_marks' => 'required|integer|min:1|max:1000',
            'passing_marks' => 'required|integer|min:1|max:1000',
            'instructions' => 'nullable|string',
            'materials_allowed' => 'nullable|string',
            'materials_prohibited' => 'nullable|string',
            'seating_arrangement' => 'required|in:rows,columns,random,alphabetical,custom',
            'invigilators' => 'required|array|min:1',
            'invigilators.*' => 'exists:teachers,id',
            'student_list' => 'nullable|array',
            'student_list.*' => 'exists:students,id',
            'send_notifications' => 'boolean',
            'notification_days_before' => 'nullable|integer|min:1|max:30',
            'notes' => 'nullable|string',
        ]);

        // Set defaults
        $validated['school_id'] = Auth::user()->school_id ?? 1;
        $validated['created_by'] = Auth::id();
        $validated['send_notifications'] = $request->boolean('send_notifications');
        
        // Validate passing marks
        if ($validated['passing_marks'] >= $validated['total_marks']) {
            return redirect()->back()
                           ->withErrors(['passing_marks' => 'Passing marks must be less than total marks.'])
                           ->withInput();
        }

        DB::beginTransaction();
        try {
            // Check for conflicts
            if ($this->hasConflicts($validated)) {
                return redirect()->back()
                               ->withErrors(['exam_date' => 'Scheduling conflicts detected. Please check room availability and teacher schedules.'])
                               ->withInput();
            }
            
            $exam = ExaminationSchedule::create($validated);
            
            // Auto-assign students if not specified
            if (empty($validated['student_list'])) {
                $students = Student::where('class_id', $validated['class_id'])
                                 ->pluck('id')
                                 ->toArray();
                $exam->update(['student_list' => $students]);
            }
            
            // Generate seating arrangement
            $seatingArrangement = $this->generateSeatingArrangement($exam);
            $exam->update(['seating_arrangement_data' => $seatingArrangement]);
            
            // Schedule notifications if enabled
            if ($validated['send_notifications']) {
                $this->scheduleNotifications($exam);
            }
            
            DB::commit();
            
            return redirect()->route('examinations.show', $exam)
                           ->with('success', 'Examination schedule created successfully.');
                           
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                           ->with('error', 'Failed to create examination schedule: ' . $e->getMessage())
                           ->withInput();
        }
    }

    /**
     * Display the specified examination schedule.
     */
    public function show(ExaminationSchedule $examination): View
    {
        $examination->load([
            'subject',
            'class',
            'academicTerm',
            'invigilators.teacher.user',
            'creator',
            'updater'
        ]);
        
        // Check if user can view this examination
        if (!$examination->isVisibleToUser(Auth::user())) {
            abort(403, 'You do not have permission to view this examination.');
        }
        
        // Get student list
        $students = collect();
        if (!empty($examination->student_list)) {
            $students = Student::whereIn('id', $examination->student_list)
                             ->with('user')
                             ->get();
        }
        
        // Get notifications
        $notifications = $examination->notifications()
                                   ->orderBy('scheduled_at')
                                   ->get();
        
        return view('examinations.show', compact(
            'examination',
            'students',
            'notifications'
        ));
    }

    /**
     * Show the form for editing the specified examination schedule.
     */
    public function edit(ExaminationSchedule $examination): View
    {
        // Check permissions
        if (Auth::user()->role->slug !== 'super_admin' && $examination->created_by !== Auth::id()) {
            abort(403, 'You do not have permission to edit this examination.');
        }
        
        $academicTerms = AcademicTerm::orderBy('start_date', 'desc')->get();
        $subjects = Subject::orderBy('name')->get();
        $classes = SchoolClass::orderBy('name')->get();
        $teachers = Teacher::with('user')->orderBy('employee_id')->get();
        
        $examinationTypes = [
            'midterm' => 'Midterm Exam',
            'final' => 'Final Exam',
            'quiz' => 'Quiz',
            'test' => 'Test',
            'assignment' => 'Assignment Test',
            'practical' => 'Practical Exam',
            'oral' => 'Oral Exam',
            'project' => 'Project Presentation',
            'other' => 'Other'
        ];
        
        $seatingTypes = [
            'rows' => 'Rows',
            'columns' => 'Columns',
            'random' => 'Random',
            'alphabetical' => 'Alphabetical',
            'custom' => 'Custom'
        ];
        
        return view('examinations.edit', compact(
            'examination',
            'academicTerms',
            'subjects',
            'classes',
            'teachers',
            'examinationTypes',
            'seatingTypes'
        ));
    }

    /**
     * Update the specified examination schedule.
     */
    public function update(Request $request, ExaminationSchedule $examination): RedirectResponse
    {
        // Check permissions
        if (Auth::user()->role->slug !== 'super_admin' && $examination->created_by !== Auth::id()) {
            abort(403, 'You do not have permission to edit this examination.');
        }
        
        $validated = $request->validate([
            'examination_name' => 'required|string|max:255',
            'examination_type' => 'required|in:midterm,final,quiz,test,assignment,practical,oral,project,other',
            'subject_id' => 'required|exists:subjects,id',
            'class_id' => 'required|exists:classes,id',
            'academic_term_id' => 'required|exists:academic_terms,id',
            'exam_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'duration_minutes' => 'required|integer|min:15|max:480',
            'room_number' => 'required|string|max:100',
            'max_students' => 'required|integer|min:1|max:200',
            'total_marks' => 'required|integer|min:1|max:1000',
            'passing_marks' => 'required|integer|min:1|max:1000',
            'instructions' => 'nullable|string',
            'materials_allowed' => 'nullable|string',
            'materials_prohibited' => 'nullable|string',
            'seating_arrangement' => 'required|in:rows,columns,random,alphabetical,custom',
            'invigilators' => 'required|array|min:1',
            'invigilators.*' => 'exists:teachers,id',
            'student_list' => 'nullable|array',
            'student_list.*' => 'exists:students,id',
            'send_notifications' => 'boolean',
            'notification_days_before' => 'nullable|integer|min:1|max:30',
            'notes' => 'nullable|string',
        ]);

        $validated['updated_by'] = Auth::id();
        $validated['send_notifications'] = $request->boolean('send_notifications');
        
        // Validate passing marks
        if ($validated['passing_marks'] >= $validated['total_marks']) {
            return redirect()->back()
                           ->withErrors(['passing_marks' => 'Passing marks must be less than total marks.'])
                           ->withInput();
        }

        DB::beginTransaction();
        try {
            // Check for conflicts (excluding current exam)
            if ($this->hasConflicts($validated, $examination->id)) {
                return redirect()->back()
                               ->withErrors(['exam_date' => 'Scheduling conflicts detected. Please check room availability and teacher schedules.'])
                               ->withInput();
            }
            
            $examination->update($validated);
            
            // Update seating arrangement if changed
            if ($examination->wasChanged('seating_arrangement') || $examination->wasChanged('student_list')) {
                $seatingArrangement = $this->generateSeatingArrangement($examination);
                $examination->update(['seating_arrangement_data' => $seatingArrangement]);
            }
            
            // Update notifications if settings changed
            if ($validated['send_notifications']) {
                // Cancel existing notifications
                $examination->notifications()
                           ->where('status', 'pending')
                           ->update(['status' => 'cancelled']);
                           
                // Schedule new notifications
                $this->scheduleNotifications($examination);
            }
            
            DB::commit();
            
            return redirect()->route('examinations.show', $examination)
                           ->with('success', 'Examination schedule updated successfully.');
                           
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                           ->with('error', 'Failed to update examination schedule: ' . $e->getMessage())
                           ->withInput();
        }
    }

    /**
     * Remove the specified examination schedule.
     */
    public function destroy(ExaminationSchedule $examination): RedirectResponse
    {
        // Check permissions
        if (Auth::user()->role->slug !== 'super_admin' && $examination->created_by !== Auth::id()) {
            abort(403, 'You do not have permission to delete this examination.');
        }
        
        DB::beginTransaction();
        try {
            // Cancel pending notifications
            $examination->notifications()
                       ->where('status', 'pending')
                       ->update(['status' => 'cancelled']);
                       
            $examination->delete();
            
            DB::commit();
            
            return redirect()->route('examinations.index')
                           ->with('success', 'Examination schedule deleted successfully.');
                           
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                           ->with('error', 'Failed to delete examination schedule: ' . $e->getMessage());
        }
    }

    /**
     * Get examination calendar data for AJAX requests.
     */
    public function calendarData(Request $request): JsonResponse
    {
        $user = Auth::user();
        
        $start = $request->input('start');
        $end = $request->input('end');
        
        $exams = ExaminationSchedule::with(['subject', 'class'])
                                  ->visibleToUser($user)
                                  ->whereBetween('exam_date', [$start, $end])
                                  ->get();
        
        $events = $exams->map(function ($exam) {
            return [
                'id' => $exam->id,
                'title' => $exam->examination_name,
                'start' => $exam->exam_date->format('Y-m-d') . 'T' . $exam->start_time->format('H:i:s'),
                'end' => $exam->exam_date->format('Y-m-d') . 'T' . $exam->end_time->format('H:i:s'),
                'backgroundColor' => $this->getExamColor($exam->examination_type),
                'borderColor' => $this->getExamColor($exam->examination_type),
                'textColor' => '#ffffff',
                'extendedProps' => [
                    'type' => 'examination',
                    'examination_type' => $exam->examination_type,
                    'subject' => $exam->subject->name,
                    'class' => $exam->class->name,
                    'room' => $exam->room_number,
                    'duration' => $exam->duration_minutes,
                    'marks' => $exam->total_marks,
                    'url' => route('examinations.show', $exam),
                ]
            ];
        });
        
        return response()->json($events);
    }

    /**
     * Bulk operations on examination schedules.
     */
    public function bulkAction(Request $request): JsonResponse
    {
        $request->validate([
            'action' => 'required|in:delete,cancel,activate,deactivate',
            'exam_ids' => 'required|array|min:1',
            'exam_ids.*' => 'exists:examination_schedules,id'
        ]);
        
        $examIds = $request->exam_ids;
        $action = $request->action;
        
        // Check permissions for each exam
        $exams = ExaminationSchedule::whereIn('id', $examIds)->get();
        $unauthorizedCount = 0;
        
        foreach ($exams as $exam) {
            if (Auth::user()->role->slug !== 'super_admin' && $exam->created_by !== Auth::id()) {
                $unauthorizedCount++;
                continue;
            }
            
            switch ($action) {
                case 'activate':
                    $exam->update([
                        'is_active' => true,
                        'updated_by' => Auth::id()
                    ]);
                    break;
                case 'deactivate':
                    $exam->update([
                        'is_active' => false,
                        'updated_by' => Auth::id()
                    ]);
                    break;
                case 'cancel':
                    $exam->update([
                        'status' => 'cancelled',
                        'updated_by' => Auth::id()
                    ]);
                    // Cancel notifications
                    $exam->notifications()
                         ->where('status', 'pending')
                         ->update(['status' => 'cancelled']);
                    break;
                case 'delete':
                    // Cancel notifications first
                    $exam->notifications()
                         ->where('status', 'pending')
                         ->update(['status' => 'cancelled']);
                    $exam->delete();
                    break;
            }
        }
        
        $processedCount = count($exams) - $unauthorizedCount;
        $message = "{$processedCount} examinations processed successfully.";
        
        if ($unauthorizedCount > 0) {
            $message .= " {$unauthorizedCount} examinations skipped due to insufficient permissions.";
        }
        
        return response()->json([
            'success' => true,
            'message' => $message,
            'processed' => $processedCount,
            'unauthorized' => $unauthorizedCount
        ]);
    }

    /**
     * Check for scheduling conflicts.
     */
    private function hasConflicts(array $data, int $excludeId = null): bool
    {
        $date = $data['exam_date'];
        $startTime = $data['start_time'];
        $endTime = $data['end_time'];
        $room = $data['room_number'];
        $invigilators = $data['invigilators'];
        $classId = $data['class_id'];
        
        // Check room conflicts
        $roomConflict = ExaminationSchedule::where('exam_date', $date)
            ->where('room_number', $room)
            ->where(function ($query) use ($startTime, $endTime) {
                $query->where(function ($q) use ($startTime, $endTime) {
                    $q->where('start_time', '<', $endTime)
                      ->where('end_time', '>', $startTime);
                });
            })
            ->when($excludeId, function ($query) use ($excludeId) {
                return $query->where('id', '!=', $excludeId);
            })
            ->exists();
        
        if ($roomConflict) {
            return true;
        }
        
        // Check invigilator conflicts
        $invigilatorConflict = ExaminationSchedule::where('exam_date', $date)
            ->where(function ($query) use ($startTime, $endTime) {
                $query->where(function ($q) use ($startTime, $endTime) {
                    $q->where('start_time', '<', $endTime)
                      ->where('end_time', '>', $startTime);
                });
            })
            ->where(function ($query) use ($invigilators) {
                foreach ($invigilators as $invigilator) {
                    $query->orWhereJsonContains('invigilators', $invigilator);
                }
            })
            ->when($excludeId, function ($query) use ($excludeId) {
                return $query->where('id', '!=', $excludeId);
            })
            ->exists();
        
        if ($invigilatorConflict) {
            return true;
        }
        
        // Check class conflicts
        $classConflict = ExaminationSchedule::where('exam_date', $date)
            ->where('class_id', $classId)
            ->where(function ($query) use ($startTime, $endTime) {
                $query->where(function ($q) use ($startTime, $endTime) {
                    $q->where('start_time', '<', $endTime)
                      ->where('end_time', '>', $startTime);
                });
            })
            ->when($excludeId, function ($query) use ($excludeId) {
                return $query->where('id', '!=', $excludeId);
            })
            ->exists();
        
        return $classConflict;
    }

    /**
     * Generate seating arrangement for examination.
     */
    private function generateSeatingArrangement(ExaminationSchedule $exam): array
    {
        $students = [];
        if (!empty($exam->student_list)) {
            $students = Student::whereIn('id', $exam->student_list)
                             ->with('user')
                             ->get();
        }
        
        $arrangement = [];
        
        switch ($exam->seating_arrangement) {
            case 'alphabetical':
                $sortedStudents = $students->sortBy('user.name');
                break;
            case 'random':
                $sortedStudents = $students->shuffle();
                break;
            case 'rows':
            case 'columns':
            default:
                $sortedStudents = $students->sortBy('roll_number');
                break;
        }
        
        // Generate seating plan
        $seatsPerRow = ceil(sqrt($exam->max_students));
        $currentRow = 1;
        $currentSeat = 1;
        
        foreach ($sortedStudents as $student) {
            $arrangement[] = [
                'student_id' => $student->id,
                'student_name' => $student->user->name,
                'roll_number' => $student->roll_number,
                'row' => $currentRow,
                'seat' => $currentSeat,
                'seat_number' => "R{$currentRow}S{$currentSeat}"
            ];
            
            $currentSeat++;
            if ($currentSeat > $seatsPerRow) {
                $currentRow++;
                $currentSeat = 1;
            }
        }
        
        return $arrangement;
    }

    /**
     * Schedule notifications for examination.
     */
    private function scheduleNotifications(ExaminationSchedule $exam): void
    {
        if (!$exam->send_notifications) {
            return;
        }
        
        $notificationDate = $exam->exam_date->copy()->subDays($exam->notification_days_before);
        
        // Don't schedule notifications for past dates
        if ($notificationDate->isPast()) {
            return;
        }
        
        // Get students for this exam
        $students = [];
        if (!empty($exam->student_list)) {
            $students = Student::whereIn('id', $exam->student_list)
                             ->with('user')
                             ->get();
        }
        
        // Get invigilators
        $invigilators = Teacher::whereIn('id', $exam->invigilators)
                              ->with('user')
                              ->get();
        
        // Create notifications for students
        foreach ($students as $student) {
            CalendarNotification::create([
                'school_id' => $exam->school_id,
                'notifiable_type' => 'examination_schedule',
                'notifiable_id' => $exam->id,
                'user_id' => $student->user->id,
                'title' => "Upcoming Exam: {$exam->examination_name}",
                'message' => $this->generateExamNotificationMessage($exam, 'student'),
                'notification_type' => 'exam_reminder',
                'delivery_method' => 'in_app',
                'scheduled_at' => $notificationDate,
                'priority' => 'high',
            ]);
        }
        
        // Create notifications for invigilators
        foreach ($invigilators as $invigilator) {
            CalendarNotification::create([
                'school_id' => $exam->school_id,
                'notifiable_type' => 'examination_schedule',
                'notifiable_id' => $exam->id,
                'user_id' => $invigilator->user->id,
                'title' => "Invigilation Duty: {$exam->examination_name}",
                'message' => $this->generateExamNotificationMessage($exam, 'invigilator'),
                'notification_type' => 'exam_duty',
                'delivery_method' => 'in_app',
                'scheduled_at' => $notificationDate,
                'priority' => 'high',
            ]);
        }
    }

    /**
     * Generate notification message for examination.
     */
    private function generateExamNotificationMessage(ExaminationSchedule $exam, string $userType): string
    {
        $dateText = $exam->exam_date->format('F j, Y');
        $timeText = $exam->start_time->format('g:i A') . ' - ' . $exam->end_time->format('g:i A');
        
        if ($userType === 'student') {
            return "Your {$exam->examination_name} exam is scheduled for {$dateText} from {$timeText} in Room {$exam->room_number}. Total marks: {$exam->total_marks}. Please arrive 15 minutes early.";
        } else {
            return "You have invigilation duty for {$exam->examination_name} on {$dateText} from {$timeText} in Room {$exam->room_number}. Please arrive 30 minutes early for preparation.";
        }
    }

    /**
     * Get color for examination type.
     */
    private function getExamColor(string $type): string
    {
        $colors = [
            'final' => '#e74c3c',      // Red
            'midterm' => '#f39c12',    // Orange
            'quiz' => '#3498db',       // Blue
            'test' => '#27ae60',       // Green
            'assignment' => '#9b59b6', // Purple
            'practical' => '#1abc9c',  // Teal
            'oral' => '#f1c40f',       // Yellow
            'project' => '#34495e',    // Dark gray
            'other' => '#95a5a6'       // Light gray
        ];
        
        return $colors[$type] ?? '#3498db';
    }
}
