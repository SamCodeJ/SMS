<?php

namespace App\Http\Controllers;

use App\Models\FeeType;
use App\Models\FeeStructure;
use App\Models\FeeAssignment;
use App\Models\FeePayment;
use App\Models\Student;
use App\Models\AcademicTerm;
use App\Models\SchoolClass;
use App\Services\FeeCalculationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class FeeManagementController extends Controller
{
    protected FeeCalculationService $feeCalculationService;

    public function __construct(FeeCalculationService $feeCalculationService)
    {
        $this->feeCalculationService = $feeCalculationService;
    }

    /**
     * Display fee management dashboard.
     */
    public function index(): View
    {
        $currentTerm = AcademicTerm::current()->first();
        
        $stats = [
            'total_fees_due' => FeePayment::where('academic_term_id', $currentTerm->id)->sum('amount_due'),
            'total_fees_paid' => FeePayment::where('academic_term_id', $currentTerm->id)->sum('amount_paid'),
            'total_outstanding' => FeePayment::where('academic_term_id', $currentTerm->id)->sum('balance'),
            'overdue_payments' => FeePayment::overdue()->count(),
            'pending_payments' => FeePayment::pending()->count(),
            'completed_payments' => FeePayment::paid()->count(),
        ];

        $recentPayments = FeePayment::with(['student', 'academicTerm'])
            ->where('academic_term_id', $currentTerm->id)
            ->orderBy('updated_at', 'desc')
            ->take(10)
            ->get();

        return view('fee-management.index', compact('stats', 'recentPayments', 'currentTerm'));
    }

    /**
     * Display fee types management.
     */
    public function feeTypes(): View
    {
        $feeTypes = FeeType::with(['feeStructures'])
            ->bySchool(auth()->user()->school_id)
            ->paginate(20);

        return view('fee-management.fee-types', compact('feeTypes'));
    }

    /**
     * Store a new fee type.
     */
    public function storeFeeType(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:fee_types,code',
            'category' => 'required|string|in:academic,transport,boarding,meals,books,activities,miscellaneous',
            'default_amount' => 'nullable|numeric|min:0',
            'is_mandatory' => 'boolean',
            'is_recurring' => 'boolean',
            'description' => 'nullable|string',
        ]);

        FeeType::create([
            'school_id' => auth()->user()->school_id,
            'name' => $request->name,
            'code' => $request->code,
            'category' => $request->category,
            'default_amount' => $request->default_amount,
            'is_mandatory' => $request->boolean('is_mandatory', true),
            'is_recurring' => $request->boolean('is_recurring', true),
            'description' => $request->description,
        ]);

        return redirect()->route('fee-management.fee-types')
            ->with('success', 'Fee type created successfully.');
    }

    /**
     * Display fee structures management.
     */
    public function feeStructures(): View
    {
        $currentTerm = AcademicTerm::current()->first();
        
        if ($currentTerm) {
            $feeStructures = FeeStructure::with(['feeType', 'schoolClass', 'academicTerm'])
                ->bySchool(auth()->user()->school_id)
                ->byAcademicTerm($currentTerm->id)
                ->paginate(20);
        } else {
            // Create empty paginated result when no current term
            $feeStructures = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 20);
        }

        $feeTypes = FeeType::bySchool(auth()->user()->school_id)->active()->get();
        $classes = SchoolClass::bySchool(auth()->user()->school_id)->get();

        return view('fee-management.fee-structures', compact('feeStructures', 'feeTypes', 'classes', 'currentTerm'));
    }

    /**
     * Store a new fee structure.
     */
    public function storeFeeStructure(Request $request): RedirectResponse
    {
        $request->validate([
            'fee_type_id' => 'required|exists:fee_types,id',
            'school_class_id' => 'nullable|exists:classes,id',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'required|date',
            'allow_partial_payment' => 'boolean',
            'late_fee_rate' => 'nullable|numeric|min:0|max:100',
            'late_fee_grace_days' => 'nullable|integer|min:0',
            'discount_rate' => 'nullable|numeric|min:0|max:100',
            'discount_days' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
        ]);

        $currentTerm = AcademicTerm::current()->first();

        if (!$currentTerm) {
            return redirect()->route('fee-management.fee-structures')
                ->with('error', 'No current academic term found. Please set a current academic term first.');
        }

        FeeStructure::create([
            'school_id' => auth()->user()->school_id,
            'academic_term_id' => $currentTerm->id,
            'fee_type_id' => $request->fee_type_id,
            'school_class_id' => $request->school_class_id,
            'amount' => $request->amount,
            'due_date' => $request->due_date,
            'allow_partial_payment' => $request->boolean('allow_partial_payment', true),
            'late_fee_rate' => $request->late_fee_rate ?? 0,
            'late_fee_grace_days' => $request->late_fee_grace_days ?? 0,
            'discount_rate' => $request->discount_rate ?? 0,
            'discount_days' => $request->discount_days ?? 0,
            'description' => $request->description,
        ]);

        return redirect()->route('fee-management.fee-structures')
            ->with('success', 'Fee structure created successfully.');
    }

    /**
     * Display fee assignments management.
     */
    public function feeAssignments(): View
    {
        $currentTerm = AcademicTerm::current()->first();
        $feeAssignments = FeeAssignment::with(['student', 'feeStructure.feeType', 'feePayment'])
            ->whereHas('feeStructure', function ($query) use ($currentTerm) {
                $query->where('academic_term_id', $currentTerm->id);
            })
            ->paginate(20);

        // Updated logic: count all students, not by academic_term_id
        $feeStructuresCount = 0;
        $studentsCount = 0;
        $feeStructures = collect();
        $students = collect();
        $classes = collect();
        if ($currentTerm) {
            $feeStructures = \App\Models\FeeStructure::where('academic_term_id', $currentTerm->id)->get();
            $feeStructuresCount = $feeStructures->count();
            $students = \App\Models\Student::with('user')->get();
            $studentsCount = $students->count();
            $classes = \App\Models\SchoolClass::orderBy('name')->get();
        }

        return view('fee-management.fee-assignments', compact('feeAssignments', 'currentTerm', 'feeStructuresCount', 'studentsCount', 'feeStructures', 'students', 'classes'));
    }

    /**
     * Bulk assign fees to students.
     */
    public function bulkAssignFees(Request $request): JsonResponse
    {
        $request->validate([
            'fee_structure_id' => 'required|exists:fee_structures,id',
            'student_ids' => 'array',
            'student_ids.*' => 'exists:students,id',
            'class_ids' => 'array',
            'class_ids.*' => 'exists:classes,id',
            'discount_amount' => 'nullable|numeric|min:0',
            'discount_reason' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $feeStructure = FeeStructure::findOrFail($request->fee_structure_id);
            $studentIds = $request->input('student_ids', []);
            $classIds = $request->input('class_ids', []);
            if (!empty($classIds)) {
                $classStudentIds = \App\Models\Student::whereIn('class_id', $classIds)->pluck('id')->toArray();
                $studentIds = array_unique(array_merge($studentIds, $classStudentIds));
            }
            $students = \App\Models\Student::whereIn('id', $studentIds)->get();

            $options = [
                'discount_amount' => $request->discount_amount ?? 0,
                'discount_reason' => $request->discount_reason,
            ];

            $assignments = $this->feeCalculationService->bulkCreateFeeAssignments(
                $students,
                $feeStructure,
                $options
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Successfully assigned fees to {$assignments->count()} students.",
                'data' => $assignments->pluck('id'),
            ]);
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json([
                'success' => false,
                'message' => 'Failed to assign fees: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Apply bulk discount to fee assignments.
     */
    public function bulkApplyDiscount(Request $request): JsonResponse
    {
        $request->validate([
            'assignment_ids' => 'required|array',
            'assignment_ids.*' => 'exists:fee_assignments,id',
            'discount_amount' => 'required|numeric|min:0',
            'discount_reason' => 'required|string',
        ]);

        DB::beginTransaction();

        try {
            $assignments = FeeAssignment::whereIn('id', $request->assignment_ids)->get();

            $this->feeCalculationService->applyBulkDiscount(
                $assignments,
                $request->discount_amount,
                $request->discount_reason
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Successfully applied discount to {$assignments->count()} assignments.",
            ]);
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json([
                'success' => false,
                'message' => 'Failed to apply discount: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Apply bulk waiver to fee assignments.
     */
    public function bulkApplyWaiver(Request $request): JsonResponse
    {
        $request->validate([
            'assignment_ids' => 'required|array',
            'assignment_ids.*' => 'exists:fee_assignments,id',
            'waiver_amount' => 'required|numeric|min:0',
            'waiver_reason' => 'required|string',
        ]);

        DB::beginTransaction();

        try {
            $assignments = FeeAssignment::whereIn('id', $request->assignment_ids)->get();

            $this->feeCalculationService->applyBulkWaiver(
                $assignments,
                $request->waiver_amount,
                $request->waiver_reason
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Successfully applied waiver to {$assignments->count()} assignments.",
            ]);
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json([
                'success' => false,
                'message' => 'Failed to apply waiver: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display outstanding fees.
     */
    public function outstandingFees(): View
    {
        $currentTerm = AcademicTerm::current()->first();
        
        $outstandingFees = FeePayment::with(['student', 'feeAssignment.feeStructure.feeType'])
            ->where('academic_term_id', $currentTerm->id)
            ->withOutstandingBalance()
            ->orderBy('due_date', 'asc')
            ->paginate(20);

        return view('fee-management.outstanding-fees', compact('outstandingFees', 'currentTerm'));
    }

    /**
     * Display overdue fees.
     */
    public function overdueFees(): View
    {
        $currentTerm = AcademicTerm::current()->first();
        
        $overdueFees = FeePayment::with(['student', 'feeAssignment.feeStructure.feeType'])
            ->where('academic_term_id', $currentTerm->id)
            ->overdue()
            ->orderBy('due_date', 'asc')
            ->paginate(20);

        return view('fee-management.overdue-fees', compact('overdueFees', 'currentTerm'));
    }

    /**
     * Generate fee structures for a new term.
     */
    public function generateFeeStructures(Request $request): JsonResponse
    {
        $request->validate([
            'academic_term_id' => 'required|exists:academic_terms,id',
            'copy_from_term_id' => 'nullable|exists:academic_terms,id',
            'inflation_rate' => 'nullable|numeric|min:0|max:100',
            'include_non_recurring' => 'boolean',
        ]);

        DB::beginTransaction();

        try {
            $term = AcademicTerm::findOrFail($request->academic_term_id);
            $previousTerm = $request->copy_from_term_id 
                ? AcademicTerm::findOrFail($request->copy_from_term_id)
                : null;

            $options = [
                'inflation_rate' => $request->inflation_rate ?? 0,
                'include_non_recurring' => $request->boolean('include_non_recurring', false),
            ];

            $structures = $this->feeCalculationService->generateFeeStructuresForTerm(
                $term,
                $previousTerm,
                $options
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Successfully generated {$structures->count()} fee structures for {$term->name}.",
                'data' => $structures->pluck('id'),
            ]);
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json([
                'success' => false,
                'message' => 'Failed to generate fee structures: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Process late fees for overdue payments.
     */
    public function processLateFees(Request $request): JsonResponse
    {
        $request->validate([
            'academic_term_id' => 'nullable|exists:academic_terms,id',
        ]);

        try {
            $term = $request->academic_term_id 
                ? AcademicTerm::findOrFail($request->academic_term_id)
                : null;

            $processedCount = $this->feeCalculationService->processLateFees($term);

            return response()->json([
                'success' => true,
                'message' => "Successfully processed late fees for {$processedCount} payments.",
                'processed_count' => $processedCount,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to process late fees: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get fee summary for a student.
     */
    public function getStudentFeeSummary(Request $request): JsonResponse
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'academic_term_id' => 'nullable|exists:academic_terms,id',
        ]);

        $student = Student::findOrFail($request->student_id);
        $term = $request->academic_term_id 
            ? AcademicTerm::findOrFail($request->academic_term_id)
            : AcademicTerm::current()->first();

        $summary = $this->feeCalculationService->calculateTotalFeesForStudent($student, $term);

        return response()->json([
            'success' => true,
            'data' => $summary,
        ]);
    }

    /**
     * Export fees data to CSV.
     */
    public function exportFees(Request $request): JsonResponse
    {
        $query = FeePayment::with(['student.user', 'feeType', 'academicTerm']);

        // Apply filters
        if ($request->filled('academic_term_id')) {
            $query->where('academic_term_id', $request->academic_term_id);
        }

        if ($request->filled('fee_type_id')) {
            $query->where('fee_type_id', $request->fee_type_id);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->filled('date_from')) {
            $query->where('payment_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('payment_date', '<=', $request->date_to);
        }

        $payments = $query->orderBy('payment_date', 'desc')->get();

        $csvData = [
            ['Student Name', 'Admission Number', 'Fee Type', 'Amount', 'Payment Method', 'Payment Status', 'Payment Date', 'Academic Term', 'Receipt Number', 'Created Date']
        ];

        foreach ($payments as $payment) {
            $csvData[] = [
                $payment->student->user->name,
                $payment->student->admission_number,
                $payment->feeType->name,
                number_format($payment->amount, 2),
                ucfirst(str_replace('_', ' ', $payment->payment_method)),
                ucfirst(str_replace('_', ' ', $payment->payment_status)),
                $payment->payment_date->format('Y-m-d'),
                $payment->academicTerm->name ?? 'N/A',
                $payment->receipt_number ?? 'N/A',
                $payment->created_at->format('Y-m-d H:i:s')
            ];
        }

        $filename = 'fee_payments_export_' . now()->format('Y_m_d_H_i_s') . '.csv';
        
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
     * Export fee analytics data to CSV.
     */
    public function exportAnalytics(Request $request)
    {
        $termId = $request->get('academic_term_id');
        $term = $termId ? AcademicTerm::find($termId) : AcademicTerm::current()->first();

        if (!$term) {
            return response()->json(['error' => 'No academic term found'], 400);
        }

        // Get analytics data
        $analytics = $this->getFeeAnalytics($term->id);

        $csvData = [
            ['Metric', 'Value', 'Period']
        ];

        // Add summary data
        $csvData[] = ['Total Collections', number_format($analytics['total_collections'], 2), $term->name];
        $csvData[] = ['Outstanding Amount', number_format($analytics['outstanding_amount'], 2), $term->name];
        $csvData[] = ['Collection Rate', number_format($analytics['collection_rate'], 2) . '%', $term->name];
        $csvData[] = ['Total Students', $analytics['total_students'], $term->name];
        $csvData[] = ['Students with Outstanding', $analytics['students_with_outstanding'], $term->name];

        // Add monthly breakdown
        foreach ($analytics['monthly_breakdown'] as $month => $data) {
            $csvData[] = ['', '', '']; // Empty row for separation
            $csvData[] = [$month, '', ''];
            $csvData[] = ['Collections', number_format($data['collections'], 2), $month];
            $csvData[] = ['New Outstanding', number_format($data['new_outstanding'], 2), $month];
            $csvData[] = ['Collection Rate', number_format($data['collection_rate'], 2) . '%', $month];
        }

        // Add fee type breakdown
        foreach ($analytics['fee_type_breakdown'] as $feeType => $data) {
            $csvData[] = ['', '', '']; // Empty row for separation
            $csvData[] = [$feeType, '', ''];
            $csvData[] = ['Total Assigned', number_format($data['total_assigned'], 2), $feeType];
            $csvData[] = ['Total Collected', number_format($data['total_collected'], 2), $feeType];
            $csvData[] = ['Outstanding', number_format($data['outstanding'], 2), $feeType];
            $csvData[] = ['Collection Rate', number_format($data['collection_rate'], 2) . '%', $feeType];
        }

        $filename = 'fee_analytics_export_' . now()->format('Y_m_d_H_i_s') . '.csv';
        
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
     * Export outstanding fees data to CSV.
     */
    public function exportOutstanding(Request $request)
    {
        $query = FeeAssignment::with(['student.user', 'feeType', 'academicTerm'])
            ->where('outstanding_amount', '>', 0);

        // Apply filters
        if ($request->filled('academic_term_id')) {
            $query->where('academic_term_id', $request->academic_term_id);
        }

        if ($request->filled('fee_type_id')) {
            $query->where('fee_type_id', $request->fee_type_id);
        }

        if ($request->filled('class_id')) {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('class_id', $request->class_id);
            });
        }

        if ($request->filled('days_overdue')) {
            $daysOverdue = $request->days_overdue;
            $query->where('due_date', '<=', now()->subDays($daysOverdue));
        }

        $outstandingFees = $query->orderBy('due_date', 'asc')->get();

        $csvData = [
            ['Student Name', 'Admission Number', 'Class', 'Fee Type', 'Total Amount', 'Paid Amount', 'Outstanding Amount', 'Due Date', 'Days Overdue', 'Academic Term', 'Created Date']
        ];

        foreach ($outstandingFees as $fee) {
            $daysOverdue = now()->diffInDays($fee->due_date, false);
            $csvData[] = [
                $fee->student->user->name,
                $fee->student->admission_number,
                $fee->student->class->name ?? 'N/A',
                $fee->feeType->name,
                number_format($fee->total_amount, 2),
                number_format($fee->paid_amount, 2),
                number_format($fee->outstanding_amount, 2),
                $fee->due_date->format('Y-m-d'),
                $daysOverdue > 0 ? $daysOverdue : 0,
                $fee->academicTerm->name ?? 'N/A',
                $fee->created_at->format('Y-m-d H:i:s')
            ];
        }

        $filename = 'outstanding_fees_export_' . now()->format('Y_m_d_H_i_s') . '.csv';
        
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
     * Get fee management statistics.
     */
    public function getStatistics(Request $request): JsonResponse
    {
        $request->validate([
            'academic_term_id' => 'nullable|exists:academic_terms,id',
        ]);

        $term = $request->academic_term_id 
            ? AcademicTerm::findOrFail($request->academic_term_id)
            : AcademicTerm::current()->first();

        $report = $this->feeCalculationService->generateFeeReport($term);

        return response()->json([
            'success' => true,
            'data' => $report,
        ]);
    }
} 