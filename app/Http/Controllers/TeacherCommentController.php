<?php

namespace App\Http\Controllers;

use App\Models\TeacherComment;
use App\Models\Student;
use App\Models\AcademicTerm;
use App\Models\Subject;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TeacherCommentController extends Controller
{
    /**
     * Display a listing of teacher comments.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $teacher = $user->teacher;
        $currentTerm = AcademicTerm::where('is_current', true)->first();
        
        $query = TeacherComment::with(['student.user', 'subject', 'academicTerm', 'approvedBy'])
            ->where('teacher_id', $teacher->id)
            ->orderBy('created_at', 'desc');

        // Apply filters
        if ($request->filled('academic_term_id')) {
            $query->where('academic_term_id', $request->academic_term_id);
        } elseif ($currentTerm) {
            $query->where('academic_term_id', $currentTerm->id);
        }

        if ($request->filled('comment_type')) {
            $query->where('comment_type', $request->comment_type);
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        if ($request->filled('approved')) {
            $query->where('approved', $request->boolean('approved'));
        }

        if ($request->filled('class_id')) {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('class_id', $request->class_id);
            });
        }

        $comments = $query->paginate(20);

        // Get filter options
        $academicTerms = AcademicTerm::orderBy('start_date', 'desc')->get();
        $subjects = $teacher->subjects()->distinct()->get();
        $classes = $teacher->classes()->distinct()->get();

        return view('teacher-comments.index', compact(
            'comments',
            'academicTerms',
            'subjects',
            'classes',
            'currentTerm'
        ));
    }

    /**
     * Show the form for creating a new teacher comment.
     */
    public function create(Request $request): View
    {
        $teacher = Auth::user()->teacher;
        $currentTerm = AcademicTerm::where('is_current', true)->first();
        
        $academicTerms = AcademicTerm::orderBy('start_date', 'desc')->get();
        $subjects = $teacher->subjects()->distinct()->get();
        $classes = $teacher->classes()->distinct()->get();
        
        $selectedTerm = $request->get('academic_term_id', $currentTerm?->id);
        $selectedClass = $request->get('class_id');
        $selectedSubject = $request->get('subject_id');
        $commentType = $request->get('comment_type', 'subject');
        
        $students = collect();
        if ($selectedTerm && $selectedClass) {
            $studentsQuery = Student::where('class_id', $selectedClass)
                ->with('user')
                ->orderBy('roll_number');
                
            if ($commentType === 'subject' && $selectedSubject) {
                $studentsQuery->whereHas('schoolClass.subjects', function ($q) use ($selectedSubject) {
                    $q->where('subjects.id', $selectedSubject);
                });
            }
            
            $students = $studentsQuery->get();
        }

        return view('teacher-comments.create', compact(
            'academicTerms',
            'subjects',
            'classes',
            'students',
            'selectedTerm',
            'selectedClass',
            'selectedSubject',
            'commentType',
            'currentTerm'
        ));
    }

    /**
     * Store a newly created teacher comment.
     */
    public function store(Request $request): RedirectResponse
    {
        $teacher = Auth::user()->teacher;
        
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'academic_term_id' => 'required|exists:academic_terms,id',
            'comment_type' => 'required|in:subject,class_teacher,head_teacher,general',
            'subject_id' => 'nullable|exists:subjects,id',
            'comment' => 'required|string|max:1000',
            'recommendation' => 'nullable|string|max:500',
            'conduct_grade' => 'nullable|numeric|min:0|max:5',
            'effort_grade' => 'nullable|numeric|min:0|max:5',
            'attendance_rating' => 'nullable|in:excellent,good,satisfactory,needs_improvement',
        ]);

        // Validate subject requirement for subject comments
        if ($request->comment_type === 'subject' && !$request->subject_id) {
            return redirect()->back()
                           ->with('error', 'Subject is required for subject comments.')
                           ->withInput();
        }

        // Check for existing comment
        $existing = TeacherComment::where('student_id', $request->student_id)
            ->where('teacher_id', $teacher->id)
            ->where('academic_term_id', $request->academic_term_id)
            ->where('comment_type', $request->comment_type)
            ->when($request->subject_id, function ($q) use ($request) {
                return $q->where('subject_id', $request->subject_id);
            })
            ->first();

        if ($existing) {
            return redirect()->back()
                           ->with('error', 'Comment already exists for this student, term, and type.')
                           ->withInput();
        }

        TeacherComment::create([
            'student_id' => $request->student_id,
            'teacher_id' => $teacher->id,
            'academic_term_id' => $request->academic_term_id,
            'subject_id' => $request->subject_id,
            'comment_type' => $request->comment_type,
            'comment' => $request->comment,
            'recommendation' => $request->recommendation,
            'conduct_grade' => $request->conduct_grade,
            'effort_grade' => $request->effort_grade,
            'attendance_rating' => $request->attendance_rating,
        ]);

        return redirect()->route('teacher-comments.index')
                       ->with('success', 'Teacher comment created successfully.');
    }

    /**
     * Show the form for editing the specified teacher comment.
     */
    public function edit(TeacherComment $teacherComment): View
    {
        $teacher = Auth::user()->teacher;
        
        // Ensure teacher owns this comment
        if ($teacherComment->teacher_id !== $teacher->id) {
            abort(403);
        }
        
        $teacherComment->load(['student.user', 'subject', 'academicTerm']);
        $subjects = $teacher->subjects()->distinct()->get();
        
        return view('teacher-comments.edit', compact('teacherComment', 'subjects'));
    }

    /**
     * Update the specified teacher comment.
     */
    public function update(Request $request, TeacherComment $teacherComment): RedirectResponse
    {
        $teacher = Auth::user()->teacher;
        
        // Ensure teacher owns this comment
        if ($teacherComment->teacher_id !== $teacher->id) {
            abort(403);
        }
        
        $request->validate([
            'comment' => 'required|string|max:1000',
            'recommendation' => 'nullable|string|max:500',
            'conduct_grade' => 'nullable|numeric|min:0|max:5',
            'effort_grade' => 'nullable|numeric|min:0|max:5',
            'attendance_rating' => 'nullable|in:excellent,good,satisfactory,needs_improvement',
        ]);

        $teacherComment->update($request->only([
            'comment',
            'recommendation',
            'conduct_grade',
            'effort_grade',
            'attendance_rating',
        ]));

        return redirect()->route('teacher-comments.index')
                       ->with('success', 'Teacher comment updated successfully.');
    }

    /**
     * Approve a teacher comment.
     */
    public function approve(TeacherComment $teacherComment): RedirectResponse
    {
        $teacherComment->approve(Auth::user());
        
        return redirect()->back()
                       ->with('success', 'Comment approved successfully.');
    }

    /**
     * Unapprove a teacher comment.
     */
    public function unapprove(TeacherComment $teacherComment): RedirectResponse
    {
        $teacherComment->unapprove();
        
        return redirect()->back()
                       ->with('success', 'Comment approval removed.');
    }

    /**
     * Show bulk comment creation form.
     */
    public function bulkCreate(Request $request): View
    {
        $teacher = Auth::user()->teacher;
        $currentTerm = AcademicTerm::where('is_current', true)->first();
        
        $academicTerms = AcademicTerm::orderBy('start_date', 'desc')->get();
        $subjects = $teacher->subjects()->distinct()->get();
        $classes = $teacher->classes()->distinct()->get();
        
        $selectedTerm = $request->get('academic_term_id', $currentTerm?->id);
        $selectedClass = $request->get('class_id');
        $selectedSubject = $request->get('subject_id');
        $commentType = $request->get('comment_type', 'subject');
        
        $students = collect();
        if ($selectedTerm && $selectedClass) {
            $studentsQuery = Student::where('class_id', $selectedClass)
                ->with(['user', 'teacherComments' => function ($q) use ($selectedTerm, $teacher, $commentType, $selectedSubject) {
                    $q->where('academic_term_id', $selectedTerm)
                      ->where('teacher_id', $teacher->id)
                      ->where('comment_type', $commentType);
                    if ($commentType === 'subject' && $selectedSubject) {
                        $q->where('subject_id', $selectedSubject);
                    }
                }])
                ->orderBy('roll_number');
                
            if ($commentType === 'subject' && $selectedSubject) {
                $studentsQuery->whereHas('schoolClass.subjects', function ($q) use ($selectedSubject) {
                    $q->where('subjects.id', $selectedSubject);
                });
            }
            
            $students = $studentsQuery->get();
        }

        return view('teacher-comments.bulk-create', compact(
            'academicTerms',
            'subjects',
            'classes',
            'students',
            'selectedTerm',
            'selectedClass',
            'selectedSubject',
            'commentType',
            'currentTerm'
        ));
    }

    /**
     * Store bulk teacher comments.
     */
    public function bulkStore(Request $request): RedirectResponse
    {
        $teacher = Auth::user()->teacher;
        
        $request->validate([
            'academic_term_id' => 'required|exists:academic_terms,id',
            'comment_type' => 'required|in:subject,class_teacher,head_teacher,general',
            'subject_id' => 'nullable|exists:subjects,id',
            'comments' => 'required|array|min:1',
            'comments.*.student_id' => 'required|exists:students,id',
            'comments.*.comment' => 'required|string|max:1000',
            'comments.*.recommendation' => 'nullable|string|max:500',
            'comments.*.conduct_grade' => 'nullable|numeric|min:0|max:5',
            'comments.*.effort_grade' => 'nullable|numeric|min:0|max:5',
            'comments.*.attendance_rating' => 'nullable|in:excellent,good,satisfactory,needs_improvement',
        ]);

        // Validate subject requirement for subject comments
        if ($request->comment_type === 'subject' && !$request->subject_id) {
            return redirect()->back()
                           ->with('error', 'Subject is required for subject comments.')
                           ->withInput();
        }

        DB::beginTransaction();
        try {
            $created = 0;
            $skipped = 0;

            foreach ($request->comments as $commentData) {
                if (empty($commentData['comment'])) {
                    $skipped++;
                    continue;
                }

                // Check for existing comment
                $existing = TeacherComment::where('student_id', $commentData['student_id'])
                    ->where('teacher_id', $teacher->id)
                    ->where('academic_term_id', $request->academic_term_id)
                    ->where('comment_type', $request->comment_type)
                    ->when($request->subject_id, function ($q) use ($request) {
                        return $q->where('subject_id', $request->subject_id);
                    })
                    ->exists();

                if ($existing) {
                    $skipped++;
                    continue;
                }

                TeacherComment::create([
                    'student_id' => $commentData['student_id'],
                    'teacher_id' => $teacher->id,
                    'academic_term_id' => $request->academic_term_id,
                    'subject_id' => $request->subject_id,
                    'comment_type' => $request->comment_type,
                    'comment' => $commentData['comment'],
                    'recommendation' => $commentData['recommendation'] ?? null,
                    'conduct_grade' => $commentData['conduct_grade'] ?? null,
                    'effort_grade' => $commentData['effort_grade'] ?? null,
                    'attendance_rating' => $commentData['attendance_rating'] ?? null,
                ]);

                $created++;
            }

            DB::commit();

            return redirect()->route('teacher-comments.index')
                           ->with('success', "Bulk operation completed. Created: {$created}, Skipped: {$skipped}");

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                           ->with('error', 'Error during bulk creation: ' . $e->getMessage())
                           ->withInput();
        }
    }

    /**
     * Remove the specified teacher comment.
     */
    public function destroy(TeacherComment $teacherComment): RedirectResponse
    {
        $teacher = Auth::user()->teacher;
        
        // Ensure teacher owns this comment
        if ($teacherComment->teacher_id !== $teacher->id) {
            abort(403);
        }
        
        $teacherComment->delete();
        
        return redirect()->route('teacher-comments.index')
                       ->with('success', 'Teacher comment deleted successfully.');
    }
} 