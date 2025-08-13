<?php

namespace App\Http\Controllers;

use App\Models\GradeSummary;
use App\Models\Student;
use App\Models\Subject;
use App\Models\AcademicTerm;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class GradeSummaryController extends Controller
{
    /**
     * Display grade summaries for the authenticated teacher.
     */
    public function index(Request $request): View
    {
        $teacher = Auth::user()->teacher;
        $currentTerm = AcademicTerm::where('is_current', true)->first();
        
        $query = GradeSummary::with(['student.user', 'subject', 'academicTerm', 'gradingScale'])
            ->whereHas('subject', function ($q) use ($teacher) {
                $q->whereHas('classSubjects', function ($sq) use ($teacher) {
                    $sq->where('teacher_id', $teacher->id);
                });
            });

        // Apply filters
        if ($request->filled('academic_term_id')) {
            $query->where('academic_term_id', $request->academic_term_id);
        } elseif ($currentTerm) {
            $query->where('academic_term_id', $currentTerm->id);
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        if ($request->filled('class_id')) {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('class_id', $request->class_id);
            });
        }

        if ($request->filled('is_published')) {
            $query->where('is_published', $request->boolean('is_published'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $summaries = $query->orderBy('final_percentage', 'desc')
                           ->orderBy('created_at', 'desc')
                           ->paginate(20);

        // Get filter options
        $academicTerms = AcademicTerm::orderBy('start_date', 'desc')->get();
        $subjects = $teacher->subjects()->distinct()->get();
        $classes = $teacher->classes()->distinct()->get();

        return view('grade-summaries.index', compact(
            'summaries',
            'academicTerms',
            'subjects',
            'classes',
            'currentTerm'
        ));
    }

    /**
     * Calculate grade summaries for a specific term and subject.
     */
    public function calculate(Request $request): RedirectResponse
    {
        $request->validate([
            'academic_term_id' => 'required|exists:academic_terms,id',
            'subject_id' => 'required|exists:subjects,id',
        ]);

        $teacher = Auth::user()->teacher;
        
        // Verify teacher can manage this subject
        if (!$teacher->subjects()->where('subjects.id', $request->subject_id)->exists()) {
            return redirect()->back()
                           ->with('error', 'You are not authorized to manage this subject.');
        }

        try {
            // Get all students for this subject
            $students = Student::whereHas('schoolClass.subjects', function ($q) use ($request) {
                $q->where('subjects.id', $request->subject_id);
            })->get();

            $calculated = 0;

            foreach ($students as $student) {
                $summary = GradeSummary::firstOrCreate([
                    'student_id' => $student->id,
                    'subject_id' => $request->subject_id,
                    'academic_term_id' => $request->academic_term_id,
                ]);

                $summary->calculateFromGrades();
                $calculated++;
            }

            return redirect()->back()
                           ->with('success', "Successfully calculated {$calculated} grade summaries.");
        } catch (\Exception $e) {
            return redirect()->back()
                           ->with('error', 'Error calculating summaries: ' . $e->getMessage());
        }
    }

    /**
     * Publish grade summaries.
     */
    public function publish(Request $request): RedirectResponse
    {
        $request->validate([
            'summary_ids' => 'required|array|min:1',
            'summary_ids.*' => 'exists:grade_summaries,id',
        ]);

        $teacher = Auth::user()->teacher;

        try {
            $summaries = GradeSummary::whereIn('id', $request->summary_ids)
                ->whereHas('subject', function ($q) use ($teacher) {
                    $q->whereHas('classSubjects', function ($sq) use ($teacher) {
                        $sq->where('teacher_id', $teacher->id);
                    });
                })
                ->get();

            if ($summaries->isEmpty()) {
                return redirect()->back()
                               ->with('error', 'No summaries found to publish.');
            }

            foreach ($summaries as $summary) {
                $summary->publish();
            }

            return redirect()->back()
                           ->with('success', count($summaries) . ' grade summaries published successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->with('error', 'Error publishing summaries: ' . $e->getMessage());
        }
    }

    /**
     * Export grade summaries to CSV.
     */
    public function export(Request $request)
    {
        $teacher = Auth::user()->teacher;
        
        $query = GradeSummary::with(['student.user', 'subject', 'academicTerm'])
            ->whereHas('subject', function ($q) use ($teacher) {
                $q->whereHas('classSubjects', function ($sq) use ($teacher) {
                    $sq->where('teacher_id', $teacher->id);
                });
            });

        // Apply filters
        if ($request->filled('academic_term_id')) {
            $query->where('academic_term_id', $request->academic_term_id);
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        if ($request->filled('is_published')) {
            $query->where('is_published', $request->boolean('is_published'));
        }

        $summaries = $query->orderBy('final_percentage', 'desc')->get();

        $filename = 'grade_summaries_export_' . now()->format('Y_m_d_H_i_s') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($summaries) {
            $file = fopen('php://output', 'w');
            
            // CSV Headers
            fputcsv($file, [
                'Student Name',
                'Admission Number',
                'Subject',
                'Academic Term',
                'Continuous Assessment (%)',
                'Exam Score (%)',
                'Final Percentage',
                'Final Grade',
                'Grade Points',
                'Status',
                'Published',
                'Remarks'
            ]);

            // CSV Data
            foreach ($summaries as $summary) {
                fputcsv($file, [
                    $summary->student->user->name,
                    $summary->student->admission_number,
                    $summary->subject->name,
                    $summary->academicTerm->name,
                    $summary->continuous_assessment_percentage ?? 'N/A',
                    $summary->exam_percentage ?? 'N/A',
                    $summary->final_percentage ?? 'N/A',
                    $summary->final_grade ?? 'N/A',
                    $summary->grade_points ?? 'N/A',
                    ucfirst($summary->status),
                    $summary->is_published ? 'Yes' : 'No',
                    $summary->remarks ?? '',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
} 