<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\School;
use App\Models\ClassSubject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class SubjectController extends Controller
{
    /**
     * Display a listing of subjects with search and filtering.
     */
    public function index(Request $request): View
    {
        $query = Subject::with(['school']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->get('type'));
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->get('status'));
        }

        // Filter by school for super admin
        if ($request->filled('school_id') && Auth::user()->hasRole('super_admin')) {
            $query->where('school_id', $request->get('school_id'));
        } else {
            // Regular users only see subjects from their school
            $query->where('school_id', Auth::user()->school_id);
        }

        $subjects = $query->orderBy('name')->paginate(20);

        // Get filter options
        $schools = Auth::user()->hasRole('super_admin') ? School::orderBy('name')->get() : collect();
        $types = ['core', 'elective', 'extra_curricular'];
        $statuses = ['active', 'inactive'];

        return view('subjects.index', compact('subjects', 'schools', 'types', 'statuses'));
    }

    /**
     * Show the form for creating a new subject.
     */
    public function create(): View
    {
        $schools = Auth::user()->hasRole('super_admin') ? School::orderBy('name')->get() : collect();
        $types = ['core', 'elective', 'extra_curricular'];
        $statuses = ['active', 'inactive'];

        return view('subjects.create', compact('schools', 'types', 'statuses'));
    }

    /**
     * Store a newly created subject in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:1000',
            'credit_hours' => 'required|integer|min:1|max:10',
            'type' => 'required|in:core,elective,extra_curricular',
            'status' => 'required|in:active,inactive',
            'school_id' => Auth::user()->hasRole('super_admin') ? 'required|exists:schools,id' : 'nullable',
        ]);

        $data = $request->only(['name', 'code', 'description', 'credit_hours', 'type', 'status']);
        
        // Set school_id based on user role
        if (Auth::user()->hasRole('super_admin')) {
            $data['school_id'] = $request->school_id;
        } else {
            $data['school_id'] = Auth::user()->school_id;
        }

        // Validate unique code within school if provided
        if ($request->filled('code')) {
            $existingSubject = Subject::where('school_id', $data['school_id'])
                                     ->where('code', $request->code)
                                     ->first();
            if ($existingSubject) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['code' => 'Subject code already exists in this school.']);
            }
        }

        Subject::create($data);

        // Handle "Create & Add Another" functionality
        if ($request->get('action') === 'create_and_new') {
            return redirect()->route('subjects.create')
                ->with('success', 'Subject created successfully. You can add another subject below.');
        }

        return redirect()->route('subjects.index')
            ->with('success', 'Subject created successfully.');
    }

    /**
     * Display the specified subject.
     */
    public function show(Subject $subject): View
    {
        $subject->load(['school', 'classes', 'grades', 'timetables']);
        
        // Get statistics
        $totalClasses = $subject->classes()->count();
        $totalStudents = $subject->classes()
            ->withCount('students')
            ->get()
            ->sum('students_count');
        $totalGrades = $subject->grades()->count();
        $averageGrade = $subject->grades()->avg('percentage');
        
        return view('subjects.show', compact(
            'subject', 
            'totalClasses', 
            'totalStudents', 
            'totalGrades', 
            'averageGrade'
        ));
    }

    /**
     * Show the form for editing the specified subject.
     */
    public function edit(Subject $subject): View
    {
        $schools = Auth::user()->hasRole('super_admin') ? School::orderBy('name')->get() : collect();
        $types = ['core', 'elective', 'extra_curricular'];
        $statuses = ['active', 'inactive'];

        return view('subjects.edit', compact('subject', 'schools', 'types', 'statuses'));
    }

    /**
     * Update the specified subject in storage.
     */
    public function update(Request $request, Subject $subject): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:1000',
            'credit_hours' => 'required|integer|min:1|max:10',
            'type' => 'required|in:core,elective,extra_curricular',
            'status' => 'required|in:active,inactive',
            'school_id' => Auth::user()->hasRole('super_admin') ? 'required|exists:schools,id' : 'nullable',
        ]);

        $data = $request->only(['name', 'code', 'description', 'credit_hours', 'type', 'status']);
        
        // Set school_id based on user role
        if (Auth::user()->hasRole('super_admin')) {
            $data['school_id'] = $request->school_id;
        }

        // Validate unique code within school if provided and changed
        if ($request->filled('code') && $request->code !== $subject->code) {
            $existingSubject = Subject::where('school_id', $data['school_id'] ?? $subject->school_id)
                                     ->where('code', $request->code)
                                     ->where('id', '!=', $subject->id)
                                     ->first();
            if ($existingSubject) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['code' => 'Subject code already exists in this school.']);
            }
        }

        $subject->update($data);

        return redirect()->route('subjects.index')
            ->with('success', 'Subject updated successfully.');
    }

    /**
     * Remove the specified subject from storage.
     */
    public function destroy(Subject $subject): RedirectResponse
    {
        // Check if subject has any dependencies
        $hasClasses = $subject->classes()->exists();
        $hasGrades = $subject->grades()->exists();
        $hasTimetables = $subject->timetables()->exists();

        if ($hasClasses || $hasGrades || $hasTimetables) {
            return redirect()->route('subjects.index')
                ->with('error', 'Cannot delete subject. It is assigned to classes, has grades, or appears in timetables.');
        }

        $subject->delete();

        return redirect()->route('subjects.index')
            ->with('success', 'Subject deleted successfully.');
    }

    /**
     * Get subjects for AJAX requests (used in other forms).
     */
    public function getSubjects(Request $request)
    {
        $schoolId = $request->get('school_id', Auth::user()->school_id);
        
        $subjects = Subject::where('school_id', $schoolId)
                          ->where('status', 'active')
                          ->orderBy('name')
                          ->get(['id', 'name', 'code']);

        return response()->json($subjects);
    }
} 