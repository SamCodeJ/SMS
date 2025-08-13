<?php

namespace App\Http\Controllers;

use App\Models\Timetable;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\AcademicTerm;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TimetableController extends Controller
{

    /**
     * Display timetable index with different views
     */
    public function index(Request $request)
    {
        // Redirect teachers to their specific timetable page
        if (auth()->user()->hasAnyRole(['teacher', 'subject_teacher', 'class_teacher'])) {
            return redirect()->route('teacher.timetable');
        }

        return $this->adminIndex($request);
    }

    /**
     * Admin-specific timetable index
     */
    public function adminIndex(Request $request): View
    {
        $view = $request->get('view', 'list'); // list, grid, calendar
        $filter = $request->get('filter', 'class'); // class, teacher, subject
        $filterId = $request->get('filter_id');
        $termId = $request->get('term_id');

        $query = Timetable::with(['class', 'subject', 'teacher.user', 'academicTerm']);

        // Apply term filter
        if ($termId) {
            $query->where('academic_term_id', $termId);
        } else {
            $query->whereHas('academicTerm', function($q) {
                $q->where('is_current', true);
            });
        }

        // Apply filters
        if ($filter === 'class' && $filterId) {
            $query->where('class_id', $filterId);
        } elseif ($filter === 'teacher' && $filterId) {
            $query->where('teacher_id', $filterId);
        } elseif ($filter === 'subject' && $filterId) {
            $query->where('subject_id', $filterId);
        }

        $timetables = $query->orderBy('day_of_week')
                           ->orderBy('start_time')
                           ->paginate(20);

        // Group by day for grid view
        $timetableGrid = $timetables->groupBy('day_of_week');

        // Get filter options
        $classes = SchoolClass::with('classTeacher')->get();
        $teachers = Teacher::with('user')->get();
        $subjects = Subject::all();
        $academicTerms = AcademicTerm::orderBy('start_date', 'desc')->get();

        // Time slots for grid view
        $timeSlots = $this->generateTimeSlots();

        return view('admin.timetables.index', compact(
            'timetables',
            'timetableGrid',
            'classes',
            'teachers',
            'subjects',
            'academicTerms',
            'timeSlots',
            'view',
            'filter',
            'filterId'
        ));
    }

    /**
     * Show timetable creation form
     */
    public function create(Request $request): View
    {
        $type = $request->get('type', 'class'); // class or teacher
        $targetId = $request->get('target_id');

        $classes = SchoolClass::with('classTeacher')->get();
        $teachers = Teacher::with('user')->get();
        $subjects = Subject::all();
        $academicTerms = AcademicTerm::where('is_current', true)->get();

        // Get existing timetable for editing
        $existingTimetable = null;
        if ($targetId) {
            if ($type === 'class') {
                $existingTimetable = Timetable::byClass($targetId)
                    ->currentTerm()
                    ->active()
                    ->orderByTime()
                    ->get()
                    ->groupBy('day_of_week');
            } elseif ($type === 'teacher') {
                $existingTimetable = Timetable::byTeacher($targetId)
                    ->currentTerm()
                    ->active()
                    ->orderByTime()
                    ->get()
                    ->groupBy('day_of_week');
            }
        }

        $timeSlots = $this->generateTimeSlots();
        $rooms = $this->getAvailableRooms();

        return view('timetables.create', compact(
            'type',
            'targetId',
            'classes',
            'teachers',
            'subjects',
            'academicTerms',
            'existingTimetable',
            'timeSlots',
            'rooms'
        ));
    }

    /**
     * Store a new timetable entry
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'academic_term_id' => 'required|exists:academic_terms,id',
            'day_of_week' => 'required|integer|between:1,7',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'room_number' => 'nullable|string|max:50',
            'period_number' => 'required|integer|min:1',
            'period_type' => 'required|in:regular,break,lunch,assembly,sports',
            'notes' => 'nullable|string',
            'color_code' => 'nullable|string|size:7',
            'recurring' => 'boolean',
            'room_capacity' => 'nullable|integer|min:1',
            'room_features' => 'nullable|array',
        ]);

        // Check for conflicts
        $conflicts = $this->checkConflicts($validated);
        if (!empty($conflicts)) {
            return response()->json([
                'success' => false,
                'message' => 'Scheduling conflicts detected',
                'conflicts' => $conflicts
            ], 422);
        }

        $validated['created_by'] = Auth::id();
        $validated['version'] = '1.0';

        $timetable = Timetable::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Timetable entry created successfully',
            'timetable' => $timetable->load(['class', 'subject', 'teacher'])
        ]);
    }

    /**
     * Update timetable entry
     */
    public function update(Request $request, Timetable $timetable): JsonResponse
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'day_of_week' => 'required|integer|between:1,7',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'room_number' => 'nullable|string|max:50',
            'period_number' => 'required|integer|min:1',
            'period_type' => 'required|in:regular,break,lunch,assembly,sports',
            'notes' => 'nullable|string',
            'color_code' => 'nullable|string|size:7',
            'room_capacity' => 'nullable|integer|min:1',
            'room_features' => 'nullable|array',
        ]);

        // Check for conflicts (excluding current timetable)
        $conflicts = $this->checkConflicts($validated, $timetable->id);
        if (!empty($conflicts)) {
            return response()->json([
                'success' => false,
                'message' => 'Scheduling conflicts detected',
                'conflicts' => $conflicts
            ], 422);
        }

        $validated['updated_by'] = Auth::id();
        
        // Update version if significant changes
        if ($this->hasSignificantChanges($timetable, $validated)) {
            $version = explode('.', $timetable->version);
            $version[1] = (int)$version[1] + 1;
            $validated['version'] = implode('.', $version);
        }

        $timetable->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Timetable entry updated successfully',
            'timetable' => $timetable->load(['class', 'subject', 'teacher'])
        ]);
    }

    /**
     * Delete timetable entry
     */
    public function destroy(Timetable $timetable): JsonResponse
    {
        $timetable->delete();

        return response()->json([
            'success' => true,
            'message' => 'Timetable entry deleted successfully'
        ]);
    }

    /**
     * Bulk operations for timetable
     */
    public function bulkOperation(Request $request): JsonResponse
    {
        $operation = $request->get('operation');
        $timetableIds = $request->get('timetable_ids', []);

        if (empty($timetableIds)) {
            return response()->json([
                'success' => false,
                'message' => 'No timetable entries selected'
            ], 422);
        }

        switch ($operation) {
            case 'delete':
                Timetable::whereIn('id', $timetableIds)->delete();
                $message = 'Selected timetable entries deleted successfully';
                break;

            case 'activate':
                Timetable::whereIn('id', $timetableIds)->update(['is_active' => true]);
                $message = 'Selected timetable entries activated successfully';
                break;

            case 'deactivate':
                Timetable::whereIn('id', $timetableIds)->update(['is_active' => false]);
                $message = 'Selected timetable entries deactivated successfully';
                break;

            case 'publish':
                Timetable::whereIn('id', $timetableIds)->update([
                    'is_published' => true,
                    'published_at' => now()
                ]);
                $message = 'Selected timetable entries published successfully';
                break;

            default:
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid operation'
                ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => $message
        ]);
    }

    /**
     * Get timetable data for AJAX requests
     */
    public function getTimetableData(Request $request): JsonResponse
    {
        $type = $request->get('type', 'class');
        $id = $request->get('id');
        $week = $request->get('week', now()->format('Y-W'));

        $query = Timetable::with(['class', 'subject', 'teacher'])
            ->active()
            ->currentTerm();

        if ($type === 'class' && $id) {
            $query->byClass($id);
        } elseif ($type === 'teacher' && $id) {
            $query->byTeacher($id);
        }

        $timetables = $query->orderByTime()->get();

        // Format for calendar view
        $events = $timetables->map(function ($timetable) {
            return [
                'id' => $timetable->id,
                'title' => $timetable->subject->name,
                'start' => $this->getEventDateTime($timetable->day_of_week, $timetable->start_time),
                'end' => $this->getEventDateTime($timetable->day_of_week, $timetable->end_time),
                'backgroundColor' => $timetable->color_code,
                'borderColor' => $timetable->color_code,
                'extendedProps' => [
                    'teacher' => $timetable->teacher->user->name,
                    'room' => $timetable->room_number,
                    'class' => $timetable->class->name . ' ' . $timetable->class->section,
                    'period' => $timetable->period_number,
                    'notes' => $timetable->notes,
                ]
            ];
        });

        return response()->json($events);
    }

    /**
     * Bulk actions for admin
     */
    public function bulkAction(Request $request): RedirectResponse
    {
        $request->validate([
            'action' => 'required|in:delete,toggle_status,export',
            'timetable_ids' => 'required|array',
            'timetable_ids.*' => 'exists:timetables,id'
        ]);

        $timetables = Timetable::whereIn('id', $request->timetable_ids);

        switch ($request->action) {
            case 'delete':
                $count = $timetables->count();
                $timetables->delete();
                return redirect()->back()->with('success', "Deleted {$count} timetable entries.");

            case 'toggle_status':
                $timetables->each(function($timetable) {
                    $timetable->update(['is_active' => !$timetable->is_active]);
                });
                return redirect()->back()->with('success', 'Updated status for selected entries.');

            case 'export':
                // Handle export functionality
                return redirect()->back()->with('info', 'Export functionality will be implemented.');

            default:
                return redirect()->back()->with('error', 'Invalid action.');
        }
    }

    /**
     * Check for timetable conflicts.
     */
    public function checkConflicts(Request $request): JsonResponse
    {
        $conflicts = [];
        
        // Get all active timetables
        $timetables = Timetable::where('is_active', true)
            ->with(['teacher.user', 'class', 'subject'])
            ->get()
            ->groupBy(['day_of_week', 'teacher_id']);

        foreach ($timetables as $day => $teacherGroups) {
            foreach ($teacherGroups as $teacherId => $schedules) {
                $timeSlots = [];
                
                foreach ($schedules as $schedule) {
                    $startTime = \Carbon\Carbon::parse($schedule->start_time);
                    $endTime = \Carbon\Carbon::parse($schedule->end_time);
                    
                    // Check for overlapping time slots
                    foreach ($timeSlots as $existingSlot) {
                        $existingStart = \Carbon\Carbon::parse($existingSlot['start_time']);
                        $existingEnd = \Carbon\Carbon::parse($existingSlot['end_time']);
                        
                        if ($startTime->lt($existingEnd) && $endTime->gt($existingStart)) {
                            $conflicts[] = [
                                'type' => 'teacher_conflict',
                                'teacher' => $schedule->teacher->user->name,
                                'day' => $day,
                                'time' => $startTime->format('H:i') . ' - ' . $endTime->format('H:i'),
                                'conflicting_schedules' => [
                                    [
                                        'subject' => $schedule->subject->name,
                                        'class' => $schedule->class->name
                                    ],
                                    [
                                        'subject' => $existingSlot['subject'],
                                        'class' => $existingSlot['class']
                                    ]
                                ]
                            ];
                        }
                    }
                    
                    $timeSlots[] = [
                        'start_time' => $schedule->start_time,
                        'end_time' => $schedule->end_time,
                        'subject' => $schedule->subject->name,
                        'class' => $schedule->class->name
                    ];
                }
            }
        }

        return response()->json([
            'conflicts' => $conflicts,
            'total_conflicts' => count($conflicts)
        ]);
    }

    /**
     * Export timetables to CSV.
     */
    public function export(Request $request)
    {
        $query = Timetable::with(['teacher.user', 'class', 'subject', 'academicTerm']);

        // Apply filters
        if ($request->filled('teacher_id')) {
            $query->where('teacher_id', $request->teacher_id);
        }

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        if ($request->filled('day_of_week')) {
            $query->where('day_of_week', $request->day_of_week);
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $timetables = $query->orderBy('day_of_week')->orderBy('start_time')->get();

        $csvData = [
            ['Day', 'Start Time', 'End Time', 'Teacher', 'Class', 'Subject', 'Room', 'Academic Term', 'Status', 'Created Date']
        ];

        foreach ($timetables as $timetable) {
            $csvData[] = [
                ucfirst($timetable->day_of_week),
                $timetable->start_time,
                $timetable->end_time,
                $timetable->teacher->user->name,
                $timetable->class->name,
                $timetable->subject->name,
                $timetable->room ?? 'N/A',
                $timetable->academicTerm->name ?? 'N/A',
                $timetable->is_active ? 'Active' : 'Inactive',
                $timetable->created_at->format('Y-m-d H:i:s')
            ];
        }

        $filename = 'timetables_export_' . now()->format('Y_m_d_H_i_s') . '.csv';
        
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
     * Export selected timetables to CSV.
     */
    public function exportSelected(Request $request)
    {
        $request->validate([
            'timetable_ids' => 'required|array',
            'timetable_ids.*' => 'exists:timetables,id'
        ]);

        $timetables = Timetable::with(['teacher.user', 'class', 'subject', 'academicTerm'])
                               ->whereIn('id', $request->timetable_ids)
                               ->orderBy('day_of_week')
                               ->orderBy('start_time')
                               ->get();

        $csvData = [
            ['Day', 'Start Time', 'End Time', 'Teacher', 'Class', 'Subject', 'Room', 'Academic Term', 'Status', 'Created Date']
        ];

        foreach ($timetables as $timetable) {
            $csvData[] = [
                ucfirst($timetable->day_of_week),
                $timetable->start_time,
                $timetable->end_time,
                $timetable->teacher->user->name,
                $timetable->class->name,
                $timetable->subject->name,
                $timetable->room ?? 'N/A',
                $timetable->academicTerm->name ?? 'N/A',
                $timetable->is_active ? 'Active' : 'Inactive',
                $timetable->created_at->format('Y-m-d H:i:s')
            ];
        }

        $filename = 'selected_timetables_export_' . now()->format('Y_m_d_H_i_s') . '.csv';
        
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
     * Export timetables to PDF.
     */
    public function exportPDF(Request $request)
    {
        $query = Timetable::with(['teacher.user', 'class', 'subject', 'academicTerm']);

        // Apply filters
        if ($request->filled('teacher_id')) {
            $query->where('teacher_id', $request->teacher_id);
        }

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        if ($request->filled('day_of_week')) {
            $query->where('day_of_week', $request->day_of_week);
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $timetables = $query->orderBy('day_of_week')->orderBy('start_time')->get();

        // Group by day for better PDF layout
        $timetablesByDay = $timetables->groupBy('day_of_week');

        $html = view('admin.timetables.pdf', compact('timetablesByDay'))->render();

        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $filename = 'timetables_export_' . now()->format('Y_m_d_H_i_s') . '.pdf';
        
        return $dompdf->stream($filename);
    }

    /**
     * Export timetables to calendar format (ICS).
     */
    public function exportCalendar(Request $request)
    {
        $query = Timetable::with(['teacher.user', 'class', 'subject', 'academicTerm']);

        // Apply filters
        if ($request->filled('teacher_id')) {
            $query->where('teacher_id', $request->teacher_id);
        }

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        if ($request->filled('day_of_week')) {
            $query->where('day_of_week', $request->day_of_week);
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $timetables = $query->orderBy('day_of_week')->orderBy('start_time')->get();

        $icsContent = "BEGIN:VCALENDAR\r\n";
        $icsContent .= "VERSION:2.0\r\n";
        $icsContent .= "PRODID:-//School Management System//Timetable Export//EN\r\n";
        $icsContent .= "CALSCALE:GREGORIAN\r\n";
        $icsContent .= "METHOD:PUBLISH\r\n";

        foreach ($timetables as $timetable) {
            $icsContent .= "BEGIN:VEVENT\r\n";
            $icsContent .= "UID:" . uniqid() . "@sms.com\r\n";
            $icsContent .= "DTSTART:" . date('Ymd\THis', strtotime($timetable->start_time)) . "\r\n";
            $icsContent .= "DTEND:" . date('Ymd\THis', strtotime($timetable->end_time)) . "\r\n";
            $icsContent .= "SUMMARY:" . $timetable->subject->name . " - " . $timetable->class->name . "\r\n";
            $icsContent .= "DESCRIPTION:Teacher: " . $timetable->teacher->user->name . "\\nRoom: " . ($timetable->room ?? 'N/A') . "\r\n";
            $icsContent .= "LOCATION:" . ($timetable->room ?? 'Classroom') . "\r\n";
            $icsContent .= "RRULE:FREQ=WEEKLY;BYDAY=" . strtoupper(substr($timetable->day_of_week, 0, 2)) . "\r\n";
            $icsContent .= "END:VEVENT\r\n";
        }

        $icsContent .= "END:VCALENDAR\r\n";

        $filename = 'timetables_export_' . now()->format('Y_m_d_H_i_s') . '.ics';
        
        return response($icsContent)
            ->header('Content-Type', 'text/calendar; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * Clone timetable from previous term
     */
    public function cloneFromPreviousTerm(Request $request): JsonResponse
    {
        $targetClassId = $request->get('class_id');
        $targetTermId = $request->get('target_term_id');
        $sourceTermId = $request->get('source_term_id');

        $sourceTimetables = Timetable::where('academic_term_id', $sourceTermId)
            ->where('class_id', $targetClassId)
            ->get();

        if ($sourceTimetables->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No timetable found for the selected term'
            ]);
        }

        $clonedCount = 0;
        foreach ($sourceTimetables as $source) {
            $newTimetable = $source->replicate();
            $newTimetable->academic_term_id = $targetTermId;
            $newTimetable->created_by = Auth::id();
            $newTimetable->is_published = false;
            $newTimetable->version = '1.0';
            $newTimetable->save();
            $clonedCount++;
        }

        return response()->json([
            'success' => true,
            'message' => "{$clonedCount} timetable entries cloned successfully"
        ]);
    }

    /**
     * Generate time slots for display
     */
    private function generateTimeSlots(): array
    {
        $slots = [];
        $start = Carbon::parse('08:00');
        $end = Carbon::parse('17:00');

        while ($start < $end) {
            $slotEnd = $start->copy()->addMinutes(45);
            $slots[] = [
                'start' => $start->format('H:i'),
                'end' => $slotEnd->format('H:i'),
                'display' => $start->format('H:i') . ' - ' . $slotEnd->format('H:i')
            ];
            $start->addMinutes(45);
        }

        return $slots;
    }

    /**
     * Get available rooms
     */
    private function getAvailableRooms(): array
    {
        return [
            'A101', 'A102', 'A103', 'A104', 'A105',
            'B101', 'B102', 'B103', 'B104', 'B105',
            'Lab1', 'Lab2', 'Computer Lab', 'Physics Lab', 'Chemistry Lab',
            'Library', 'Auditorium', 'Gym', 'Music Room', 'Art Room'
        ];
    }

    /**
     * Check if there are significant changes requiring version update
     */
    private function hasSignificantChanges(Timetable $timetable, array $newData): bool
    {
        $significantFields = ['day_of_week', 'start_time', 'end_time', 'teacher_id', 'room_number'];
        
        foreach ($significantFields as $field) {
            if (isset($newData[$field]) && $timetable->$field != $newData[$field]) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Get event date time for calendar
     */
    private function getEventDateTime(int $dayOfWeek, string $time): string
    {
        $weekStart = now()->startOfWeek();
        $eventDate = $weekStart->copy()->addDays($dayOfWeek - 1);
        return $eventDate->format('Y-m-d') . ' ' . $time;
    }

    /**
     * Display student's timetable
     */
    public function studentTimetable(Request $request): View
    {
        $user = Auth::user();
        $student = $user->student;
        
        if (!$student) {
            abort(404, 'Student profile not found');
        }

        $view = $request->get('view', 'week'); // week, day, list
        $currentTerm = AcademicTerm::where('is_current', true)->first();
        
        // Get student's class timetable
        $timetablesQuery = Timetable::with(['class', 'subject', 'teacher.user', 'academicTerm'])
            ->byClass($student->class_id)
            ->active()
            ->currentTerm();
            
        $timetables = $timetablesQuery->orderByTime()->get();
        
        // Group by day for display
        $timetableByDay = $timetables->groupBy('day_of_week');
        
        // Get time slots for grid view
        $timeSlots = $this->generateTimeSlots();
        
        // Get current day's classes
        $todayClasses = $timetables->where('day_of_week', now()->dayOfWeek)
                                  ->sortBy('start_time');
        
        // Get next class
        $nextClass = $todayClasses->where('start_time', '>', now()->format('H:i:s'))->first();
        
        // Get upcoming week's schedule
        $weekStart = now()->startOfWeek();
        $weekSchedule = [];
        
        for ($i = 0; $i < 7; $i++) {
            $date = $weekStart->copy()->addDays($i);
            $dayOfWeek = $date->dayOfWeek == 0 ? 7 : $date->dayOfWeek; // Convert Sunday from 0 to 7
            
            $weekSchedule[$date->format('Y-m-d')] = [
                'date' => $date,
                'day_name' => $date->format('l'),
                'classes' => $timetableByDay->get($dayOfWeek, collect())
            ];
        }
        
        return view('students.timetable', compact(
            'timetables',
            'timetableByDay', 
            'timeSlots',
            'weekSchedule',
            'todayClasses',
            'nextClass',
            'view',
            'currentTerm',
            'student'
        ));
    }
} 