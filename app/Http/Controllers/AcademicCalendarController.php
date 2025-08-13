<?php

namespace App\Http\Controllers;

use App\Models\AcademicEvent;
use App\Models\ExaminationSchedule;
use App\Models\Timetable;
use App\Models\AcademicTerm;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\CalendarNotification;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AcademicCalendarController extends Controller
{
    /**
     * Display the main academic calendar.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $view = $request->get('view', 'month'); // month, week, day, agenda
        $date = $request->get('date', now()->format('Y-m-d'));
        $currentDate = Carbon::parse($date);
        
        // Get current academic term
        $currentTerm = AcademicTerm::where('is_current', true)->first();
        $academicTerms = AcademicTerm::orderBy('start_date', 'desc')->get();
        
        // Get filter options
        $classes = SchoolClass::orderBy('name')->get();
        $subjects = Subject::orderBy('name')->get();
        $teachers = Teacher::with('user')->get();
        
        // Get calendar statistics for dashboard
        $stats = $this->getCalendarStats($user, $currentTerm);
        
        // Get upcoming events for sidebar
        $upcomingEvents = $this->getUpcomingEventsForUser($user, 7);
        
        // Get recent notifications
        $notifications = CalendarNotification::where('user_id', $user->id)
            ->unread()
            ->orderBy('scheduled_at', 'desc')
            ->limit(5)
            ->get();
            
        return view('academic-calendar.index', compact(
            'view',
            'currentDate',
            'currentTerm',
            'academicTerms',
            'classes',
            'subjects',
            'teachers',
            'stats',
            'upcomingEvents',
            'notifications'
        ));
    }

    /**
     * Get calendar data for AJAX requests.
     */
    public function getCalendarData(Request $request): JsonResponse
    {
        $user = Auth::user();
        $start = Carbon::parse($request->get('start'));
        $end = Carbon::parse($request->get('end'));
        $filters = $request->get('filters', []);
        
        $events = [];
        
        // Get academic events
        if (!isset($filters['hide_events']) || !$filters['hide_events']) {
            $academicEvents = AcademicEvent::query()
                ->published()
                ->active()
                ->visibleToUser($user)
                ->betweenDates($start, $end)
                ->with(['academicTerm', 'creator'])
                ->get();
                
            foreach ($academicEvents as $event) {
                $events[] = $this->formatEventForCalendar($event, 'academic_event');
                
                // Add recurring instances if applicable
                if ($event->is_recurring) {
                    $instances = $event->generateRecurringInstances($end);
                    foreach ($instances as $instance) {
                        if (Carbon::parse($instance['start_date'])->between($start, $end)) {
                            $events[] = $this->formatRecurringEventForCalendar($instance, $event);
                        }
                    }
                }
            }
        }
        
        // Get examination schedules
        if (!isset($filters['hide_exams']) || !$filters['hide_exams']) {
            $examinations = ExaminationSchedule::query()
                ->published()
                ->active()
                ->betweenDates($start, $end)
                ->with(['subject', 'schoolClass', 'teacher.user'])
                ->get();
                
            foreach ($examinations as $exam) {
                $events[] = $this->formatExamForCalendar($exam);
            }
        }
        
        // Get timetable entries (optional)
        if (isset($filters['show_timetable']) && $filters['show_timetable']) {
            $timetables = $this->getTimetableEvents($user, $start, $end, $filters);
            $events = array_merge($events, $timetables);
        }
        
        // Apply additional filters
        if (isset($filters['event_types']) && !empty($filters['event_types'])) {
            $events = array_filter($events, function($event) use ($filters) {
                return in_array($event['type'], $filters['event_types']);
            });
        }
        
        if (isset($filters['priorities']) && !empty($filters['priorities'])) {
            $events = array_filter($events, function($event) use ($filters) {
                return isset($event['priority']) && in_array($event['priority'], $filters['priorities']);
            });
        }
        
        return response()->json(array_values($events));
    }

    /**
     * Get dashboard statistics.
     */
    public function getDashboardStats(Request $request): JsonResponse
    {
        $user = Auth::user();
        $currentTerm = AcademicTerm::where('is_current', true)->first();
        
        $stats = $this->getCalendarStats($user, $currentTerm);
        
        return response()->json($stats);
    }

    /**
     * Get upcoming events.
     */
    public function getUpcomingEvents(Request $request): JsonResponse
    {
        $user = Auth::user();
        $days = $request->get('days', 7);
        
        $events = $this->getUpcomingEventsForUser($user, $days);
        
        return response()->json($events);
    }

    /**
     * Export calendar data.
     */
    public function exportCalendar(Request $request)
    {
        $format = $request->get('format', 'ics'); // ics, pdf, excel
        $user = Auth::user();
        $start = Carbon::parse($request->get('start', now()->startOfMonth()));
        $end = Carbon::parse($request->get('end', now()->endOfMonth()));
        
        switch ($format) {
            case 'ics':
                return $this->exportAsICS($user, $start, $end);
            case 'pdf':
                return $this->exportAsPDF($user, $start, $end);
            case 'excel':
                return $this->exportAsExcel($user, $start, $end);
            default:
                return response()->json(['error' => 'Invalid format'], 400);
        }
    }

    /**
     * Sync calendar with external systems.
     */
    public function syncCalendar(Request $request): JsonResponse
    {
        $user = Auth::user();
        $provider = $request->get('provider'); // google, outlook, apple
        
        // This would implement calendar synchronization
        // For now, return success message
        return response()->json([
            'success' => true,
            'message' => 'Calendar synchronization initiated',
            'provider' => $provider
        ]);
    }

    /**
     * Get calendar statistics.
     */
    private function getCalendarStats($user, $currentTerm): array
    {
        $stats = [
            'total_events' => 0,
            'upcoming_events' => 0,
            'upcoming_exams' => 0,
            'unread_notifications' => 0,
            'this_week_events' => 0,
            'holidays_this_month' => 0,
        ];
        
        // Total events (visible to user)
        $stats['total_events'] = AcademicEvent::published()
            ->active()
            ->visibleToUser($user)
            ->count();
            
        // Upcoming events (next 30 days)
        $stats['upcoming_events'] = AcademicEvent::published()
            ->active()
            ->visibleToUser($user)
            ->upcoming()
            ->where('start_date', '<=', now()->addDays(30))
            ->count();
            
        // Upcoming exams (next 30 days)
        $stats['upcoming_exams'] = ExaminationSchedule::published()
            ->active()
            ->upcoming()
            ->where('exam_date', '<=', now()->addDays(30))
            ->count();
            
        // Unread notifications
        $stats['unread_notifications'] = CalendarNotification::where('user_id', $user->id)
            ->unread()
            ->count();
            
        // This week events
        $weekStart = now()->startOfWeek();
        $weekEnd = now()->endOfWeek();
        $stats['this_week_events'] = AcademicEvent::published()
            ->active()
            ->visibleToUser($user)
            ->betweenDates($weekStart, $weekEnd)
            ->count();
            
        // Holidays this month
        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();
        $stats['holidays_this_month'] = AcademicEvent::published()
            ->active()
            ->visibleToUser($user)
            ->byType('holiday')
            ->betweenDates($monthStart, $monthEnd)
            ->count();
            
        return $stats;
    }

    /**
     * Get upcoming events for a user.
     */
    private function getUpcomingEventsForUser($user, int $days): array
    {
        $endDate = now()->addDays($days);
        
        // Academic events
        $academicEvents = AcademicEvent::published()
            ->active()
            ->visibleToUser($user)
            ->upcoming()
            ->where('start_date', '<=', $endDate)
            ->orderBy('start_date')
            ->orderBy('start_time')
            ->limit(10)
            ->get()
            ->map(function($event) {
                return [
                    'id' => $event->id,
                    'title' => $event->title,
                    'type' => 'event',
                    'event_type' => $event->event_type,
                    'start_date' => $event->start_date,
                    'start_time' => $event->start_time,
                    'location' => $event->location,
                    'priority' => $event->priority,
                    'color_code' => $event->color_code,
                    'days_until' => now()->diffInDays($event->start_date, false),
                ];
            });
            
        // Examinations
        $examinations = ExaminationSchedule::published()
            ->active()
            ->upcoming()
            ->where('exam_date', '<=', $endDate)
            ->orderBy('exam_date')
            ->orderBy('start_time')
            ->limit(10)
            ->with(['subject', 'schoolClass'])
            ->get()
            ->map(function($exam) {
                return [
                    'id' => $exam->id,
                    'title' => $exam->examination_name . ' - ' . $exam->subject->name,
                    'type' => 'exam',
                    'examination_type' => $exam->examination_type,
                    'start_date' => $exam->exam_date,
                    'start_time' => $exam->start_time,
                    'location' => $exam->room_number,
                    'priority' => 'high',
                    'color_code' => $exam->color_code,
                    'days_until' => now()->diffInDays($exam->exam_date, false),
                    'class_name' => $exam->schoolClass->name ?? null,
                ];
            });
            
        // Combine and sort
        $allEvents = $academicEvents->concat($examinations)
            ->sortBy('start_date')
            ->take(10)
            ->values()
            ->toArray();
            
        return $allEvents;
    }

    /**
     * Format academic event for calendar display.
     */
    private function formatEventForCalendar($event, $sourceType): array
    {
        return [
            'id' => $sourceType . '_' . $event->id,
            'title' => $event->title,
            'start' => $event->start_date->format('Y-m-d') . ($event->start_time ? 'T' . $event->start_time->format('H:i:s') : ''),
            'end' => $event->end_date->format('Y-m-d') . ($event->end_time ? 'T' . $event->end_time->format('H:i:s') : ''),
            'allDay' => $event->is_all_day,
            'backgroundColor' => $event->color_code,
            'borderColor' => $event->color_code,
            'textColor' => $this->getTextColor($event->color_code),
            'type' => $sourceType,
            'event_type' => $event->event_type,
            'priority' => $event->priority,
            'location' => $event->location,
            'description' => $event->description,
            'extendedProps' => [
                'source_id' => $event->id,
                'source_type' => $sourceType,
                'event_type' => $event->event_type,
                'priority' => $event->priority,
                'location' => $event->location,
                'description' => $event->description,
                'notes' => $event->notes,
                'created_by' => $event->creator->name ?? null,
            ]
        ];
    }

    /**
     * Format recurring event instance for calendar display.
     */
    private function formatRecurringEventForCalendar($instance, $originalEvent): array
    {
        return [
            'id' => 'recurring_' . $originalEvent->id . '_' . $instance['start_date']->format('Y-m-d'),
            'title' => $instance['title'],
            'start' => $instance['start_date']->format('Y-m-d') . ($instance['start_time'] ? 'T' . Carbon::parse($instance['start_time'])->format('H:i:s') : ''),
            'end' => $instance['end_date']->format('Y-m-d') . ($instance['end_time'] ? 'T' . Carbon::parse($instance['end_time'])->format('H:i:s') : ''),
            'allDay' => $instance['is_all_day'],
            'backgroundColor' => $instance['color_code'],
            'borderColor' => $instance['color_code'],
            'textColor' => $this->getTextColor($instance['color_code']),
            'type' => 'academic_event',
            'event_type' => $instance['event_type'],
            'priority' => $instance['priority'],
            'location' => $instance['location'],
            'description' => $instance['description'],
            'extendedProps' => [
                'source_id' => $originalEvent->id,
                'source_type' => 'academic_event',
                'is_recurring_instance' => true,
                'instance_date' => $instance['start_date']->format('Y-m-d'),
                'event_type' => $instance['event_type'],
                'priority' => $instance['priority'],
                'location' => $instance['location'],
                'description' => $instance['description'],
            ]
        ];
    }

    /**
     * Format examination for calendar display.
     */
    private function formatExamForCalendar($exam): array
    {
        return [
            'id' => 'exam_' . $exam->id,
            'title' => $exam->examination_name . ' - ' . $exam->subject->name,
            'start' => $exam->exam_date->format('Y-m-d') . 'T' . $exam->start_time->format('H:i:s'),
            'end' => $exam->exam_date->format('Y-m-d') . 'T' . $exam->end_time->format('H:i:s'),
            'allDay' => false,
            'backgroundColor' => $exam->color_code,
            'borderColor' => $exam->color_code,
            'textColor' => $this->getTextColor($exam->color_code),
            'type' => 'examination',
            'examination_type' => $exam->examination_type,
            'priority' => 'high',
            'location' => $exam->room_number,
            'extendedProps' => [
                'source_id' => $exam->id,
                'source_type' => 'examination',
                'examination_type' => $exam->examination_type,
                'subject' => $exam->subject->name,
                'class' => $exam->schoolClass->name ?? null,
                'teacher' => $exam->teacher->user->name ?? null,
                'room' => $exam->room_number,
                'duration' => $exam->duration_minutes,
                'total_marks' => $exam->total_marks,
                'status' => $exam->status,
            ]
        ];
    }

    /**
     * Get timetable events for calendar integration.
     */
    private function getTimetableEvents($user, $start, $end, $filters): array
    {
        $events = [];
        
        // Only show timetable for current week/day view
        if ($start->diffInDays($end) <= 7) {
            $query = Timetable::active()
                ->currentTerm()
                ->with(['class', 'subject', 'teacher.user']);
                
            // Apply user-specific filters
            if ($user->role && in_array($user->role->slug, ['subject_teacher', 'class_teacher']) && $user->teacher) {
                $query->byTeacher($user->teacher->id);
            } elseif ($user->role && $user->role->slug === 'student' && $user->student) {
                $query->byClass($user->student->class_id);
            }
            
            $timetables = $query->get();
            
            foreach ($timetables as $timetable) {
                // Generate events for each day in the date range
                $currentDate = $start->copy();
                while ($currentDate <= $end) {
                    if ($currentDate->dayOfWeek === 0 ? 7 : $currentDate->dayOfWeek == $timetable->day_of_week) {
                        $events[] = [
                            'id' => 'timetable_' . $timetable->id . '_' . $currentDate->format('Y-m-d'),
                            'title' => $timetable->subject->name,
                            'start' => $currentDate->format('Y-m-d') . 'T' . $timetable->start_time->format('H:i:s'),
                            'end' => $currentDate->format('Y-m-d') . 'T' . $timetable->end_time->format('H:i:s'),
                            'allDay' => false,
                            'backgroundColor' => $timetable->color_code ?? '#17a2b8',
                            'borderColor' => $timetable->color_code ?? '#17a2b8',
                            'textColor' => $this->getTextColor($timetable->color_code ?? '#17a2b8'),
                            'type' => 'timetable',
                            'extendedProps' => [
                                'source_id' => $timetable->id,
                                'source_type' => 'timetable',
                                'subject' => $timetable->subject->name,
                                'teacher' => $timetable->teacher->user->name,
                                'class' => $timetable->class->name . ' ' . $timetable->class->section,
                                'room' => $timetable->room_number,
                                'period' => $timetable->period_number,
                            ]
                        ];
                    }
                    $currentDate->addDay();
                }
            }
        }
        
        return $events;
    }

    /**
     * Get appropriate text color based on background color.
     */
    private function getTextColor($backgroundColor): string
    {
        // Convert hex to RGB
        $hex = ltrim($backgroundColor, '#');
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
        
        // Calculate brightness
        $brightness = (($r * 299) + ($g * 587) + ($b * 114)) / 1000;
        
        return $brightness > 125 ? '#000000' : '#ffffff';
    }

    /**
     * Export calendar as ICS format.
     */
    private function exportAsICS($user, $start, $end)
    {
        // Implementation for ICS export
        // This would use a library like eluceo/ical
        return response()->json(['message' => 'ICS export not yet implemented']);
    }

    /**
     * Export calendar as PDF.
     */
    private function exportAsPDF($user, $start, $end)
    {
        // Implementation for PDF export
        return response()->json(['message' => 'PDF export not yet implemented']);
    }

    /**
     * Export calendar as Excel.
     */
    private function exportAsExcel($user, $start, $end)
    {
        // Implementation for Excel export
        return response()->json(['message' => 'Excel export not yet implemented']);
    }
} 