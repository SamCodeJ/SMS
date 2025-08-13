<?php

namespace App\Services;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\Grade;
use App\Models\GradeSummary;
use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\AcademicTerm;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AcademicAnalyticsService
{
    /**
     * Get comprehensive student performance analytics.
     */
    public function getStudentPerformanceAnalytics(int $studentId, ?int $termId = null): array
    {
        $student = Student::with(['user', 'schoolClass'])->findOrFail($studentId);
        
        // Get current term if not specified
        if (!$termId) {
            $termId = AcademicTerm::where('is_current', true)->value('id');
        }

        $data = [
            'student_info' => [
                'id' => $student->id,
                'name' => $student->user->name,
                'admission_number' => $student->admission_number,
                'class' => $student->schoolClass->name ?? 'N/A',
                'roll_number' => $student->roll_number,
            ],
            'academic_performance' => $this->getStudentAcademicPerformance($studentId, $termId),
            'attendance_analysis' => $this->getStudentAttendanceAnalysis($studentId, $termId),
            'grade_trends' => $this->getStudentGradeTrends($studentId),
            'subject_performance' => $this->getStudentSubjectPerformance($studentId, $termId),
            'class_ranking' => $this->getStudentClassRanking($studentId, $termId),
            'performance_prediction' => $this->predictStudentPerformance($studentId),
        ];

        return $data;
    }

    /**
     * Get class performance analytics.
     */
    public function getClassPerformanceAnalytics(int $classId, ?int $termId = null): array
    {
        $class = SchoolClass::with(['classTeacher.user', 'students'])->findOrFail($classId);
        
        if (!$termId) {
            $termId = AcademicTerm::where('is_current', true)->value('id');
        }

        return [
            'class_info' => [
                'id' => $class->id,
                'name' => $class->name,
                'section' => $class->section,
                'teacher' => $class->classTeacher->user->name ?? 'N/A',
                'total_students' => $class->students->count(),
            ],
            'overall_performance' => $this->getClassOverallPerformance($classId, $termId),
            'subject_analysis' => $this->getClassSubjectAnalysis($classId, $termId),
            'attendance_stats' => $this->getClassAttendanceStats($classId, $termId),
            'grade_distribution' => $this->getClassGradeDistribution($classId, $termId),
            'performance_trends' => $this->getClassPerformanceTrends($classId),
            'top_performers' => $this->getClassTopPerformers($classId, $termId),
            'at_risk_students' => $this->getAtRiskStudents($classId, $termId),
        ];
    }

    /**
     * Get subject performance analytics.
     */
    public function getSubjectPerformanceAnalytics(int $subjectId, ?int $termId = null): array
    {
        $subject = Subject::findOrFail($subjectId);
        
        if (!$termId) {
            $termId = AcademicTerm::where('is_current', true)->value('id');
        }

        return [
            'subject_info' => [
                'id' => $subject->id,
                'name' => $subject->name,
                'code' => $subject->code,
            ],
            'overall_statistics' => $this->getSubjectOverallStats($subjectId, $termId),
            'grade_distribution' => $this->getSubjectGradeDistribution($subjectId, $termId),
            'class_comparison' => $this->getSubjectClassComparison($subjectId, $termId),
            'teacher_performance' => $this->getSubjectTeacherPerformance($subjectId, $termId),
            'difficulty_analysis' => $this->getSubjectDifficultyAnalysis($subjectId, $termId),
            'improvement_trends' => $this->getSubjectImprovementTrends($subjectId),
        ];
    }

    /**
     * Get teacher performance analytics.
     */
    public function getTeacherPerformanceAnalytics(int $teacherId, ?int $termId = null): array
    {
        $teacher = Teacher::with(['user', 'subjects', 'classes'])->findOrFail($teacherId);
        
        if (!$termId) {
            $termId = AcademicTerm::where('is_current', true)->value('id');
        }

        return [
            'teacher_info' => [
                'id' => $teacher->id,
                'name' => $teacher->user->name,
                'employee_id' => $teacher->employee_id,
                'subjects' => $teacher->subjects->pluck('name')->toArray(),
                'classes' => $teacher->classes->pluck('name')->toArray(),
            ],
            'student_performance' => $this->getTeacherStudentPerformance($teacherId, $termId),
            'grade_distribution' => $this->getTeacherGradeDistribution($teacherId, $termId),
            'subject_effectiveness' => $this->getTeacherSubjectEffectiveness($teacherId, $termId),
            'class_management' => $this->getTeacherClassManagement($teacherId, $termId),
            'grading_patterns' => $this->getTeacherGradingPatterns($teacherId, $termId),
            'improvement_impact' => $this->getTeacherImprovementImpact($teacherId),
        ];
    }

    /**
     * Get comprehensive attendance analytics.
     */
    public function getAttendanceAnalytics(?int $classId = null, ?int $termId = null): array
    {
        if (!$termId) {
            $termId = AcademicTerm::where('is_current', true)->value('id');
        }

        $query = Attendance::where('academic_term_id', $termId);
        
        if ($classId) {
            $query->where('class_id', $classId);
        }

        return [
            'overall_stats' => $this->getOverallAttendanceStats($query),
            'daily_trends' => $this->getDailyAttendanceTrends($query),
            'weekly_patterns' => $this->getWeeklyAttendancePatterns($query),
            'class_comparison' => $this->getAttendanceClassComparison($termId),
            'chronic_absentees' => $this->getChronicAbsentees($termId, $classId),
            'attendance_by_day' => $this->getAttendanceByDayOfWeek($query),
            'tardiness_analysis' => $this->getTardinessAnalysis($query),
        ];
    }

    /**
     * Get predictive analytics for student outcomes.
     */
    public function getPredictiveAnalytics(int $studentId): array
    {
        $student = Student::findOrFail($studentId);
        
        return [
            'risk_assessment' => $this->calculateRiskAssessment($studentId),
            'performance_prediction' => $this->predictStudentPerformance($studentId),
            'intervention_recommendations' => $this->getInterventionRecommendations($studentId),
            'graduation_probability' => $this->calculateGraduationProbability($studentId),
            'subject_recommendations' => $this->getSubjectRecommendations($studentId),
        ];
    }

    /**
     * Get comparative analysis across classes or subjects.
     */
    public function getComparativeAnalysis(string $type = 'class', ?int $termId = null): array
    {
        if (!$termId) {
            $termId = AcademicTerm::where('is_current', true)->value('id');
        }

        switch ($type) {
            case 'class':
                return $this->getClassComparativeAnalysis($termId);
            case 'subject':
                return $this->getSubjectComparativeAnalysis($termId);
            case 'teacher':
                return $this->getTeacherComparativeAnalysis($termId);
            default:
                return [];
        }
    }

    /**
     * Get student academic performance metrics.
     */
    private function getStudentAcademicPerformance(int $studentId, int $termId): array
    {
        $gradeSummaries = GradeSummary::where('student_id', $studentId)
            ->where('academic_term_id', $termId)
            ->with('subject')
            ->get();

        $grades = Grade::where('student_id', $studentId)
            ->where('academic_term_id', $termId)
            ->get();

        return [
            'overall_gpa' => $gradeSummaries->avg('grade_points') ?? 0,
            'overall_percentage' => $gradeSummaries->avg('final_percentage') ?? 0,
            'total_subjects' => $gradeSummaries->count(),
            'subjects_passed' => $gradeSummaries->where('status', 'pass')->count(),
            'subjects_failed' => $gradeSummaries->where('status', 'fail')->count(),
            'highest_grade' => $gradeSummaries->max('final_percentage') ?? 0,
            'lowest_grade' => $gradeSummaries->min('final_percentage') ?? 0,
            'total_assessments' => $grades->count(),
            'assessment_average' => $grades->avg('percentage') ?? 0,
        ];
    }

    /**
     * Get student attendance analysis.
     */
    private function getStudentAttendanceAnalysis(int $studentId, int $termId): array
    {
        $attendanceRecords = Attendance::where('student_id', $studentId)
            ->where('academic_term_id', $termId)
            ->get();

        $totalDays = $attendanceRecords->count();
        $presentDays = $attendanceRecords->where('status', 'present')->count();
        $absentDays = $attendanceRecords->whereIn('status', ['absent', 'suspended'])->count();
        $lateDays = $attendanceRecords->where('status', 'late')->count();
        $excusedDays = $attendanceRecords->whereIn('status', ['excused', 'sick'])->count();

        return [
            'total_days' => $totalDays,
            'present_days' => $presentDays,
            'absent_days' => $absentDays,
            'late_days' => $lateDays,
            'excused_days' => $excusedDays,
            'attendance_rate' => $totalDays > 0 ? ($presentDays / $totalDays) * 100 : 0,
            'absenteeism_rate' => $totalDays > 0 ? ($absentDays / $totalDays) * 100 : 0,
            'tardiness_rate' => $totalDays > 0 ? ($lateDays / $totalDays) * 100 : 0,
        ];
    }

    /**
     * Get student grade trends over time.
     */
    private function getStudentGradeTrends(int $studentId): array
    {
        $trends = Grade::where('student_id', $studentId)
            ->selectRaw("date(assessment_date) as date, AVG(percentage) as average_percentage")
            ->groupBy('date')
            ->orderBy('date')
            ->limit(20)
            ->get();

        return [
            'labels' => $trends->pluck('date')->toArray(),
            'data' => $trends->pluck('average_percentage')->toArray(),
        ];
    }

    /**
     * Get student performance by subject.
     */
    private function getStudentSubjectPerformance(int $studentId, int $termId): array
    {
        $performance = GradeSummary::where('student_id', $studentId)
            ->where('academic_term_id', $termId)
            ->join('subjects', 'grade_summaries.subject_id', '=', 'subjects.id')
            ->select('subjects.name', 'grade_summaries.final_percentage', 'grade_summaries.final_grade')
            ->get();

        return [
            'labels' => $performance->pluck('name')->toArray(),
            'percentages' => $performance->pluck('final_percentage')->toArray(),
            'grades' => $performance->pluck('final_grade')->toArray(),
        ];
    }

    /**
     * Get student's class ranking.
     */
    private function getStudentClassRanking(int $studentId, int $termId): array
    {
        $student = Student::findOrFail($studentId);
        $classId = $student->class_id;

        $rankings = GradeSummary::where('academic_term_id', $termId)
            ->whereHas('student', function ($q) use ($classId) {
                $q->where('class_id', $classId);
            })
            ->selectRaw('student_id, AVG(final_percentage) as average')
            ->groupBy('student_id')
            ->orderByDesc('average')
            ->get();

        $position = $rankings->search(function ($item) use ($studentId) {
            return $item->student_id == $studentId;
        });

        return [
            'position' => $position !== false ? $position + 1 : null,
            'total_students' => $rankings->count(),
            'class_average' => $rankings->avg('average'),
            'student_average' => $rankings->firstWhere('student_id', $studentId)->average ?? 0,
        ];
    }

    /**
     * Predict student performance using advanced statistical methods.
     */
    private function predictStudentPerformance(int $studentId): array
    {
        // Get historical performance data
        $historicalGrades = Grade::where('student_id', $studentId)
            ->orderBy('assessment_date', 'desc')
            ->limit(30)
            ->get();

        if ($historicalGrades->isEmpty()) {
            return [
                'predicted_gpa' => 0,
                'predicted_percentage' => 0,
                'confidence' => 0,
                'trend' => 'insufficient_data',
                'timeline' => [
                    'labels' => [],
                    'historical' => [],
                    'predicted' => [],
                    'confidence_upper' => [],
                    'confidence_lower' => []
                ]
            ];
        }

        // Calculate moving averages for trend analysis
        $grades = $historicalGrades->reverse()->values();
        $movingAvg = $this->calculateMovingAverage($grades->pluck('percentage')->toArray(), 5);
        
        // Linear regression for trend prediction
        $trendData = $this->calculateLinearTrend($grades->pluck('percentage')->toArray());
        
        // Seasonal analysis (consider subject difficulty patterns)
        $seasonalFactor = $this->calculateSeasonalFactor($studentId);
        
        // Weighted prediction combining multiple methods
        $recentPerformance = $grades->take(-10)->avg('percentage');
        $trendPrediction = $trendData['next_value'];
        $seasonalAdjustment = $trendPrediction * $seasonalFactor;
        
        // Weighted average of different prediction methods
        $weights = [
            'recent' => 0.4,
            'trend' => 0.4,
            'seasonal' => 0.2
        ];
        
        $predictedPercentage = ($recentPerformance * $weights['recent']) + 
                              ($trendPrediction * $weights['trend']) + 
                              ($seasonalAdjustment * $weights['seasonal']);
        
        // Confidence calculation based on consistency
        $variance = $this->calculateVariance($grades->pluck('percentage')->toArray());
        $consistency = max(0, 100 - ($variance / 2));
        $sampleSize = min($grades->count() / 30, 1); // Factor in sample size
        $confidence = min(95, max(40, $consistency * $sampleSize));
        
        // Generate prediction timeline
        $timeline = $this->generatePredictionTimeline($grades, $trendData);
        
        return [
            'predicted_gpa' => round($this->percentageToGpa($predictedPercentage), 2),
            'predicted_percentage' => round($predictedPercentage, 2),
            'confidence' => round($confidence, 1),
            'trend' => $trendData['trend'],
            'trend_strength' => round($trendData['slope'], 2),
            'variance' => round($variance, 2),
            'timeline' => $timeline,
            'seasonal_factor' => round($seasonalFactor, 3)
        ];
    }

    /**
     * Enhanced risk assessment with multiple factors.
     */
    private function calculateRiskAssessment(int $studentId): array
    {
        $currentTerm = AcademicTerm::where('is_current', true)->first();
        if (!$currentTerm) {
            return [
                'overall_risk' => 'unknown',
                'academic_risk_score' => 0,
                'attendance_risk_score' => 0,
                'behavioral_risk_score' => 0,
                'factors' => ['labels' => [], 'scores' => []]
            ];
        }

        $riskFactors = [];
        $detailedScores = [];

        // Academic performance risk (0-100 scale)
        $academicPerf = $this->getStudentAcademicPerformance($studentId, $currentTerm->id);
        $academicRisk = $this->calculateAcademicRisk($academicPerf);
        $detailedScores['academic'] = $academicRisk;

        // Attendance risk
        $attendanceAnalysis = $this->getStudentAttendanceAnalysis($studentId, $currentTerm->id);
        $attendanceRisk = $this->calculateAttendanceRisk($attendanceAnalysis);
        $detailedScores['attendance'] = $attendanceRisk;

        // Performance trend risk
        $prediction = $this->predictStudentPerformance($studentId);
        $trendRisk = $this->calculateTrendRisk($prediction);
        $detailedScores['trend'] = $trendRisk;

        // Social/behavioral risk (based on feedback and disciplinary records)
        $behavioralRisk = $this->calculateBehavioralRisk($studentId);
        $detailedScores['behavioral'] = $behavioralRisk;

        // Overall risk calculation
        $overallRisk = ($academicRisk * 0.4) + ($attendanceRisk * 0.3) + 
                      ($trendRisk * 0.2) + ($behavioralRisk * 0.1);

        $riskLevel = match(true) {
            $overallRisk >= 70 => 'high',
            $overallRisk >= 50 => 'medium',
            $overallRisk >= 30 => 'low',
            default => 'minimal'
        };

        return [
            'overall_risk' => $riskLevel,
            'overall_risk_score' => round($overallRisk, 1),
            'academic_risk_score' => round($academicRisk, 1),
            'attendance_risk_score' => round($attendanceRisk, 1),
            'trend_risk_score' => round($trendRisk, 1),
            'behavioral_risk_score' => round($behavioralRisk, 1),
            'factors' => [
                'labels' => ['Academic', 'Attendance', 'Trend', 'Behavioral'],
                'scores' => [
                    round($academicRisk, 1),
                    round($attendanceRisk, 1),
                    round($trendRisk, 1),
                    round($behavioralRisk, 1)
                ]
            ]
        ];
    }

    /**
     * Enhanced intervention recommendations with priority levels.
     */
    private function getInterventionRecommendations(int $studentId): array
    {
        $riskAssessment = $this->calculateRiskAssessment($studentId);
        $academicPerf = $this->getStudentAcademicPerformance($studentId, 
            AcademicTerm::where('is_current', true)->value('id'));
        $prediction = $this->predictStudentPerformance($studentId);
        
        $recommendations = [];

        // High priority interventions
        if ($riskAssessment['academic_risk_score'] >= 70) {
            $recommendations[] = [
                'title' => 'Intensive Academic Support',
                'priority' => 'high',
                'description' => 'Student requires immediate academic intervention due to very low performance.',
                'actions' => [
                    'Assign dedicated tutor for failing subjects',
                    'Reduce course load if necessary',
                    'Weekly progress meetings with counselor',
                    'Parent conference within 48 hours'
                ]
            ];
        }

        if ($riskAssessment['attendance_risk_score'] >= 70) {
            $recommendations[] = [
                'title' => 'Attendance Crisis Intervention',
                'priority' => 'high',
                'description' => 'Critical attendance issues require immediate attention.',
                'actions' => [
                    'Home visit by school social worker',
                    'Investigate barriers to attendance',
                    'Implement daily check-in system',
                    'Consider alternative schooling options'
                ]
            ];
        }

        // Medium priority interventions
        if ($riskAssessment['academic_risk_score'] >= 50 && $riskAssessment['academic_risk_score'] < 70) {
            $recommendations[] = [
                'title' => 'Academic Enhancement Program',
                'priority' => 'medium',
                'description' => 'Provide additional support to improve academic performance.',
                'actions' => [
                    'Enroll in after-school tutoring program',
                    'Peer mentoring assignment',
                    'Study skills workshop',
                    'Regular teacher check-ins'
                ]
            ];
        }

        if ($prediction['trend'] === 'declining') {
            $recommendations[] = [
                'title' => 'Performance Trend Monitoring',
                'priority' => 'medium',
                'description' => 'Address declining performance trend before it becomes critical.',
                'actions' => [
                    'Bi-weekly academic progress reviews',
                    'Identify specific learning difficulties',
                    'Adjust teaching methods if needed',
                    'Consider learning disability screening'
                ]
            ];
        }

        // Low priority interventions
        if ($riskAssessment['behavioral_risk_score'] >= 40) {
            $recommendations[] = [
                'title' => 'Behavioral Support',
                'priority' => 'low',
                'description' => 'Address behavioral concerns that may impact academic success.',
                'actions' => [
                    'Counseling referral',
                    'Positive behavior support plan',
                    'Conflict resolution training',
                    'Social skills development'
                ]
            ];
        }

        return $recommendations;
    }

    /**
     * Enhanced graduation probability calculation.
     */
    private function calculateGraduationProbability(int $studentId): array
    {
        $student = Student::findOrFail($studentId);
        $currentTerm = AcademicTerm::where('is_current', true)->first();
        
        if (!$currentTerm) {
            return [
                'probability' => 0, 
                'factors' => ['labels' => [], 'scores' => []],
                'requirements_analysis' => []
            ];
        }

        $factors = [];
        $factorScores = [];

        // Academic performance factor (40% weight)
        $academicPerf = $this->getStudentAcademicPerformance($studentId, $currentTerm->id);
        $academicScore = min(100, ($academicPerf['overall_percentage'] / 60) * 100); // 60% minimum
        $factors['Academic Performance'] = $academicScore;
        $factorScores[] = $academicScore;

        // Attendance factor (25% weight)
        $attendanceAnalysis = $this->getStudentAttendanceAnalysis($studentId, $currentTerm->id);
        $attendanceScore = min(100, ($attendanceAnalysis['attendance_rate'] / 80) * 100); // 80% minimum
        $factors['Attendance'] = $attendanceScore;
        $factorScores[] = $attendanceScore;

        // Course progression factor (20% weight)
        $progressionScore = $this->calculateCourseProgression($studentId);
        $factors['Course Progression'] = $progressionScore;
        $factorScores[] = $progressionScore;

        // Behavioral factor (10% weight)
        $behavioralScore = 100 - $this->calculateBehavioralRisk($studentId);
        $factors['Behavior'] = $behavioralScore;
        $factorScores[] = $behavioralScore;

        // Engagement factor (5% weight)
        $engagementScore = $this->calculateEngagementScore($studentId);
        $factors['Engagement'] = $engagementScore;
        $factorScores[] = $engagementScore;

        // Weighted probability calculation
        $weights = [0.4, 0.25, 0.2, 0.1, 0.05];
        $probability = 0;
        
        foreach ($factorScores as $index => $score) {
            $probability += $score * $weights[$index];
        }

        // Requirements analysis
        $requirementsAnalysis = $this->analyzeGraduationRequirements($studentId);

        return [
            'probability' => round($probability, 1),
            'factors' => [
                'labels' => array_keys($factors),
                'scores' => array_values($factors)
            ],
            'requirements_analysis' => $requirementsAnalysis,
            'risk_factors' => $this->identifyGraduationRisks($factors)
        ];
    }

    /**
     * Generate subject-specific recommendations.
     */
    private function getSubjectRecommendations(int $studentId): array
    {
        $currentTerm = AcademicTerm::where('is_current', true)->first();
        if (!$currentTerm) return [];

        $subjectPerformance = $this->getStudentSubjectPerformance($studentId, $currentTerm->id);
        $recommendations = [];

        foreach ($subjectPerformance as $subject) {
            $currentGrade = $subject['current_grade'];
            $predictedGrade = $this->predictSubjectGrade($studentId, $subject['subject_id']);
            
            $riskLevel = match(true) {
                $currentGrade < 40 || $predictedGrade < 40 => 'high',
                $currentGrade < 60 || $predictedGrade < 60 => 'medium',
                default => 'low'
            };

            $recommendation = $this->generateSubjectRecommendation($currentGrade, $predictedGrade, $riskLevel);
            $focusAreas = $this->identifySubjectFocusAreas($studentId, $subject['subject_id']);

            $recommendations[] = [
                'subject_name' => $subject['subject_name'],
                'subject_id' => $subject['subject_id'],
                'current_grade' => $currentGrade,
                'predicted_grade' => $predictedGrade,
                'risk_level' => $riskLevel,
                'recommendation' => $recommendation,
                'focus_areas' => $focusAreas
            ];
        }

        return $recommendations;
    }

    // Helper methods for enhanced analytics

    private function calculateMovingAverage(array $data, int $window): array
    {
        $movingAvg = [];
        for ($i = $window - 1; $i < count($data); $i++) {
            $sum = 0;
            for ($j = $i - $window + 1; $j <= $i; $j++) {
                $sum += $data[$j];
            }
            $movingAvg[] = $sum / $window;
        }
        return $movingAvg;
    }

    private function calculateLinearTrend(array $data): array
    {
        $n = count($data);
        if ($n < 2) {
            return ['slope' => 0, 'intercept' => 0, 'next_value' => 0, 'trend' => 'stable'];
        }

        $x = range(1, $n);
        $sumX = array_sum($x);
        $sumY = array_sum($data);
        $sumXY = 0;
        $sumX2 = 0;

        for ($i = 0; $i < $n; $i++) {
            $sumXY += $x[$i] * $data[$i];
            $sumX2 += $x[$i] * $x[$i];
        }

        $slope = ($n * $sumXY - $sumX * $sumY) / ($n * $sumX2 - $sumX * $sumX);
        $intercept = ($sumY - $slope * $sumX) / $n;
        $nextValue = $slope * ($n + 1) + $intercept;

        $trend = match(true) {
            $slope > 1 => 'improving',
            $slope < -1 => 'declining',
            default => 'stable'
        };

        return [
            'slope' => $slope,
            'intercept' => $intercept,
            'next_value' => max(0, min(100, $nextValue)),
            'trend' => $trend
        ];
    }

    private function calculateVariance(array $data): float
    {
        $mean = array_sum($data) / count($data);
        $variance = 0;
        foreach ($data as $value) {
            $variance += pow($value - $mean, 2);
        }
        return $variance / count($data);
    }

    private function calculateSeasonalFactor(int $studentId): float
    {
        // Simple seasonal adjustment based on time of year
        $currentMonth = (int) date('n');
        
        // Adjust for academic calendar patterns
        return match(true) {
            in_array($currentMonth, [9, 10]) => 1.05, // Start of year boost
            in_array($currentMonth, [11, 12]) => 0.95, // Pre-holiday dip
            in_array($currentMonth, [1, 2]) => 0.90,  // Post-holiday adjustment
            in_array($currentMonth, [3, 4]) => 1.02,  // Spring improvement
            in_array($currentMonth, [5, 6]) => 0.98,  // End of year fatigue
            default => 1.0
        };
    }

    private function generatePredictionTimeline($grades, $trendData): array
    {
        $labels = [];
        $historical = [];
        $predicted = [];
        $confidenceUpper = [];
        $confidenceLower = [];

        // Historical data (last 10 grades)
        $recentGrades = $grades->take(-10);
        foreach ($recentGrades as $index => $grade) {
            $labels[] = 'Assessment ' . ($index + 1);
            $historical[] = $grade->percentage;
            $predicted[] = null;
            $confidenceUpper[] = null;
            $confidenceLower[] = null;
        }

        // Future predictions (next 5 assessments)
        for ($i = 1; $i <= 5; $i++) {
            $labels[] = 'Predicted ' . $i;
            $historical[] = null;
            
            $predictedValue = $trendData['slope'] * ($recentGrades->count() + $i) + $trendData['intercept'];
            $predicted[] = max(0, min(100, $predictedValue));
            
            // Confidence interval (±10%)
            $confidenceUpper[] = min(100, $predictedValue + 10);
            $confidenceLower[] = max(0, $predictedValue - 10);
        }

        return [
            'labels' => $labels,
            'historical' => $historical,
            'predicted' => $predicted,
            'confidence_upper' => $confidenceUpper,
            'confidence_lower' => $confidenceLower
        ];
    }

    private function calculateAcademicRisk(array $academicPerf): float
    {
        $risk = 0;
        
        // Low overall percentage
        if ($academicPerf['overall_percentage'] < 40) $risk += 40;
        elseif ($academicPerf['overall_percentage'] < 60) $risk += 25;
        elseif ($academicPerf['overall_percentage'] < 70) $risk += 10;
        
        // Failed subjects
        $risk += $academicPerf['subjects_failed'] * 15;
        
        // Low GPA
        if ($academicPerf['overall_gpa'] < 2.0) $risk += 20;
        elseif ($academicPerf['overall_gpa'] < 2.5) $risk += 10;
        
        return min(100, $risk);
    }

    private function calculateAttendanceRisk(array $attendanceAnalysis): float
    {
        $attendanceRate = $attendanceAnalysis['attendance_rate'];
        
        return match(true) {
            $attendanceRate < 50 => 100,
            $attendanceRate < 70 => 80,
            $attendanceRate < 80 => 60,
            $attendanceRate < 85 => 40,
            $attendanceRate < 90 => 20,
            default => 0
        };
    }

    private function calculateTrendRisk(array $prediction): float
    {
        if ($prediction['trend'] === 'declining') {
            return min(100, $prediction['trend_strength'] * 2);
        }
        return 0;
    }

    private function calculateBehavioralRisk(int $studentId): float
    {
        // Simple behavioral risk based on disciplinary records
        // This could be expanded with actual disciplinary data
        return 20; // Placeholder
    }

    private function calculateCourseProgression(int $studentId): float
    {
        // Calculate based on credits earned vs expected
        // This is a simplified calculation
        return 85; // Placeholder
    }

    private function calculateEngagementScore(int $studentId): float
    {
        // Calculate based on participation, assignments submitted, etc.
        return 75; // Placeholder
    }

    private function analyzeGraduationRequirements(int $studentId): array
    {
        return [
            'credits_required' => 120,
            'credits_earned' => 85,
            'credits_remaining' => 35,
            'on_track' => true
        ];
    }

    private function identifyGraduationRisks(array $factors): array
    {
        $risks = [];
        foreach ($factors as $factor => $score) {
            if ($score < 60) {
                $risks[] = $factor;
            }
        }
        return $risks;
    }

    private function predictSubjectGrade(int $studentId, int $subjectId): float
    {
        // Simple subject-specific prediction
        $recentGrades = Grade::where('student_id', $studentId)
            ->where('subject_id', $subjectId)
            ->orderBy('assessment_date', 'desc')
            ->limit(5)
            ->get();
            
        return $recentGrades->avg('percentage') ?? 0;
    }

    private function generateSubjectRecommendation(float $currentGrade, float $predictedGrade, string $riskLevel): string
    {
        return match($riskLevel) {
            'high' => 'Requires immediate intensive support and intervention',
            'medium' => 'Needs additional practice and targeted assistance',
            'low' => 'Continue current approach with minor adjustments',
            default => 'Maintain current performance level'
        };
    }

    private function identifySubjectFocusAreas(int $studentId, int $subjectId): array
    {
        // This could analyze specific assessment types, topics, etc.
        return ['Problem solving', 'Written communication', 'Time management'];
    }

    /**
     * Get class overall performance metrics.
     */
    private function getClassOverallPerformance(int $classId, int $termId): array
    {
        $gradeSummaries = GradeSummary::where('academic_term_id', $termId)
            ->whereHas('student', function ($q) use ($classId) {
                $q->where('class_id', $classId);
            })
            ->get();

        return [
            'class_average' => $gradeSummaries->avg('final_percentage') ?? 0,
            'class_gpa' => $gradeSummaries->avg('grade_points') ?? 0,
            'passing_rate' => $gradeSummaries->count() > 0 ? 
                ($gradeSummaries->where('status', 'pass')->count() / $gradeSummaries->count()) * 100 : 0,
            'highest_performer' => $gradeSummaries->max('final_percentage') ?? 0,
            'lowest_performer' => $gradeSummaries->min('final_percentage') ?? 0,
            'total_students' => $gradeSummaries->count(),
        ];
    }

    /**
     * Get overall attendance statistics.
     */
    private function getOverallAttendanceStats($query): array
    {
        $clone = clone $query;
        $total = $clone->count();
        
        if ($total === 0) {
            return [
                'total_records' => 0,
                'present_rate' => 0,
                'absent_rate' => 0,
                'late_rate' => 0,
                'excused_rate' => 0,
            ];
        }

        $present = (clone $query)->present()->count();
        $absent = (clone $query)->absent()->count();
        $late = (clone $query)->late()->count();
        $excused = (clone $query)->excused()->count();

        return [
            'total_records' => $total,
            'present_rate' => ($present / $total) * 100,
            'absent_rate' => ($absent / $total) * 100,
            'late_rate' => ($late / $total) * 100,
            'excused_rate' => ($excused / $total) * 100,
        ];
    }

    /**
     * Get daily attendance trends.
     */
    private function getDailyAttendanceTrends($query): array
    {
        $trends = (clone $query)
            ->selectRaw('attendance_date, 
                COUNT(*) as total,
                SUM(CASE WHEN status = "present" THEN 1 ELSE 0 END) as present,
                SUM(CASE WHEN status IN ("absent", "suspended") THEN 1 ELSE 0 END) as absent')
            ->groupBy('attendance_date')
            ->orderBy('attendance_date')
            ->get();

        return [
            'labels' => $trends->pluck('attendance_date')->toArray(),
            'present_rates' => $trends->map(function ($item) {
                return $item->total > 0 ? ($item->present / $item->total) * 100 : 0;
            })->toArray(),
            'absent_rates' => $trends->map(function ($item) {
                return $item->total > 0 ? ($item->absent / $item->total) * 100 : 0;
            })->toArray(),
        ];
    }

    /**
     * Get students at risk based on performance and attendance.
     */
    private function getAtRiskStudents(int $classId, int $termId): array
    {
        $students = Student::where('class_id', $classId)
            ->with('user')
            ->get();

        $atRiskStudents = [];

        foreach ($students as $student) {
            $riskAssessment = $this->calculateRiskAssessment($student->id);
            
            if (in_array($riskAssessment['overall_risk'], ['high', 'medium'])) {
                $atRiskStudents[] = [
                    'student_id' => $student->id,
                    'name' => $student->user->name,
                    'admission_number' => $student->admission_number,
                    'risk_level' => $riskAssessment['overall_risk'],
                    'risk_score' => $riskAssessment['overall_risk_score'],
                    'factors' => $riskAssessment['factors'],
                ];
            }
        }

        return $atRiskStudents;
    }

    /**
     * Get class grade distribution.
     */
    private function getClassGradeDistribution(int $classId, int $termId): array
    {
        $distribution = GradeSummary::where('academic_term_id', $termId)
            ->whereHas('student', function ($q) use ($classId) {
                $q->where('class_id', $classId);
            })
            ->selectRaw('final_grade, COUNT(*) as count')
            ->groupBy('final_grade')
            ->orderBy('final_grade')
            ->get();

        return [
            'labels' => $distribution->pluck('final_grade')->toArray(),
            'data' => $distribution->pluck('count')->toArray(),
        ];
    }

    /**
     * Get class top performers.
     */
    private function getClassTopPerformers(int $classId, int $termId, int $limit = 10): array
    {
        $topPerformers = GradeSummary::where('academic_term_id', $termId)
            ->whereHas('student', function ($q) use ($classId) {
                $q->where('class_id', $classId);
            })
            ->join('students', 'grade_summaries.student_id', '=', 'students.id')
            ->join('users', 'students.user_id', '=', 'users.id')
            ->selectRaw('students.id, users.name, students.admission_number, AVG(grade_summaries.final_percentage) as average')
            ->groupBy('students.id', 'users.name', 'students.admission_number')
            ->orderByDesc('average')
            ->limit($limit)
            ->get();

        return $topPerformers->map(function ($performer) {
            return [
                'student_id' => $performer->id,
                'name' => $performer->name,
                'admission_number' => $performer->admission_number,
                'average' => round($performer->average, 2),
            ];
        })->toArray();
    }

    /**
     * Get chronic absentees.
     */
    private function getChronicAbsentees(int $termId, ?int $classId = null): array
    {
        $query = Attendance::where('academic_term_id', $termId);
        
        if ($classId) {
            $query->where('class_id', $classId);
        }

        $absentees = $query
            ->selectRaw('student_id, 
                COUNT(*) as total_days,
                SUM(CASE WHEN status IN ("absent", "suspended") THEN 1 ELSE 0 END) as absent_days')
            ->groupBy('student_id')
            ->havingRaw('(absent_days / total_days) > 0.15') // More than 15% absent
            ->with('student.user')
            ->get();

        return $absentees->map(function ($record) {
            return [
                'student_id' => $record->student_id,
                'name' => $record->student->user->name ?? 'Unknown',
                'total_days' => $record->total_days,
                'absent_days' => $record->absent_days,
                'absence_rate' => round(($record->absent_days / $record->total_days) * 100, 2),
            ];
        })->toArray();
    }

    /**
     * Get subject overall statistics.
     */
    private function getSubjectOverallStats(int $subjectId, int $termId): array
    {
        $gradeSummaries = GradeSummary::where('subject_id', $subjectId)
            ->where('academic_term_id', $termId)
            ->get();

        return [
            'total_students' => $gradeSummaries->count(),
            'average_percentage' => $gradeSummaries->avg('final_percentage') ?? 0,
            'average_gpa' => $gradeSummaries->avg('grade_points') ?? 0,
            'passing_rate' => $gradeSummaries->count() > 0 ? 
                ($gradeSummaries->where('status', 'pass')->count() / $gradeSummaries->count()) * 100 : 0,
            'highest_grade' => $gradeSummaries->max('final_percentage') ?? 0,
            'lowest_grade' => $gradeSummaries->min('final_percentage') ?? 0,
        ];
    }

    /**
     * Get subject grade distribution.
     */
    private function getSubjectGradeDistribution(int $subjectId, int $termId): array
    {
        $distribution = GradeSummary::where('subject_id', $subjectId)
            ->where('academic_term_id', $termId)
            ->selectRaw('final_grade, COUNT(*) as count')
            ->groupBy('final_grade')
            ->orderBy('final_grade')
            ->get();

        return [
            'labels' => $distribution->pluck('final_grade')->toArray(),
            'data' => $distribution->pluck('count')->toArray(),
        ];
    }

    // Placeholder methods for missing functionality
    private function getClassSubjectAnalysis(int $classId, int $termId): array { return []; }
    private function getClassAttendanceStats(int $classId, int $termId): array { return []; }
    private function getClassPerformanceTrends(int $classId): array { return []; }
    private function getSubjectClassComparison(int $subjectId, int $termId): array { return []; }
    private function getSubjectTeacherPerformance(int $subjectId, int $termId): array { return []; }
    private function getSubjectDifficultyAnalysis(int $subjectId, int $termId): array { return []; }
    private function getSubjectImprovementTrends(int $subjectId): array { return []; }
    private function getTeacherSubjectEffectiveness(int $teacherId, int $termId): array { return []; }
    private function getTeacherClassManagement(int $teacherId, int $termId): array { return []; }
    private function getTeacherGradingPatterns(int $teacherId, int $termId): array { return []; }
    private function getTeacherImprovementImpact(int $teacherId): array { return []; }
    private function getWeeklyAttendancePatterns($query): array { return []; }
    private function getAttendanceClassComparison(int $termId): array { return []; }
    private function getAttendanceByDayOfWeek($query): array { return []; }
    private function getTardinessAnalysis($query): array { return []; }
    private function getTeacherStudentPerformance(int $teacherId, int $termId): array { return []; }
    private function getTeacherGradeDistribution(int $teacherId, int $termId): array { return []; }
    private function getClassComparativeAnalysis(int $termId): array { return []; }
    private function getSubjectComparativeAnalysis(int $termId): array { return []; }
    private function getTeacherComparativeAnalysis(int $termId): array { return []; }
    private function percentageToGpa(float $percentage): float { return 0.0; }
}