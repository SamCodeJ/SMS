<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\School;
use App\Models\AcademicTerm;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Grade;
use App\Models\GradeSummary;
use App\Models\FeePayment;
use Carbon\Carbon;

class GradeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get existing student user
        $studentUser = User::where('email', 'student@school.com')->first();
        
        if (!$studentUser) {
            $this->command->info('Student user not found. Creating one...');
            $studentUser = User::create([
                'name' => 'Test Student',
                'email' => 'student@school.com',
                'password' => bcrypt('password'),
                'role' => 'student',
                'email_verified_at' => now(),
            ]);
        }

        // Get or create student
        $student = Student::where('user_id', $studentUser->id)->first();
        if (!$student) {
            // Get first available school or create one
            $school = School::first();
            if (!$school) {
                $school = School::create([
                    'name' => 'Demo High School',
                    'code' => 'DHS001',
                    'address' => '123 Education Street',
                    'phone' => '+1-555-0123',
                    'email' => 'info@demohigh.edu',
                    'principal_name' => 'Dr. Jane Smith',
                    'status' => 'active',
                ]);
            }

            // Get first available class or create one
            $class = SchoolClass::first();
            if (!$class) {
                $class = SchoolClass::create([
                    'name' => 'Grade 10A',
                    'section' => 'A',
                    'grade_level' => 10,
                    'capacity' => 35,
                    'room_number' => '101',
                    'status' => 'active',
                    'school_id' => $school->id,
                ]);
            }

            $student = Student::create([
                'user_id' => $studentUser->id,
                'admission_number' => 'STU001',
                'roll_number' => '001',
                'class_id' => $class->id,
                'date_of_birth' => '2006-05-15',
                'gender' => 'male',
                'address' => '456 Student Lane',
                'phone' => '+1-555-0200',
                'emergency_contact' => '+1-555-0201',
                'school_id' => $school->id,
            ]);
        }

        // Get existing academic terms or create some
        $terms = AcademicTerm::limit(3)->get();
        if ($terms->isEmpty()) {
            $school = $student->school ?? School::first();
            $terms = collect([
                AcademicTerm::create([
                    'name' => 'First Term 2024',
                    'academic_year' => '2024',
                    'start_date' => '2024-01-15',
                    'end_date' => '2024-04-15',
                    'is_current' => true,
                    'status' => 'active',
                    'school_id' => $school->id,
                ]),
                AcademicTerm::create([
                    'name' => 'Second Term 2024',
                    'academic_year' => '2024',
                    'start_date' => '2024-05-01',
                    'end_date' => '2024-08-15',
                    'is_current' => false,
                    'status' => 'completed',
                    'school_id' => $school->id,
                ]),
                AcademicTerm::create([
                    'name' => 'Third Term 2023',
                    'academic_year' => '2023',
                    'start_date' => '2023-09-01',
                    'end_date' => '2023-12-15',
                    'is_current' => false,
                    'status' => 'completed',
                    'school_id' => $school->id,
                ]),
            ]);
        }

        // Get existing subjects or create some
        $subjects = Subject::limit(8)->get();
        if ($subjects->isEmpty()) {
            $school = $student->school ?? School::first();
            $subjectData = [
                ['name' => 'Mathematics', 'code' => 'MATH101'],
                ['name' => 'English Language', 'code' => 'ENG101'],
                ['name' => 'Physics', 'code' => 'PHY101'],
                ['name' => 'Chemistry', 'code' => 'CHE101'],
                ['name' => 'Biology', 'code' => 'BIO101'],
                ['name' => 'History', 'code' => 'HIS101'],
                ['name' => 'Geography', 'code' => 'GEO101'],
                ['name' => 'Computer Science', 'code' => 'CS101'],
            ];

            $subjects = collect();
            foreach ($subjectData as $subData) {
                $subjects->push(Subject::create(array_merge($subData, [
                    'credit_hours' => 4,
                    'school_id' => $school->id,
                ])));
            }
        }

        // Get first teacher or create one
        $teacher = Teacher::first();
        if (!$teacher) {
            $teacherUser = User::create([
                'name' => 'John Smith',
                'email' => 'john.smith@demohigh.edu',
                'password' => bcrypt('password'),
                'role' => 'teacher',
                'email_verified_at' => now(),
                'school_id' => $student->school_id,
            ]);

            $teacher = Teacher::create([
                'user_id' => $teacherUser->id,
                'employee_id' => 'TCH001',
                'department' => 'Academic',
                'qualification' => 'Bachelor\'s Degree',
                'experience_years' => 5,
                'school_id' => $student->school_id,
            ]);
        }

        // Create fee payments for the student (so they can access grades)
        foreach ($terms as $term) {
            FeePayment::firstOrCreate([
                'student_id' => $student->id,
                'academic_term_id' => $term->id,
            ], [
                'payment_reference' => 'PAY-' . $student->id . '-' . $term->id . '-' . date('Y'),
                'amount_due' => 1000.00,
                'amount_paid' => 1000.00,
                'balance' => 0.00,
                'status' => 'paid',
                'due_date' => $term->start_date->addDays(30),
                'payment_date' => $term->start_date->addDays(15),
                'payment_method' => 'bank_transfer',
                'transaction_id' => 'TXN-' . uniqid(),
                'payment_description' => 'School fees payment for ' . $term->name,
            ]);
        }

        // Generate sample grades
        $this->generateGradesForStudent($student, $subjects, $terms, $teacher);
        
        $this->command->info('Sample grades created successfully!');
    }

    /**
     * Generate sample grades for a student.
     */
    private function generateGradesForStudent($student, $subjects, $terms, $teacher)
    {
        foreach ($terms as $term) {
            foreach ($subjects as $subject) {
                // Generate different types of assessments
                $assessments = [
                    ['type' => 'Quiz', 'count' => 3, 'max_score' => 20],
                    ['type' => 'Assignment', 'count' => 2, 'max_score' => 100],
                    ['type' => 'Mid-Term Exam', 'count' => 1, 'max_score' => 100],
                    ['type' => 'Final Exam', 'count' => 1, 'max_score' => 100],
                ];

                $allGrades = collect();
                
                foreach ($assessments as $assessmentGroup) {
                    for ($i = 0; $i < $assessmentGroup['count']; $i++) {
                        // Generate realistic score based on subject
                        $basePerformance = $this->getSubjectPerformance($subject->name);
                        $score = $this->generateRealisticScore($basePerformance, $assessmentGroup['max_score']);
                        
                        $grade = Grade::create([
                            'student_id' => $student->id,
                            'teacher_id' => $teacher->id,
                            'subject_id' => $subject->id,
                            'academic_term_id' => $term->id,
                            'assessment_type' => $assessmentGroup['type'],
                            'score' => $score,
                            'max_score' => $assessmentGroup['max_score'],
                            'percentage' => ($score / $assessmentGroup['max_score']) * 100,
                            'weight' => $this->getAssessmentWeight($assessmentGroup['type']),
                            'assessment_date' => $term->start_date->addDays(rand(1, 60)),
                            'remarks' => $this->generateRemarks($score, $assessmentGroup['max_score']),
                            'is_published' => true,
                        ]);
                        
                        $allGrades->push($grade);
                    }
                }
                
                // Create grade summary
                $this->createGradeSummary($student, $subject, $term, $allGrades);
            }
        }
    }

    /**
     * Get base performance level for different subjects.
     */
    private function getSubjectPerformance($subjectName)
    {
        $performances = [
            'Mathematics' => 85,
            'English Language' => 78,
            'Physics' => 82,
            'Chemistry' => 80,
            'Biology' => 88,
            'History' => 75,
            'Geography' => 77,
            'Computer Science' => 90,
        ];

        return $performances[$subjectName] ?? 75;
    }

    /**
     * Generate realistic score with variation.
     */
    private function generateRealisticScore($basePerformance, $maxScore)
    {
        $variation = rand(-15, 15);
        $targetPercentage = max(35, min(100, $basePerformance + $variation));
        
        return round(($targetPercentage / 100) * $maxScore, 1);
    }

    /**
     * Get assessment weight.
     */
    private function getAssessmentWeight($assessmentType)
    {
        $weights = [
            'Quiz' => 0.1,
            'Assignment' => 0.15,
            'Mid-Term Exam' => 0.25,
            'Final Exam' => 0.5,
        ];

        return $weights[$assessmentType] ?? 0.1;
    }

    /**
     * Generate appropriate remarks.
     */
    private function generateRemarks($score, $maxScore)
    {
        $percentage = ($score / $maxScore) * 100;
        
        if ($percentage >= 90) {
            return collect(['Excellent work!', 'Outstanding performance!', 'Exceptional effort!'])->random();
        } elseif ($percentage >= 80) {
            return collect(['Good job!', 'Well done!', 'Nice work!'])->random();
        } elseif ($percentage >= 70) {
            return collect(['Satisfactory work.', 'Good effort.', 'Keep improving.'])->random();
        } elseif ($percentage >= 60) {
            return collect(['Needs improvement.', 'More effort required.', 'Focus on concepts.'])->random();
        } else {
            return collect(['Significant improvement needed.', 'Requires attention.', 'Seek extra help.'])->random();
        }
    }

    /**
     * Create grade summary.
     */
    private function createGradeSummary($student, $subject, $term, $grades)
    {
        // Calculate weighted average
        $totalScore = 0;
        $totalWeight = 0;
        
        foreach ($grades as $grade) {
            $totalScore += $grade->percentage * $grade->weight;
            $totalWeight += $grade->weight;
        }
        
        $finalPercentage = $totalWeight > 0 ? $totalScore / $totalWeight : 0;
        
        // Calculate CA and Exam scores
        $caGrades = $grades->whereIn('assessment_type', ['Quiz', 'Assignment']);
        $examGrades = $grades->whereIn('assessment_type', ['Mid-Term Exam', 'Final Exam']);
        
        $caPercentage = $caGrades->avg('percentage') ?? 0;
        $examPercentage = $examGrades->avg('percentage') ?? 0;
        
        // Determine grade and points
        $gradeInfo = $this->calculateGradeAndPoints($finalPercentage);
        
        GradeSummary::updateOrCreate([
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'academic_term_id' => $term->id,
        ], [
            'continuous_assessment_percentage' => $caPercentage,
            'exam_percentage' => $examPercentage,
            'final_percentage' => $finalPercentage,
            'final_grade' => $gradeInfo['grade'],
            'grade_points' => $gradeInfo['points'],
            'status' => $gradeInfo['status'],
            'is_published' => true,
        ]);
    }

    /**
     * Calculate grade and points.
     */
    private function calculateGradeAndPoints($percentage)
    {
        if ($percentage >= 90) {
            return ['grade' => 'A', 'points' => 4.0, 'status' => 'pass'];
        } elseif ($percentage >= 80) {
            return ['grade' => 'B', 'points' => 3.0, 'status' => 'pass'];
        } elseif ($percentage >= 70) {
            return ['grade' => 'C', 'points' => 2.0, 'status' => 'pass'];
        } elseif ($percentage >= 60) {
            return ['grade' => 'D', 'points' => 1.0, 'status' => 'pass'];
        } else {
            return ['grade' => 'F', 'points' => 0.0, 'status' => 'fail'];
        }
    }
} 