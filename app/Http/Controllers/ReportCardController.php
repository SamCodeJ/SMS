<?php

namespace App\Http\Controllers;

use App\Models\ReportCard;
use App\Models\Student;
use App\Models\AcademicTerm;
use App\Models\GradeSummary;
use App\Models\TeacherComment;
use App\Models\SchoolClass;
use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Response;

class ReportCardController extends Controller
{
    /**
     * Display a listing of report cards.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $currentTerm = AcademicTerm::where('is_current', true)->first();
        
        $query = ReportCard::with(['student.user', 'academicTerm', 'generatedBy'])
            ->orderBy('created_at', 'desc');

        // Apply filters based on user role
        if ($user->role && $user->role->slug === 'teacher') {
            $teacher = $user->teacher;
            if ($teacher) {
                $query->whereHas('student', function ($q) use ($teacher) {
                    $q->whereHas('schoolClass', function ($sq) use ($teacher) {
                        $sq->where('class_teacher_id', $teacher->id);
                    });
                });
            }
        } elseif ($user->role && $user->role->slug === 'student') {
            if ($user->student) {
                $query->where('student_id', $user->student->id);
            }
        } elseif ($user->role && $user->role->slug === 'parent') {
            $query->whereHas('student.parentRelationships', function ($q) use ($user) {
                $q->where('parent_id', $user->id);
            });
        }

        // Apply additional filters
        if ($request->filled('academic_term_id')) {
            $query->where('academic_term_id', $request->academic_term_id);
        } elseif ($currentTerm) {
            $query->where('academic_term_id', $currentTerm->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('class_id')) {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('class_id', $request->class_id);
            });
        }

        $reportCards = $query->paginate(20);

        // Get filter options
        $academicTerms = AcademicTerm::orderBy('start_date', 'desc')->get();
        $classes = SchoolClass::orderBy('name')->get();

        return view('report-cards.index', compact(
            'reportCards',
            'academicTerms',
            'classes',
            'currentTerm'
        ));
    }

    /**
     * Show the form for creating a new report card.
     */
    public function create(Request $request): View
    {
        $currentTerm = AcademicTerm::where('is_current', true)->first();
        $academicTerms = AcademicTerm::orderBy('start_date', 'desc')->get();
        $classes = SchoolClass::orderBy('name')->get();
        
        $selectedTerm = $request->get('academic_term_id', $currentTerm?->id);
        $selectedClass = $request->get('class_id');
        
        $students = collect();
        if ($selectedTerm && $selectedClass) {
            $students = Student::where('class_id', $selectedClass)
                ->with(['user', 'feePayments' => function ($q) use ($selectedTerm) {
                    $q->where('academic_term_id', $selectedTerm);
                }])
                ->whereDoesntHave('reportCards', function ($q) use ($selectedTerm) {
                    $q->where('academic_term_id', $selectedTerm);
                })
                ->orderBy('roll_number')
                ->get();
        }

        return view('report-cards.create', compact(
            'academicTerms',
            'classes',
            'students',
            'selectedTerm',
            'selectedClass',
            'currentTerm'
        ));
    }

    /**
     * Store a newly created report card.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'academic_term_id' => 'required|exists:academic_terms,id',
            'template_version' => 'nullable|string|max:50',
        ]);

        // Check if report card already exists
        $existing = ReportCard::where('student_id', $request->student_id)
            ->where('academic_term_id', $request->academic_term_id)
            ->exists();

        if ($existing) {
            return redirect()->back()
                           ->with('error', 'Report card already exists for this student and term.')
                           ->withInput();
        }

        // Create report card
        $reportCard = ReportCard::create([
            'student_id' => $request->student_id,
            'academic_term_id' => $request->academic_term_id,
            'generated_by' => Auth::id(),
            'template_version' => $request->template_version ?? 'v1.0',
            'status' => 'draft',
        ]);

        // Calculate report card data
        $reportCard->calculateData();

        return redirect()->route('report-cards.show', $reportCard)
                       ->with('success', 'Report card generated successfully.');
    }

    /**
     * Display the specified report card.
     */
    public function show(ReportCard $reportCard): View
    {
        $reportCard->load([
            'student.user',
            'student.schoolClass',
            'academicTerm',
            'generatedBy',
            'reviewedBy',
            'approvedBy'
        ]);

        // Get grade summaries
        $gradeSummaries = GradeSummary::where('student_id', $reportCard->student_id)
            ->where('academic_term_id', $reportCard->academic_term_id)
            ->where('is_published', true)
            ->accessible()
            ->with(['subject'])
            ->orderBy('subject_id')
            ->get();

        // Get teacher comments
        $teacherComments = TeacherComment::where('student_id', $reportCard->student_id)
            ->where('academic_term_id', $reportCard->academic_term_id)
            ->approved()
            ->with(['teacher.user', 'subject'])
            ->get()
            ->groupBy('comment_type');

        // Get school information
        $school = School::first(); // Assuming single school system

        return view('report-cards.show', compact(
            'reportCard',
            'gradeSummaries',
            'teacherComments',
            'school'
        ));
    }

    /**
     * Show the form for editing the specified report card.
     */
    public function edit(ReportCard $reportCard): View
    {
        $reportCard->load(['student.user', 'academicTerm']);
        
        return view('report-cards.edit', compact('reportCard'));
    }

    /**
     * Update the specified report card.
     */
    public function update(Request $request, ReportCard $reportCard): RedirectResponse
    {
        $request->validate([
            'achievements' => 'nullable|string',
            'areas_for_improvement' => 'nullable|string',
            'next_term_begins' => 'nullable|date',
            'next_term_subjects' => 'nullable|string',
        ]);

        $reportCard->update($request->only([
            'achievements',
            'areas_for_improvement',
            'next_term_begins',
            'next_term_subjects',
        ]));

        return redirect()->route('report-cards.show', $reportCard)
                       ->with('success', 'Report card updated successfully.');
    }

    /**
     * Recalculate report card data.
     */
    public function recalculate(ReportCard $reportCard): RedirectResponse
    {
        $reportCard->calculateData();
        
        return redirect()->back()
                       ->with('success', 'Report card data recalculated successfully.');
    }

    /**
     * Mark report card as reviewed.
     */
    public function markAsReviewed(Request $request, ReportCard $reportCard): RedirectResponse
    {
        $request->validate([
            'review_notes' => 'nullable|string|max:1000',
        ]);

        $reportCard->markAsReviewed(Auth::user(), $request->review_notes);
        
        return redirect()->back()
                       ->with('success', 'Report card marked as reviewed.');
    }

    /**
     * Approve report card.
     */
    public function approve(ReportCard $reportCard): RedirectResponse
    {
        $reportCard->approve(Auth::user());
        
        return redirect()->back()
                       ->with('success', 'Report card approved successfully.');
    }

    /**
     * Publish report card.
     */
    public function publish(ReportCard $reportCard): RedirectResponse
    {
        $reportCard->publish();
        
        return redirect()->back()
                       ->with('success', 'Report card published successfully.');
    }

    /**
     * Generate PDF view for report card.
     */
    public function generatePdf(ReportCard $reportCard): View
    {
        $reportCard->load([
            'student.user',
            'student.schoolClass',
            'academicTerm',
        ]);

        // Get grade summaries
        $gradeSummaries = GradeSummary::where('student_id', $reportCard->student_id)
            ->where('academic_term_id', $reportCard->academic_term_id)
            ->where('is_published', true)
            ->accessible()
            ->with(['subject'])
            ->orderBy('subject_id')
            ->get();

        // Get teacher comments
        $teacherComments = TeacherComment::where('student_id', $reportCard->student_id)
            ->where('academic_term_id', $reportCard->academic_term_id)
            ->approved()
            ->with(['teacher.user', 'subject'])
            ->get()
            ->groupBy('comment_type');

        // Get school information
        $school = School::first();

        return view('report-cards.pdf', compact(
            'reportCard',
            'gradeSummaries',
            'teacherComments',
            'school'
        ));
    }

    /**
     * Bulk generate report cards for a class.
     */
    public function bulkGenerate(Request $request): JsonResponse
    {
        $request->validate([
            'academic_term_id' => 'required|exists:academic_terms,id',
            'class_id' => 'required|exists:classes,id',
            'template_version' => 'nullable|string|max:50',
        ]);

        $students = Student::where('class_id', $request->class_id)->get();
        $generated = 0;
        $skipped = 0;
        $errors = [];

        DB::beginTransaction();
        try {
            foreach ($students as $student) {
                // Check if report card already exists
                $existing = ReportCard::where('student_id', $student->id)
                    ->where('academic_term_id', $request->academic_term_id)
                    ->exists();

                if ($existing) {
                    $skipped++;
                    continue;
                }

                // Create report card
                $reportCard = ReportCard::create([
                    'student_id' => $student->id,
                    'academic_term_id' => $request->academic_term_id,
                    'generated_by' => Auth::id(),
                    'template_version' => $request->template_version ?? 'v1.0',
                    'status' => 'draft',
                ]);

                // Calculate report card data
                $reportCard->calculateData();
                $generated++;
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Bulk generation completed. Generated: {$generated}, Skipped: {$skipped}",
                'generated' => $generated,
                'skipped' => $skipped,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Error during bulk generation: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete the specified report card.
     */
    public function destroy(ReportCard $reportCard): RedirectResponse
    {
        // Delete PDF file if exists
        if ($reportCard->pdf_path && Storage::exists($reportCard->pdf_path)) {
            Storage::delete($reportCard->pdf_path);
        }
        
        // Delete report card
        $reportCard->delete();
        
        return redirect()->route('report-cards.index')
                       ->with('success', 'Report card deleted successfully.');
    }
} 