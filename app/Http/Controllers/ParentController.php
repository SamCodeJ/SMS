<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class ParentController extends Controller
{
    /**
     * Display the parent's children information
     */
    public function children(): View
    {
        $children = collect();
        
        try {
            // Get the authenticated user's children
            $children = Auth::user()->children ?? collect();
        } catch (\Exception $e) {
            // Handle any errors gracefully
            $children = collect();
        }
        
        return view('parent.children', compact('children'));
    }

    /**
     * Show a child's full profile for the parent
     */
    public function showChild($studentId): View
    {
        $parent = Auth::user();
        
        // Verify this parent has access to this student
        $student = $parent->children()->with([
            'user',
            'schoolClass',
            'parentRelationships.parent',
            'grades.subject',
            'grades.academicTerm',
            'feePayments.academicTerm'
        ])->findOrFail($studentId);

        // Get recent grades
        $recentGrades = $student->grades()
            ->with(['subject', 'academicTerm'])
            ->orderBy('assessment_date', 'desc')
            ->limit(10)
            ->get();

        // Get fee status for current term
        $currentTerm = \App\Models\AcademicTerm::where('is_current', true)->first();
        $currentTermFees = $currentTerm ? 
            $student->feePayments()->where('academic_term_id', $currentTerm->id)->first() : null;

        return view('parent.child-profile', compact('student', 'recentGrades', 'currentTermFees'));
    }
} 