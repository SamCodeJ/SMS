<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\GradeSummary;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use App\Models\AcademicTerm;
use App\Models\AssessmentType;
use App\Models\GradingScale;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class GradeController extends Controller
{
    /**
     * Display a listing of grades for the authenticated teacher.
     */
    public function index(Request $request): View
    {
        $teacher = Auth::user()->teacher;
        $currentTerm = AcademicTerm::where('is_current', true)->first();
        
        $query = Grade::with(['student.user', 'subject', 'academicTerm', 'assessmentType'])
            ->where('teacher_id', $teacher->id);

        // Apply filters
        if ($request->filled('academic_term_id')) {
            $query->where('academic_term_id', $request->academic_term_id);
        } elseif ($currentTerm) {
            $query->where('academic_term_id', $currentTerm->id);
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        if ($request->filled('assessment_type')) {
            $query->where('assessment_type', $request->assessment_type);
        }

        if ($request->filled('class_id')) {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('class_id', $request->class_id);
            });
        }

        if ($request->filled('is_published')) {
            $query->where('is_published', $request->boolean('is_published'));
        }

        $grades = $query->orderBy('assessment_date', 'desc')
                       ->orderBy('created_at', 'desc')
                       ->paginate(20);

        // Get filter options
        $academicTerms = AcademicTerm::orderBy('start_date', 'desc')->get();
        $subjects = $teacher->subjects()->distinct()->get();
        $assessmentTypes = AssessmentType::active()->get();
        $classes = $teacher->classes()->distinct()->get();

        return view('grades.index', compact(
            'grades', 
            'academicTerms', 
            'subjects', 
            'assessmentTypes', 
            'classes',
            'currentTerm'
        ));
    }

    /**
     * Show the form for creating a new grade.
     */
    public function create(Request $request): View
    {
        $teacher = Auth::user()->teacher;
        $currentTerm = AcademicTerm::where('is_current', true)->first();
        
        // Get teacher's subjects and classes
        $subjects = $teacher->subjects()->distinct()->get();
        $classes = $teacher->classes()->distinct()->get();
        $assessmentTypes = AssessmentType::active()->get();
        $academicTerms = AcademicTerm::orderBy('start_date', 'desc')->get();
        
        // Pre-populate if coming from specific context
        $selectedSubject = $request->get('subject_id');
        $selectedClass = $request->get('class_id');
        $selectedTerm = $request->get('academic_term_id', $currentTerm?->id);
        
        $students = collect();
        if ($selectedSubject && $selectedClass) {
            $students = Student::whereHas('schoolClass.subjects', function ($q) use ($selectedSubject) {
                $q->where('subjects.id', $selectedSubject);
            })
            ->where('class_id', $selectedClass)
            ->with('user')
            ->orderBy('roll_number')
            ->get();
        }

        return view('grades.create', compact(
            'subjects',
            'classes', 
            'assessmentTypes',
            'academicTerms',
            'students',
            'selectedSubject',
            'selectedClass',
            'selectedTerm',
            'currentTerm'
        ));
    }

    /**
     * Store a newly created grade in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $teacher = Auth::user()->teacher;
        
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'academic_term_id' => 'required|exists:academic_terms,id',
            'assessment_type' => 'required|string',
            'score' => 'required|numeric|min:0',
            'max_score' => 'required|numeric|min:1',
            'assessment_date' => 'required|date',
            'weight' => 'nullable|numeric|min:0|max:5',
            'remarks' => 'nullable|string|max:500',
            'assessment_criteria' => 'nullable|array',
            'requires_fee_clearance' => 'boolean',
        ]);

        // Verify teacher can grade this subject
        if (!$teacher->subjects()->where('subjects.id', $request->subject_id)->exists()) {
            return redirect()->back()
                           ->with('error', 'You are not authorized to grade this subject.')
                           ->withInput();
        }

        // Calculate percentage
        $percentage = ($request->score / $request->max_score) * 100;
        
        // Get assessment type details
        $assessmentType = AssessmentType::where('code', $request->assessment_type)->first();
        $weight = $request->weight ?? ($assessmentType?->default_weight ?? 1.0);
        
        try {
            $grade = Grade::create([
                'student_id' => $request->student_id,
                'subject_id' => $request->subject_id,
                'academic_term_id' => $request->academic_term_id,
                'teacher_id' => $teacher->id,
                'assessment_type' => $request->assessment_type,
                'score' => $request->score,
                'max_score' => $request->max_score,
                'percentage' => $percentage,
                'weight' => $weight,
                'assessment_date' => $request->assessment_date,
                'remarks' => $request->remarks,
                'assessment_criteria' => $request->assessment_criteria,
                'requires_fee_clearance' => $request->boolean('requires_fee_clearance', true),
                'is_published' => false,
            ]);

            // Recalculate grade summary for this student-subject-term combination
            $this->updateGradeSummary($grade->student_id, $grade->subject_id, $grade->academic_term_id);

            return redirect()->route('teacher.grades.index')
                           ->with('success', 'Grade created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->with('error', 'Error creating grade: ' . $e->getMessage())
                           ->withInput();
        }
    }

    /**
     * Display the specified grade.
     */
    public function show(Grade $grade): View
    {
        $grade->load(['student.user', 'subject', 'academicTerm', 'teacher.user', 'assessmentType']);
        
        // Check if user can view this grade
        $this->authorize('view', $grade);
        
        return view('grades.show', compact('grade'));
    }

    /**
     * Show the form for editing the specified grade.
     */
    public function edit(Grade $grade): View
    {
        $this->authorize('update', $grade);
        
        $teacher = Auth::user()->teacher;
        $subjects = $teacher->subjects()->distinct()->get();
        $assessmentTypes = AssessmentType::active()->get();
        $academicTerms = AcademicTerm::orderBy('start_date', 'desc')->get();
        
        $grade->load(['student.user', 'subject', 'academicTerm']);
        
        return view('grades.edit', compact('grade', 'subjects', 'assessmentTypes', 'academicTerms'));
    }

    /**
     * Update the specified grade in storage.
     */
    public function update(Request $request, Grade $grade): RedirectResponse
    {
        $this->authorize('update', $grade);
        
        $request->validate([
            'score' => 'required|numeric|min:0',
            'max_score' => 'required|numeric|min:1',
            'assessment_date' => 'required|date',
            'weight' => 'nullable|numeric|min:0|max:5',
            'remarks' => 'nullable|string|max:500',
            'assessment_criteria' => 'nullable|array',
            'requires_fee_clearance' => 'boolean',
        ]);

        // Calculate percentage
        $percentage = ($request->score / $request->max_score) * 100;
        
        try {
            $grade->update([
                'score' => $request->score,
                'max_score' => $request->max_score,
                'percentage' => $percentage,
                'weight' => $request->weight ?? $grade->weight,
                'assessment_date' => $request->assessment_date,
                'remarks' => $request->remarks,
                'assessment_criteria' => $request->assessment_criteria,
                'requires_fee_clearance' => $request->boolean('requires_fee_clearance', true),
            ]);

            // Recalculate grade summary
            $this->updateGradeSummary($grade->student_id, $grade->subject_id, $grade->academic_term_id);

            return redirect()->route('teacher.grades.index')
                           ->with('success', 'Grade updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->with('error', 'Error updating grade: ' . $e->getMessage())
                           ->withInput();
        }
    }

    /**
     * Remove the specified grade from storage.
     */
    public function destroy(Grade $grade): RedirectResponse
    {
        $this->authorize('delete', $grade);
        
        try {
            $studentId = $grade->student_id;
            $subjectId = $grade->subject_id;
            $termId = $grade->academic_term_id;
            
            $grade->delete();
            
            // Recalculate grade summary
            $this->updateGradeSummary($studentId, $subjectId, $termId);
            
            return redirect()->route('teacher.grades.index')
                           ->with('success', 'Grade deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->with('error', 'Error deleting grade: ' . $e->getMessage());
        }
    }

    /**
     * Bulk grade entry form.
     */
    public function bulkCreate(Request $request): View
    {
        $teacher = Auth::user()->teacher;
        $currentTerm = AcademicTerm::where('is_current', true)->first();
        
        $subjects = $teacher->subjects()->distinct()->get();
        $classes = $teacher->classes()->distinct()->get();
        $assessmentTypes = AssessmentType::active()->get();
        $academicTerms = AcademicTerm::orderBy('start_date', 'desc')->get();
        
        $selectedSubject = $request->get('subject_id');
        $selectedClass = $request->get('class_id');
        $selectedTerm = $request->get('academic_term_id', $currentTerm?->id);
        $selectedAssessmentType = $request->get('assessment_type');
        
        $students = collect();
        if ($selectedSubject && $selectedClass) {
            $students = Student::whereHas('schoolClass.subjects', function ($q) use ($selectedSubject) {
                $q->where('subjects.id', $selectedSubject);
            })
            ->where('class_id', $selectedClass)
            ->with('user')
            ->orderBy('roll_number')
            ->get();
            
            // Check for existing grades
            if ($selectedTerm && $selectedAssessmentType) {
                $existingGrades = Grade::where('subject_id', $selectedSubject)
                    ->where('academic_term_id', $selectedTerm)
                    ->where('assessment_type', $selectedAssessmentType)
                    ->whereIn('student_id', $students->pluck('id'))
                    ->get()
                    ->keyBy('student_id');
                    
                $students = $students->map(function ($student) use ($existingGrades) {
                    $student->existing_grade = $existingGrades->get($student->id);
                    return $student;
                });
            }
        }

        return view('grades.bulk-create', compact(
            'subjects',
            'classes',
            'assessmentTypes',
            'academicTerms',
            'students',
            'selectedSubject',
            'selectedClass',
            'selectedTerm',
            'selectedAssessmentType',
            'currentTerm'
        ));
    }

    /**
     * Store bulk grades.
     */
    public function bulkStore(Request $request): RedirectResponse
    {
        $teacher = Auth::user()->teacher;
        
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'academic_term_id' => 'required|exists:academic_terms,id',
            'assessment_type' => 'required|string',
            'assessment_date' => 'required|date',
            'max_score' => 'required|numeric|min:1',
            'weight' => 'nullable|numeric|min:0|max:5',
            'requires_fee_clearance' => 'boolean',
            'grades' => 'required|array|min:1',
            'grades.*.student_id' => 'required|exists:students,id',
            'grades.*.score' => 'required|numeric|min:0',
            'grades.*.remarks' => 'nullable|string|max:500',
        ]);

        // Verify teacher can grade this subject
        if (!$teacher->subjects()->where('subjects.id', $request->subject_id)->exists()) {
            return redirect()->back()
                           ->with('error', 'You are not authorized to grade this subject.')
                           ->withInput();
        }

        $assessmentType = AssessmentType::where('code', $request->assessment_type)->first();
        $weight = $request->weight ?? ($assessmentType?->default_weight ?? 1.0);
        
        DB::beginTransaction();
        try {
            $studentIds = [];
            
            foreach ($request->grades as $gradeData) {
                if (empty($gradeData['score']) && $gradeData['score'] !== '0') {
                    continue; // Skip empty scores
                }
                
                $percentage = ($gradeData['score'] / $request->max_score) * 100;
                
                // Update or create grade
                Grade::updateOrCreate(
                    [
                        'student_id' => $gradeData['student_id'],
                        'subject_id' => $request->subject_id,
                        'academic_term_id' => $request->academic_term_id,
                        'assessment_type' => $request->assessment_type,
                    ],
                    [
                        'teacher_id' => $teacher->id,
                        'score' => $gradeData['score'],
                        'max_score' => $request->max_score,
                        'percentage' => $percentage,
                        'weight' => $weight,
                        'assessment_date' => $request->assessment_date,
                        'remarks' => $gradeData['remarks'] ?? null,
                        'requires_fee_clearance' => $request->boolean('requires_fee_clearance', true),
                        'is_published' => false,
                    ]
                );
                
                $studentIds[] = $gradeData['student_id'];
            }
            
            // Recalculate grade summaries for affected students
            foreach ($studentIds as $studentId) {
                $this->updateGradeSummary($studentId, $request->subject_id, $request->academic_term_id);
            }
            
            DB::commit();
            
            return redirect()->route('teacher.grades.index')
                           ->with('success', 'Bulk grades created successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                           ->with('error', 'Error creating bulk grades: ' . $e->getMessage())
                           ->withInput();
        }
    }

    /**
     * Publish grades (make them visible to students with fee clearance).
     */
    public function publish(Request $request): RedirectResponse
    {
        $request->validate([
            'grade_ids' => 'required|array|min:1',
            'grade_ids.*' => 'exists:grades,id',
        ]);

        $teacher = Auth::user()->teacher;
        
        try {
            $grades = Grade::whereIn('id', $request->grade_ids)
                          ->where('teacher_id', $teacher->id)
                          ->get();
            
            if ($grades->isEmpty()) {
                return redirect()->back()
                               ->with('error', 'No grades found to publish.');
            }
            
            Grade::whereIn('id', $request->grade_ids)
                 ->where('teacher_id', $teacher->id)
                 ->update([
                     'is_published' => true,
                     'published_at' => now(),
                 ]);
            
            return redirect()->back()
                           ->with('success', count($grades) . ' grades published successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->with('error', 'Error publishing grades: ' . $e->getMessage());
        }
    }

    /**
     * Unpublish grades.
     */
    public function unpublish(Request $request): RedirectResponse
    {
        $request->validate([
            'grade_ids' => 'required|array|min:1',
            'grade_ids.*' => 'exists:grades,id',
        ]);

        $teacher = Auth::user()->teacher;
        
        try {
            $count = Grade::whereIn('id', $request->grade_ids)
                         ->where('teacher_id', $teacher->id)
                         ->update([
                             'is_published' => false,
                             'published_at' => null,
                         ]);
            
            return redirect()->back()
                           ->with('success', $count . ' grades unpublished successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->with('error', 'Error unpublishing grades: ' . $e->getMessage());
        }
    }

    /**
     * Grade analytics dashboard.
     */
    public function analytics(Request $request): View
    {
        $teacher = Auth::user()->teacher;
        $currentTerm = AcademicTerm::where('is_current', true)->first();
        
        $termId = $request->get('academic_term_id', $currentTerm?->id);
        $subjectId = $request->get('subject_id');
        
        // Get teacher's subjects and terms
        $subjects = $teacher->subjects()->distinct()->get();
        $academicTerms = AcademicTerm::orderBy('start_date', 'desc')->get();
        
        // Build base query
        $gradesQuery = Grade::where('teacher_id', $teacher->id);
        
        if ($termId) {
            $gradesQuery->where('academic_term_id', $termId);
        }
        
        if ($subjectId) {
            $gradesQuery->where('subject_id', $subjectId);
        }
        
        // Get analytics data
        $totalGrades = $gradesQuery->count();
        $publishedGrades = (clone $gradesQuery)->where('is_published', true)->count();
        $averageScore = (clone $gradesQuery)->avg('percentage');
        $passingRate = (clone $gradesQuery)->where('percentage', '>=', 40)->count() / max($totalGrades, 1) * 100;
        
        // Grade distribution
        $gradeDistribution = (clone $gradesQuery)
            ->selectRaw('
                CASE 
                    WHEN percentage >= 90 THEN "A+"
                    WHEN percentage >= 80 THEN "A"
                    WHEN percentage >= 70 THEN "B+"
                    WHEN percentage >= 60 THEN "B"
                    WHEN percentage >= 50 THEN "C+"
                    WHEN percentage >= 40 THEN "C"
                    WHEN percentage >= 30 THEN "D"
                    ELSE "F"
                END as grade_letter,
                COUNT(*) as count
            ')
            ->groupBy('grade_letter')
            ->orderByRaw('MIN(percentage) DESC')
            ->get();
        
        // Assessment type performance
        $assessmentPerformance = (clone $gradesQuery)
            ->join('assessment_types', 'grades.assessment_type', '=', 'assessment_types.code')
            ->selectRaw('
                assessment_types.name,
                grades.assessment_type,
                COUNT(*) as total_assessments,
                AVG(grades.percentage) as average_percentage,
                MIN(grades.percentage) as min_percentage,
                MAX(grades.percentage) as max_percentage
            ')
            ->groupBy('assessment_types.name', 'grades.assessment_type')
            ->get();
        
        // Recent grade trends (last 6 weeks)
        $gradeTrends = (clone $gradesQuery)
            ->where('assessment_date', '>=', now()->subWeeks(6))
            ->selectRaw('
                DATE(assessment_date) as date,
                AVG(percentage) as average_percentage,
                COUNT(*) as grade_count
            ')
            ->groupBy('date')
            ->orderBy('date')
            ->get();
        
        // Top and bottom performers
        $topPerformers = (clone $gradesQuery)
            ->join('students', 'grades.student_id', '=', 'students.id')
            ->join('users', 'students.user_id', '=', 'users.id')
            ->selectRaw('
                students.id,
                users.name,
                students.admission_number,
                AVG(grades.percentage) as average_percentage,
                COUNT(*) as total_grades
            ')
            ->groupBy('students.id', 'users.name', 'students.admission_number')
            ->having('total_grades', '>=', 3)
            ->orderBy('average_percentage', 'desc')
            ->limit(10)
            ->get();
        
        $bottomPerformers = (clone $gradesQuery)
            ->join('students', 'grades.student_id', '=', 'students.id')
            ->join('users', 'students.user_id', '=', 'users.id')
            ->selectRaw('
                students.id,
                users.name,
                students.admission_number,
                AVG(grades.percentage) as average_percentage,
                COUNT(*) as total_grades
            ')
            ->groupBy('students.id', 'users.name', 'students.admission_number')
            ->having('total_grades', '>=', 3)
            ->orderBy('average_percentage', 'asc')
            ->limit(10)
            ->get();

        return view('grades.analytics', compact(
            'subjects',
            'academicTerms',
            'totalGrades',
            'publishedGrades',
            'averageScore',
            'passingRate',
            'gradeDistribution',
            'assessmentPerformance',
            'gradeTrends',
            'topPerformers',
            'bottomPerformers',
            'termId',
            'subjectId',
            'currentTerm'
        ));
    }

    /**
     * Export grades to CSV.
     */
    public function export(Request $request)
    {
        $teacher = Auth::user()->teacher;
        
        $query = Grade::with(['student.user', 'subject', 'academicTerm'])
            ->where('teacher_id', $teacher->id);

        // Apply filters
        if ($request->filled('academic_term_id')) {
            $query->where('academic_term_id', $request->academic_term_id);
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        if ($request->filled('assessment_type')) {
            $query->where('assessment_type', $request->assessment_type);
        }

        if ($request->filled('is_published')) {
            $query->where('is_published', $request->boolean('is_published'));
        }

        $grades = $query->orderBy('assessment_date', 'desc')->get();

        $filename = 'grades_export_' . now()->format('Y_m_d_H_i_s') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($grades) {
            $file = fopen('php://output', 'w');
            
            // CSV Headers
            fputcsv($file, [
                'Student Name',
                'Admission Number',
                'Subject',
                'Academic Term',
                'Assessment Type',
                'Score',
                'Max Score',
                'Percentage',
                'Grade',
                'Assessment Date',
                'Published',
                'Remarks'
            ]);

            // CSV Data
            foreach ($grades as $grade) {
                fputcsv($file, [
                    $grade->student->user->name,
                    $grade->student->admission_number,
                    $grade->subject->name,
                    $grade->academicTerm->name,
                    $grade->assessment_type,
                    $grade->score,
                    $grade->max_score,
                    $grade->percentage,
                    $grade->letter_grade,
                    $grade->assessment_date->format('Y-m-d'),
                    $grade->is_published ? 'Yes' : 'No',
                    $grade->remarks ?? '',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Import grades from CSV.
     */
    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:2048',
            'subject_id' => 'required|exists:subjects,id',
            'academic_term_id' => 'required|exists:academic_terms,id',
            'assessment_type' => 'required|string',
        ]);

        $teacher = Auth::user()->teacher;
        
        // Verify teacher can grade this subject
        if (!$teacher->subjects()->where('subjects.id', $request->subject_id)->exists()) {
            return redirect()->back()
                           ->with('error', 'You are not authorized to grade this subject.');
        }

        try {
            $file = $request->file('csv_file');
            $path = $file->store('temp', 'local');
            $fullPath = Storage::disk('local')->path($path);
            
            $csvData = array_map('str_getcsv', file($fullPath));
            $headers = array_shift($csvData); // Remove header row
            
            // Expected headers: Student ID/Admission Number, Score, Max Score, Assessment Date, Remarks
            $requiredHeaders = ['student_id', 'score', 'max_score', 'assessment_date'];
            
            DB::beginTransaction();
            
            $imported = 0;
            $errors = [];
            
            foreach ($csvData as $index => $row) {
                $rowData = array_combine($headers, $row);
                $lineNumber = $index + 2; // Account for header + 0-based index
                
                try {
                    // Find student
                    $student = Student::where('admission_number', $rowData['student_id'])
                                    ->orWhere('id', $rowData['student_id'])
                                    ->first();
                    
                    if (!$student) {
                        $errors[] = "Line $lineNumber: Student not found: {$rowData['student_id']}";
                        continue;
                    }
                    
                    // Validate required data
                    if (empty($rowData['score']) || empty($rowData['max_score'])) {
                        $errors[] = "Line $lineNumber: Score and max score are required";
                        continue;
                    }
                    
                    $score = (float) $rowData['score'];
                    $maxScore = (float) $rowData['max_score'];
                    $percentage = ($score / $maxScore) * 100;
                    
                    Grade::updateOrCreate(
                        [
                            'student_id' => $student->id,
                            'subject_id' => $request->subject_id,
                            'academic_term_id' => $request->academic_term_id,
                            'assessment_type' => $request->assessment_type,
                        ],
                        [
                            'teacher_id' => $teacher->id,
                            'score' => $score,
                            'max_score' => $maxScore,
                            'percentage' => $percentage,
                            'assessment_date' => Carbon::parse($rowData['assessment_date'] ?? now()),
                            'remarks' => $rowData['remarks'] ?? null,
                            'is_published' => false,
                        ]
                    );
                    
                    $imported++;
                    
                    // Update grade summary
                    $this->updateGradeSummary($student->id, $request->subject_id, $request->academic_term_id);
                    
                } catch (\Exception $e) {
                    $errors[] = "Line $lineNumber: {$e->getMessage()}";
                }
            }
            
            // Clean up temp file
            Storage::disk('local')->delete($path);
            
            DB::commit();
            
            $message = "Successfully imported $imported grades.";
            if (!empty($errors)) {
                $message .= " Errors: " . implode('; ', array_slice($errors, 0, 5));
                if (count($errors) > 5) {
                    $message .= " and " . (count($errors) - 5) . " more errors.";
                }
            }
            
            return redirect()->back()->with('success', $message);
            
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                           ->with('error', 'Error importing grades: ' . $e->getMessage());
        }
    }

    /**
     * Get students for a subject and class (AJAX).
     */
    public function getStudents(Request $request): JsonResponse
    {
        $subjectId = $request->get('subject_id');
        $classId = $request->get('class_id');
        
        if (!$subjectId || !$classId) {
            return response()->json(['students' => []]);
        }
        
        $students = Student::whereHas('schoolClass.subjects', function ($q) use ($subjectId) {
            $q->where('subjects.id', $subjectId);
        })
        ->where('class_id', $classId)
        ->with('user')
        ->orderBy('roll_number')
        ->get()
        ->map(function ($student) {
            return [
                'id' => $student->id,
                'name' => $student->user->name,
                'admission_number' => $student->admission_number,
                'roll_number' => $student->roll_number,
            ];
        });
        
        return response()->json(['students' => $students]);
    }

    /**
     * Display grades for the authenticated student.
     */
    public function studentGrades(Request $request): View
    {
        $user = Auth::user();
        
        if (!$user->isStudent()) {
            abort(403, 'Access denied. Only students can view their own grades.');
        }
        
        $student = $user->student;
        
        if (!$student) {
            abort(404, 'Student profile not found.');
        }
        
        $currentTerm = AcademicTerm::where('is_current', true)->first();
        
        // Get academic terms for filtering
        $academicTerms = AcademicTerm::orderBy('start_date', 'desc')->get();
        
        // Set the selected term (from request or current term)
        $selectedTerm = $request->get('academic_term_id', $currentTerm?->id);
        
        $query = $student->grades()
            ->with(['subject', 'academicTerm', 'teacher.user', 'assessmentType'])
            ->where('is_published', true);
        
        // Apply term filter
        if ($selectedTerm) {
            $query->where('academic_term_id', $selectedTerm);
        }
        
        // Get grades ordered by subject and assessment date
        $grades = $query->orderBy('subject_id')
                       ->orderBy('assessment_date', 'desc')
                       ->get();
        
        // Get grade summaries for the selected term
        $gradeSummariesQuery = GradeSummary::where('student_id', $student->id)
            ->with(['subject', 'academicTerm', 'gradingScale']);
        
        if ($selectedTerm) {
            $gradeSummariesQuery->where('academic_term_id', $selectedTerm);
        }
        
        $gradeSummaries = $gradeSummariesQuery->get();
        
        // Calculate overall statistics
        $overallAverage = $gradeSummaries->avg('percentage') ?? 0;
        $totalSubjects = $gradeSummaries->count();
        
        // Group grades by term and subject for the view
        $individualGrades = $grades->groupBy('academic_term_id');
        
        // Create empty fee status collection for now
        $feeStatus = collect();
        
        // Group grade summaries by term for the view
        $gradeSummaries = $gradeSummaries->groupBy('academic_term_id');
        
        return view('students.grades', compact(
            'student',
            'grades',
            'gradeSummaries',
            'individualGrades',
            'feeStatus',
            'academicTerms',
            'selectedTerm',
            'currentTerm',
            'overallAverage',
            'totalSubjects'
        ));
    }

    /**
     * Update or create grade summary for a student-subject-term combination.
     */
    protected function updateGradeSummary(int $studentId, int $subjectId, int $termId): void
    {
        $summary = GradeSummary::firstOrCreate([
            'student_id' => $studentId,
            'subject_id' => $subjectId,
            'academic_term_id' => $termId,
        ]);
        
        $summary->calculateFromGrades();
    }
} 