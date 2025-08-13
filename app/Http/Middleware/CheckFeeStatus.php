<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use App\Models\Student;
use App\Models\AcademicTerm;

class CheckFeeStatus
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $type = 'academic'): Response|JsonResponse|RedirectResponse
    {
        $user = $request->user();
        
        if (!$user || !$user->hasRole('student')) {
            return $next($request);
        }

        $student = Student::where('user_id', $user->id)->first();
        
        if (!$student) {
            return $next($request);
        }

        try {
            $currentTerm = AcademicTerm::current()->first();
        } catch (\Exception $e) {
            // If there's an error fetching current term, allow access
            return $next($request);
        }
        
        if (!$currentTerm) {
            return $next($request);
        }

        // Check if student has any overdue fees that restrict access
        try {
            $restrictingPayments = $student->feePayments()
                ->where('academic_term_id', $currentTerm->id)
                ->where('restrict_academic_access', true)
                ->where('status', '!=', 'paid')
                ->where('balance', '>', 0)
                ->where('due_date', '<', now())
                ->get();
        } catch (\Exception $e) {
            // If there's an error (e.g., missing columns), allow access
            return $next($request);
        }

        if ($restrictingPayments->isNotEmpty()) {
            $totalOutstanding = $restrictingPayments->sum('balance');
            
            switch ($type) {
                case 'academic':
                    return $this->handleAcademicRestriction($request, $restrictingPayments, $totalOutstanding);
                case 'results':
                    return $this->handleResultsRestriction($request, $restrictingPayments, $totalOutstanding);
                case 'certificates':
                    return $this->handleCertificatesRestriction($request, $restrictingPayments, $totalOutstanding);
                default:
                    return $this->handleGeneralRestriction($request, $restrictingPayments, $totalOutstanding);
            }
        }

        return $next($request);
    }

    /**
     * Handle academic resource access restriction.
     */
    protected function handleAcademicRestriction(Request $request, $payments, float $totalOutstanding): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'error' => 'Academic access restricted due to outstanding fees',
                'message' => "You have outstanding fees totaling $" . number_format($totalOutstanding, 2) . 
                           ". Please settle your fees to access academic resources.",
                'outstanding_amount' => $totalOutstanding,
                'payment_url' => route('students.fees'),
            ], 402); // 402 Payment Required
        }

        return redirect()->route('students.fees')
            ->with('error', "Academic access is restricted due to outstanding fees totaling $" . 
                          number_format($totalOutstanding, 2) . ". Please settle your fees to continue.");
    }

    /**
     * Handle results access restriction.
     */
    protected function handleResultsRestriction(Request $request, $payments, float $totalOutstanding): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'error' => 'Results access restricted due to outstanding fees',
                'message' => "You cannot view your results until outstanding fees of $" . 
                           number_format($totalOutstanding, 2) . " are settled.",
                'outstanding_amount' => $totalOutstanding,
                'payment_url' => route('students.fees'),
            ], 402);
        }

        return redirect()->route('students.fees')
            ->with('error', "You cannot view your results until outstanding fees of $" . 
                          number_format($totalOutstanding, 2) . " are settled.");
    }

    /**
     * Handle certificates access restriction.
     */
    protected function handleCertificatesRestriction(Request $request, $payments, float $totalOutstanding): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'error' => 'Certificate access restricted due to outstanding fees',
                'message' => "You cannot download certificates until outstanding fees of $" . 
                           number_format($totalOutstanding, 2) . " are settled.",
                'outstanding_amount' => $totalOutstanding,
                'payment_url' => route('students.fees'),
            ], 402);
        }

        return redirect()->route('students.fees')
            ->with('error', "You cannot download certificates until outstanding fees of $" . 
                          number_format($totalOutstanding, 2) . " are settled.");
    }

    /**
     * Handle general access restriction.
     */
    protected function handleGeneralRestriction(Request $request, $payments, float $totalOutstanding): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'error' => 'Access restricted due to outstanding fees',
                'message' => "You have outstanding fees totaling $" . number_format($totalOutstanding, 2) . 
                           ". Please settle your fees to access this resource.",
                'outstanding_amount' => $totalOutstanding,
                'payment_url' => route('students.fees'),
            ], 402);
        }

        return redirect()->route('students.fees')
            ->with('error', "Access is restricted due to outstanding fees totaling $" . 
                          number_format($totalOutstanding, 2) . ". Please settle your fees to continue.");
    }
} 