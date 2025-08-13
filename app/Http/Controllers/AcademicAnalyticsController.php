<?php

namespace App\Http\Controllers;

use App\Services\AcademicAnalyticsService;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\AcademicTerm;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class AcademicAnalyticsController extends Controller
{
    protected $analyticsService;

    public function __construct(AcademicAnalyticsService $analyticsService)
    {
        $this->analyticsService = $analyticsService;
    }

    /**
     * Analytics dashboard overview.
     */
    public function dashboard(Request $request): View
    {
        $user = Auth::user();
        $currentTerm = AcademicTerm::where('is_current', true)->first();
        
        $data = [
            'current_term' => $currentTerm,
            'academic_terms' => AcademicTerm::orderBy('start_date', 'desc')->get(),
            'user_role' => $user->role->slug ?? 'unknown',
        ];

        // Role-specific dashboard data
        switch ($user->role->slug ?? '') {
            case 'super_admin':
                $data = array_merge($data, $this->getAdminDashboardData($request));
                break;
            case 'subject_teacher':
            case 'class_teacher':
                $data = array_merge($data, $this->getTeacherDashboardData($request));
                break;
            case 'student':
                $data = array_merge($data, $this->getStudentDashboardData($request));
                break;
            case 'parent':
                $data = array_merge($data, $this->getParentDashboardData($request));
                break;
        }

        return view('analytics.dashboard', $data);
    }

    /**
     * Student performance analytics.
     */
    public function studentPerformance(Request $request, int $studentId): View
    {
        $termId = $request->get('term_id');
        $analytics = $this->analyticsService->getStudentPerformanceAnalytics($studentId, $termId);
        
        return view('analytics.student-performance', [
            'analytics' => $analytics,
            'student_id' => $studentId,
            'term_id' => $termId,
            'academic_terms' => AcademicTerm::orderBy('start_date', 'desc')->get(),
        ]);
    }

    /**
     * Class performance analytics.
     */
    public function classPerformance(Request $request, int $classId): View
    {
        $termId = $request->get('term_id');
        $analytics = $this->analyticsService->getClassPerformanceAnalytics($classId, $termId);
        
        return view('analytics.class-performance', [
            'analytics' => $analytics,
            'class_id' => $classId,
            'term_id' => $termId,
            'academic_terms' => AcademicTerm::orderBy('start_date', 'desc')->get(),
        ]);
    }

    /**
     * Subject performance analytics.
     */
    public function subjectPerformance(Request $request, int $subjectId): View
    {
        $termId = $request->get('term_id');
        $analytics = $this->analyticsService->getSubjectPerformanceAnalytics($subjectId, $termId);
        
        return view('analytics.subject-performance', [
            'analytics' => $analytics,
            'subject_id' => $subjectId,
            'term_id' => $termId,
            'academic_terms' => AcademicTerm::orderBy('start_date', 'desc')->get(),
        ]);
    }

    /**
     * Teacher performance analytics.
     */
    public function teacherPerformance(Request $request, int $teacherId): View
    {
        $termId = $request->get('term_id');
        $analytics = $this->analyticsService->getTeacherPerformanceAnalytics($teacherId, $termId);
        
        return view('analytics.teacher-performance', [
            'analytics' => $analytics,
            'teacher_id' => $teacherId,
            'term_id' => $termId,
            'academic_terms' => AcademicTerm::orderBy('start_date', 'desc')->get(),
        ]);
    }

    /**
     * Attendance analytics.
     */
    public function attendance(Request $request): View
    {
        $classId = $request->get('class_id');
        $termId = $request->get('term_id');
        $analytics = $this->analyticsService->getAttendanceAnalytics($classId, $termId);
        
        return view('analytics.attendance', [
            'analytics' => $analytics,
            'class_id' => $classId,
            'term_id' => $termId,
            'classes' => SchoolClass::with('classTeacher.user')->get(),
            'academic_terms' => AcademicTerm::orderBy('start_date', 'desc')->get(),
        ]);
    }

    /**
     * Predictive analytics for student outcomes.
     */
    public function predictive(Request $request, int $studentId): View
    {
        $analytics = $this->analyticsService->getPredictiveAnalytics($studentId);
        
        return view('analytics.predictive', [
            'analytics' => $analytics,
            'student_id' => $studentId,
            'student' => Student::with('user', 'schoolClass')->findOrFail($studentId),
        ]);
    }

    /**
     * Comparative analysis across classes, subjects, or teachers.
     */
    public function comparative(Request $request): View
    {
        $type = $request->get('type', 'class');
        $termId = $request->get('term_id');
        $analytics = $this->analyticsService->getComparativeAnalysis($type, $termId);
        
        return view('analytics.comparative', [
            'analytics' => $analytics,
            'type' => $type,
            'term_id' => $termId,
            'academic_terms' => AcademicTerm::orderBy('start_date', 'desc')->get(),
        ]);
    }

    /**
     * API endpoint for chart data.
     */
    public function chartData(Request $request): JsonResponse
    {
        $type = $request->get('type');
        $id = $request->get('id');
        $termId = $request->get('term_id');

        $data = [];

        switch ($type) {
            case 'student_trends':
                $analytics = $this->analyticsService->getStudentPerformanceAnalytics($id, $termId);
                $data = $analytics['grade_trends'];
                break;
            
            case 'class_distribution':
                $analytics = $this->analyticsService->getClassPerformanceAnalytics($id, $termId);
                $data = $analytics['grade_distribution'];
                break;
            
            case 'subject_distribution':
                $analytics = $this->analyticsService->getSubjectPerformanceAnalytics($id, $termId);
                $data = $analytics['grade_distribution'];
                break;
            
            case 'attendance_trends':
                $analytics = $this->analyticsService->getAttendanceAnalytics($id, $termId);
                $data = $analytics['daily_trends'];
                break;
            
            case 'comparative_analysis':
                $comparisonType = $request->get('comparison_type', 'class');
                $data = $this->analyticsService->getComparativeAnalysis($comparisonType, $termId);
                break;
        }

        return response()->json($data);
    }

    /**
     * Export analytics data to Excel/CSV.
     */
    public function exportAnalytics(Request $request)
    {
        $type = $request->get('type');
        $format = $request->get('format', 'csv');
        
        // Implementation for exporting analytics data
        // This would typically use Laravel Excel or similar package
        
        return response()->json(['message' => 'Export functionality to be implemented']);
    }

    /**
     * Get admin dashboard data.
     */
    private function getAdminDashboardData(Request $request): array
    {
        $termId = $request->get('term_id');
        $currentTerm = AcademicTerm::where('is_current', true)->first();
        
        return [
            'overview_stats' => [
                'total_students' => Student::count(),
                'total_teachers' => Teacher::count(),
                'total_classes' => SchoolClass::count(),
                'total_subjects' => Subject::count(),
            ],
            'comparative_analysis' => $this->analyticsService->getComparativeAnalysis('class', $termId),
            'attendance_overview' => $this->analyticsService->getAttendanceAnalytics(null, $termId),
        ];
    }

    /**
     * Get teacher dashboard data.
     */
    private function getTeacherDashboardData(Request $request): array
    {
        $teacher = Auth::user()->teacher;
        if (!$teacher) {
            return [];
        }

        $termId = $request->get('term_id');
        $teacherAnalytics = $this->analyticsService->getTeacherPerformanceAnalytics($teacher->id, $termId);
        
        // Get analytics for teacher's classes
        $classAnalytics = [];
        foreach ($teacher->classes as $class) {
            $classAnalytics[] = $this->analyticsService->getClassPerformanceAnalytics($class->id, $termId);
        }

        return [
            'teacher_analytics' => $teacherAnalytics,
            'class_analytics' => $classAnalytics,
            'my_classes' => $teacher->classes,
            'my_subjects' => $teacher->subjects,
        ];
    }

    /**
     * Get student dashboard data.
     */
    private function getStudentDashboardData(Request $request): array
    {
        $student = Auth::user()->student;
        if (!$student) {
            return [];
        }

        $termId = $request->get('term_id');
        $studentAnalytics = $this->analyticsService->getStudentPerformanceAnalytics($student->id, $termId);
        $predictiveAnalytics = $this->analyticsService->getPredictiveAnalytics($student->id);

        return [
            'student_analytics' => $studentAnalytics,
            'predictive_analytics' => $predictiveAnalytics,
            'my_class' => $student->schoolClass,
        ];
    }

    /**
     * Get parent dashboard data.
     */
    private function getParentDashboardData(Request $request): array
    {
        $parent = Auth::user()->studentParent;
        if (!$parent) {
            return [];
        }

        $termId = $request->get('term_id');
        $childrenAnalytics = [];
        
        foreach ($parent->children as $child) {
            $childrenAnalytics[] = [
                'student' => $child,
                'analytics' => $this->analyticsService->getStudentPerformanceAnalytics($child->id, $termId),
                'predictive' => $this->analyticsService->getPredictiveAnalytics($child->id),
            ];
        }

        return [
            'children_analytics' => $childrenAnalytics,
            'my_children' => $parent->children,
        ];
    }

    /**
     * Get at-risk students report.
     */
    public function atRiskStudents(Request $request): View
    {
        $classId = $request->get('class_id');
        $termId = $request->get('term_id');
        
        $atRiskStudents = [];
        
        if ($classId) {
            $classAnalytics = $this->analyticsService->getClassPerformanceAnalytics($classId, $termId);
            $atRiskStudents = $classAnalytics['at_risk_students'];
        } else {
            // Get at-risk students from all classes
            $classes = SchoolClass::all();
            foreach ($classes as $class) {
                $classAnalytics = $this->analyticsService->getClassPerformanceAnalytics($class->id, $termId);
                $atRiskStudents = array_merge($atRiskStudents, $classAnalytics['at_risk_students']);
            }
        }

        return view('analytics.at-risk-students', [
            'at_risk_students' => $atRiskStudents,
            'class_id' => $classId,
            'term_id' => $termId,
            'classes' => SchoolClass::with('classTeacher.user')->get(),
            'academic_terms' => AcademicTerm::orderBy('start_date', 'desc')->get(),
        ]);
    }

    /**
     * Performance trends report.
     */
    public function performanceTrends(Request $request): View
    {
        $type = $request->get('type', 'class');
        $id = $request->get('id');
        $termId = $request->get('term_id');
        
        $trends = [];
        
        switch ($type) {
            case 'student':
                $analytics = $this->analyticsService->getStudentPerformanceAnalytics($id, $termId);
                $trends = $analytics['grade_trends'];
                break;
            case 'class':
                $analytics = $this->analyticsService->getClassPerformanceAnalytics($id, $termId);
                $trends = $analytics['performance_trends'] ?? [];
                break;
            case 'subject':
                $analytics = $this->analyticsService->getSubjectPerformanceAnalytics($id, $termId);
                $trends = $analytics['improvement_trends'] ?? [];
                break;
        }

        return view('analytics.performance-trends', [
            'trends' => $trends,
            'type' => $type,
            'id' => $id,
            'term_id' => $termId,
            'students' => Student::with('user', 'schoolClass')->get(),
            'classes' => SchoolClass::with('classTeacher.user')->get(),
            'subjects' => Subject::all(),
            'academic_terms' => AcademicTerm::orderBy('start_date', 'desc')->get(),
        ]);
    }

    /**
     * Detailed attendance report.
     */
    public function attendanceReport(Request $request): View
    {
        $classId = $request->get('class_id');
        $termId = $request->get('term_id');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        
        $attendanceAnalytics = $this->analyticsService->getAttendanceAnalytics($classId, $termId);
        
        return view('analytics.attendance-report', [
            'analytics' => $attendanceAnalytics,
            'class_id' => $classId,
            'term_id' => $termId,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'classes' => SchoolClass::with('classTeacher.user')->get(),
            'academic_terms' => AcademicTerm::orderBy('start_date', 'desc')->get(),
        ]);
    }

    // Export methods (placeholders for future PDF/Excel implementation)

    /**
     * Export student performance report.
     */
    public function exportStudentReport(Request $request, int $studentId)
    {
        // Placeholder for PDF/Excel export
        $termId = $request->get('term_id');
        $analytics = $this->analyticsService->getStudentPerformanceAnalytics($studentId, $termId);
        
        // TODO: Implement PDF generation
        return response()->json(['message' => 'Export functionality will be implemented']);
    }

    /**
     * Export class performance report.
     */
    public function exportClassReport(Request $request, int $classId)
    {
        // Placeholder for PDF/Excel export
        $termId = $request->get('term_id');
        $analytics = $this->analyticsService->getClassPerformanceAnalytics($classId, $termId);
        
        // TODO: Implement PDF generation
        return response()->json(['message' => 'Export functionality will be implemented']);
    }

    /**
     * Export subject performance report.
     */
    public function exportSubjectReport(Request $request, int $subjectId)
    {
        // Placeholder for PDF/Excel export
        $termId = $request->get('term_id');
        $analytics = $this->analyticsService->getSubjectPerformanceAnalytics($subjectId, $termId);
        
        // TODO: Implement PDF generation
        return response()->json(['message' => 'Export functionality will be implemented']);
    }

    /**
     * Export teacher performance report.
     */
    public function exportTeacherReport(Request $request, int $teacherId)
    {
        // Placeholder for PDF/Excel export
        $termId = $request->get('term_id');
        $analytics = $this->analyticsService->getTeacherPerformanceAnalytics($teacherId, $termId);
        
        // TODO: Implement PDF generation
        return response()->json(['message' => 'Export functionality will be implemented']);
    }

    /**
     * Export attendance report.
     */
    public function exportAttendanceReport(Request $request)
    {
        // Placeholder for PDF/Excel export
        $classId = $request->get('class_id');
        $termId = $request->get('term_id');
        $analytics = $this->analyticsService->getAttendanceAnalytics($classId, $termId);
        
        // TODO: Implement PDF generation
        return response()->json(['message' => 'Export functionality will be implemented']);
    }

    /**
     * Export teacher performance report.
     */
    public function exportTeacherPerformance(Request $request)
    {
        $termId = $request->get('term_id');
        $teacherId = $request->get('teacher_id');
        
        $analytics = $this->analyticsService->getTeacherPerformanceAnalytics($teacherId, $termId);
        
        $csvData = [
            ['Metric', 'Value', 'Teacher', 'Period']
        ];

        // Add performance metrics
        $csvData[] = ['Average Grade', number_format($analytics['average_grade'], 2), $analytics['teacher_name'] ?? 'N/A', $analytics['term_name'] ?? 'N/A'];
        $csvData[] = ['Total Students', $analytics['total_students'], $analytics['teacher_name'] ?? 'N/A', $analytics['term_name'] ?? 'N/A'];
        $csvData[] = ['Pass Rate', number_format($analytics['pass_rate'], 2) . '%', $analytics['teacher_name'] ?? 'N/A', $analytics['term_name'] ?? 'N/A'];
        $csvData[] = ['Subject Performance', number_format($analytics['subject_performance'], 2) . '%', $analytics['teacher_name'] ?? 'N/A', $analytics['term_name'] ?? 'N/A'];

        // Add subject breakdown
        if (isset($analytics['subject_breakdown'])) {
            foreach ($analytics['subject_breakdown'] as $subject => $data) {
                $csvData[] = ['', '', '', '']; // Empty row for separation
                $csvData[] = [$subject, '', '', ''];
                $csvData[] = ['Average Grade', number_format($data['average_grade'], 2), $subject, $analytics['term_name'] ?? 'N/A'];
                $csvData[] = ['Pass Rate', number_format($data['pass_rate'], 2) . '%', $subject, $analytics['term_name'] ?? 'N/A'];
                $csvData[] = ['Total Students', $data['total_students'], $subject, $analytics['term_name'] ?? 'N/A'];
            }
        }

        $filename = 'teacher_performance_export_' . now()->format('Y_m_d_H_i_s') . '.csv';
        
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
     * Export subject performance report.
     */
    public function exportSubjectPerformance(Request $request)
    {
        $termId = $request->get('term_id');
        $subjectId = $request->get('subject_id');
        
        $analytics = $this->analyticsService->getSubjectPerformanceAnalytics($subjectId, $termId);
        
        $csvData = [
            ['Metric', 'Value', 'Subject', 'Period']
        ];

        // Add performance metrics
        $csvData[] = ['Average Grade', number_format($analytics['average_grade'], 2), $analytics['subject_name'] ?? 'N/A', $analytics['term_name'] ?? 'N/A'];
        $csvData[] = ['Total Students', $analytics['total_students'], $analytics['subject_name'] ?? 'N/A', $analytics['term_name'] ?? 'N/A'];
        $csvData[] = ['Pass Rate', number_format($analytics['pass_rate'], 2) . '%', $analytics['subject_name'] ?? 'N/A', $analytics['term_name'] ?? 'N/A'];
        $csvData[] = ['Highest Grade', $analytics['highest_grade'], $analytics['subject_name'] ?? 'N/A', $analytics['term_name'] ?? 'N/A'];
        $csvData[] = ['Lowest Grade', $analytics['lowest_grade'], $analytics['subject_name'] ?? 'N/A', $analytics['term_name'] ?? 'N/A'];

        // Add class breakdown
        if (isset($analytics['class_breakdown'])) {
            foreach ($analytics['class_breakdown'] as $class => $data) {
                $csvData[] = ['', '', '', '']; // Empty row for separation
                $csvData[] = [$class, '', '', ''];
                $csvData[] = ['Average Grade', number_format($data['average_grade'], 2), $class, $analytics['term_name'] ?? 'N/A'];
                $csvData[] = ['Pass Rate', number_format($data['pass_rate'], 2) . '%', $class, $analytics['term_name'] ?? 'N/A'];
                $csvData[] = ['Total Students', $data['total_students'], $class, $analytics['term_name'] ?? 'N/A'];
            }
        }

        $filename = 'subject_performance_export_' . now()->format('Y_m_d_H_i_s') . '.csv';
        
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
     * Export student performance report.
     */
    public function exportStudentPerformance(Request $request)
    {
        $termId = $request->get('term_id');
        $studentId = $request->get('student_id');
        
        $analytics = $this->analyticsService->getStudentPerformanceAnalytics($studentId, $termId);
        
        $csvData = [
            ['Metric', 'Value', 'Student', 'Period']
        ];

        // Add performance metrics
        $csvData[] = ['Average Grade', number_format($analytics['average_grade'], 2), $analytics['student_name'] ?? 'N/A', $analytics['term_name'] ?? 'N/A'];
        $csvData[] = ['Total Subjects', $analytics['total_subjects'], $analytics['student_name'] ?? 'N/A', $analytics['term_name'] ?? 'N/A'];
        $csvData[] = ['Pass Rate', number_format($analytics['pass_rate'], 2) . '%', $analytics['student_name'] ?? 'N/A', $analytics['term_name'] ?? 'N/A'];
        $csvData[] = ['Rank in Class', $analytics['class_rank'] ?? 'N/A', $analytics['student_name'] ?? 'N/A', $analytics['term_name'] ?? 'N/A'];

        // Add subject breakdown
        if (isset($analytics['subject_breakdown'])) {
            foreach ($analytics['subject_breakdown'] as $subject => $data) {
                $csvData[] = ['', '', '', '']; // Empty row for separation
                $csvData[] = [$subject, '', '', ''];
                $csvData[] = ['Grade', $data['grade'], $subject, $analytics['term_name'] ?? 'N/A'];
                $csvData[] = ['Percentage', number_format($data['percentage'], 2) . '%', $subject, $analytics['term_name'] ?? 'N/A'];
                $csvData[] = ['Status', $data['status'], $subject, $analytics['term_name'] ?? 'N/A'];
            }
        }

        $filename = 'student_performance_export_' . now()->format('Y_m_d_H_i_s') . '.csv';
        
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
     * Export predictive analytics report.
     */
    public function exportPredictive(Request $request)
    {
        $termId = $request->get('term_id');
        $classId = $request->get('class_id');
        
        $predictions = $this->analyticsService->getPredictiveAnalytics($classId, $termId);
        
        $csvData = [
            ['Student', 'Predicted Performance', 'Risk Level', 'Recommendations', 'Period']
        ];

        foreach ($predictions as $prediction) {
            $csvData[] = [
                $prediction['student_name'],
                number_format($prediction['predicted_performance'], 2) . '%',
                $prediction['risk_level'],
                $prediction['recommendations'],
                $prediction['term_name'] ?? 'N/A'
            ];
        }

        $filename = 'predictive_analytics_export_' . now()->format('Y_m_d_H_i_s') . '.csv';
        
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
     * Export comparative analysis report.
     */
    public function exportComparative(Request $request)
    {
        $termId = $request->get('term_id');
        $comparisonType = $request->get('comparison_type', 'class');
        
        $comparison = $this->analyticsService->getComparativeAnalysis($comparisonType, $termId);
        
        $csvData = [
            ['Entity', 'Average Grade', 'Pass Rate', 'Total Students', 'Rank', 'Period']
        ];

        foreach ($comparison as $entity) {
            $csvData[] = [
                $entity['name'],
                number_format($entity['average_grade'], 2),
                number_format($entity['pass_rate'], 2) . '%',
                $entity['total_students'],
                $entity['rank'],
                $entity['term_name'] ?? 'N/A'
            ];
        }

        $filename = 'comparative_analysis_export_' . now()->format('Y_m_d_H_i_s') . '.csv';
        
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
     * Export class performance report.
     */
    public function exportClassPerformance(Request $request)
    {
        $termId = $request->get('term_id');
        $classId = $request->get('class_id');
        
        $analytics = $this->analyticsService->getClassPerformanceAnalytics($classId, $termId);
        
        $csvData = [
            ['Metric', 'Value', 'Class', 'Period']
        ];

        // Add performance metrics
        $csvData[] = ['Average Grade', number_format($analytics['average_grade'], 2), $analytics['class_name'] ?? 'N/A', $analytics['term_name'] ?? 'N/A'];
        $csvData[] = ['Total Students', $analytics['total_students'], $analytics['class_name'] ?? 'N/A', $analytics['term_name'] ?? 'N/A'];
        $csvData[] = ['Pass Rate', number_format($analytics['pass_rate'], 2) . '%', $analytics['class_name'] ?? 'N/A', $analytics['term_name'] ?? 'N/A'];
        $csvData[] = ['Class Rank', $analytics['class_rank'] ?? 'N/A', $analytics['class_name'] ?? 'N/A', $analytics['term_name'] ?? 'N/A'];

        // Add subject breakdown
        if (isset($analytics['subject_breakdown'])) {
            foreach ($analytics['subject_breakdown'] as $subject => $data) {
                $csvData[] = ['', '', '', '']; // Empty row for separation
                $csvData[] = [$subject, '', '', ''];
                $csvData[] = ['Average Grade', number_format($data['average_grade'], 2), $subject, $analytics['term_name'] ?? 'N/A'];
                $csvData[] = ['Pass Rate', number_format($data['pass_rate'], 2) . '%', $subject, $analytics['term_name'] ?? 'N/A'];
                $csvData[] = ['Total Students', $data['total_students'], $subject, $analytics['term_name'] ?? 'N/A'];
            }
        }

        $filename = 'class_performance_export_' . now()->format('Y_m_d_H_i_s') . '.csv';
        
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
} 