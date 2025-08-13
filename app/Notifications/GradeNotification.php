<?php

namespace App\Notifications;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;

class GradeNotification extends BaseNotification
{
    private $grade;
    private $student;
    private $subject;
    private $type; // 'new_grade', 'grade_updated', 'results_published', 'report_card_ready'

    public function __construct(Grade $grade, Student $student, Subject $subject, string $type = 'new_grade')
    {
        $this->grade = $grade;
        $this->student = $student;
        $this->subject = $subject;
        $this->type = $type;
        
        // Set priority based on type
        $this->priority = match($type) {
            'results_published' => 'high',
            'report_card_ready' => 'high',
            'new_grade' => 'medium',
            'grade_updated' => 'low',
            default => 'medium'
        };
    }

    protected function getTitle()
    {
        return match($this->type) {
            'new_grade' => 'New Grade Posted',
            'grade_updated' => 'Grade Updated',
            'results_published' => 'Results Published',
            'report_card_ready' => 'Report Card Ready',
            default => 'Grade Update'
        };
    }

    protected function getMessage()
    {
        $studentName = $this->student->first_name . ' ' . $this->student->last_name;
        $subjectName = $this->subject->name;
        $gradeValue = $this->grade->grade;
        
        return match($this->type) {
            'new_grade' => "A new grade has been posted for {$studentName} in {$subjectName}. Grade: {$gradeValue}",
            'grade_updated' => "The grade for {$studentName} in {$subjectName} has been updated. New grade: {$gradeValue}",
            'results_published' => "Results for {$subjectName} have been published. {$studentName} scored {$gradeValue}",
            'report_card_ready' => "The report card for {$studentName} is now ready for download and review.",
            default => "Grade update for {$studentName} in {$subjectName}"
        };
    }

    protected function getSubject()
    {
        return $this->getTitle() . ' - ' . $this->student->first_name . ' ' . $this->student->last_name;
    }

    protected function getSmsMessage()
    {
        $studentName = $this->student->first_name . ' ' . $this->student->last_name;
        $subjectName = $this->subject->name;
        $gradeValue = $this->grade->grade;
        
        return match($this->type) {
            'new_grade' => "New grade for {$studentName} in {$subjectName}: {$gradeValue}",
            'grade_updated' => "Updated grade for {$studentName} in {$subjectName}: {$gradeValue}",
            'results_published' => "Results published! {$studentName} - {$subjectName}: {$gradeValue}",
            'report_card_ready' => "Report card ready for {$studentName}. Download now!",
            default => "Grade update for {$studentName}"
        };
    }

    protected function getNotificationType()
    {
        return 'grade';
    }

    protected function getActionUrl()
    {
        return match($this->type) {
            'report_card_ready' => route('report-cards.show', $this->student->id),
            default => route('student.grades', $this->student->id)
        };
    }

    protected function getActionText()
    {
        return match($this->type) {
            'report_card_ready' => 'Download Report Card',
            default => 'View Grades'
        };
    }

    protected function getIcon()
    {
        return match($this->type) {
            'new_grade' => 'plus-circle',
            'grade_updated' => 'edit',
            'results_published' => 'trophy',
            'report_card_ready' => 'file-download',
            default => 'star'
        };
    }
} 