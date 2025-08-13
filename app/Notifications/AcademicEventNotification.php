<?php

namespace App\Notifications;

use App\Models\AcademicEvent;
use App\Models\ExaminationSchedule;

class AcademicEventNotification extends BaseNotification
{
    private $event;
    private $examination;
    private $type; // 'event_reminder', 'event_cancelled', 'event_updated', 'exam_reminder', 'exam_changed'

    public function __construct($data, string $type = 'event_reminder')
    {
        $this->type = $type;
        
        if ($data instanceof AcademicEvent) {
            $this->event = $data;
            $this->priority = $data->priority ?? 'medium';
        } elseif ($data instanceof ExaminationSchedule) {
            $this->examination = $data;
            $this->priority = 'high'; // Exams are always high priority
        }
        
        // Override priority for certain types
        if (in_array($type, ['event_cancelled', 'exam_changed'])) {
            $this->priority = 'urgent';
        }
    }

    protected function getTitle()
    {
        return match($this->type) {
            'event_reminder' => 'Event Reminder',
            'event_cancelled' => 'Event Cancelled',
            'event_updated' => 'Event Updated',
            'exam_reminder' => 'Exam Reminder',
            'exam_changed' => 'Exam Schedule Changed',
            default => 'Academic Event'
        };
    }

    protected function getMessage()
    {
        if ($this->event) {
            $eventTitle = $this->event->title;
            $eventDate = $this->event->start_date->format('F j, Y');
            $timeInfo = $this->event->time_range ? " at {$this->event->time_range}" : '';
            $locationInfo = $this->event->location ? " in {$this->event->location}" : '';
            
            return match($this->type) {
                'event_reminder' => "Don't forget: {$eventTitle} is scheduled for {$eventDate}{$timeInfo}{$locationInfo}.",
                'event_cancelled' => "The event '{$eventTitle}' scheduled for {$eventDate} has been cancelled.",
                'event_updated' => "The event '{$eventTitle}' has been updated. Please check the new details.",
                default => "Academic event: {$eventTitle} on {$eventDate}"
            };
        }
        
        if ($this->examination) {
            $examTitle = $this->examination->examination_name;
            $examDate = $this->examination->exam_date->format('F j, Y');
            $examTime = $this->examination->start_time->format('g:i A') . ' - ' . $this->examination->end_time->format('g:i A');
            $room = $this->examination->room_number;
            
            return match($this->type) {
                'exam_reminder' => "Exam reminder: {$examTitle} is scheduled for {$examDate} from {$examTime} in Room {$room}.",
                'exam_changed' => "IMPORTANT: The schedule for {$examTitle} has been changed. Please check the updated details.",
                default => "Examination: {$examTitle} on {$examDate}"
            };
        }
        
        return "You have an academic event notification.";
    }

    protected function getSubject()
    {
        if ($this->event) {
            return $this->getTitle() . ' - ' . $this->event->title;
        }
        
        if ($this->examination) {
            return $this->getTitle() . ' - ' . $this->examination->examination_name;
        }
        
        return $this->getTitle();
    }

    protected function getSmsMessage()
    {
        if ($this->event) {
            $eventTitle = $this->event->title;
            $eventDate = $this->event->start_date->format('M j');
            
            return match($this->type) {
                'event_reminder' => "Reminder: {$eventTitle} on {$eventDate}",
                'event_cancelled' => "CANCELLED: {$eventTitle} on {$eventDate}",
                'event_updated' => "UPDATED: {$eventTitle} - Check details",
                default => "{$eventTitle} on {$eventDate}"
            };
        }
        
        if ($this->examination) {
            $examTitle = $this->examination->examination_name;
            $examDate = $this->examination->exam_date->format('M j');
            $examTime = $this->examination->start_time->format('g:i A');
            
            return match($this->type) {
                'exam_reminder' => "Exam: {$examTitle} on {$examDate} at {$examTime}",
                'exam_changed' => "URGENT: {$examTitle} schedule changed!",
                default => "Exam: {$examTitle} on {$examDate}"
            };
        }
        
        return "Academic event notification";
    }

    protected function getNotificationType()
    {
        return match($this->type) {
            'exam_reminder', 'exam_changed' => 'exam',
            default => 'event'
        };
    }

    protected function getActionUrl()
    {
        if ($this->event) {
            return route('academic-events.show', $this->event->id);
        }
        
        if ($this->examination) {
            return route('examinations.show', $this->examination->id);
        }
        
        return route('academic-calendar.index');
    }

    protected function getActionText()
    {
        return match($this->type) {
            'event_cancelled' => 'View Details',
            'event_updated' => 'View Changes',
            'exam_changed' => 'View New Schedule',
            default => 'View Event'
        };
    }

    protected function getIcon()
    {
        return match($this->type) {
            'event_cancelled' => 'times-circle',
            'event_updated' => 'edit',
            'exam_reminder' => 'clock',
            'exam_changed' => 'exclamation-triangle',
            'event_reminder' => 'calendar-alt',
            default => 'calendar'
        };
    }
} 