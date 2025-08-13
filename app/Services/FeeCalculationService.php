<?php

namespace App\Services;

use App\Models\FeeType;
use App\Models\FeeStructure;
use App\Models\FeeAssignment;
use App\Models\Student;
use App\Models\AcademicTerm;
use App\Models\SchoolClass;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class FeeCalculationService
{
    /**
     * Calculate fee amount for a student based on fee structure and context.
     */
    public function calculateFeeAmount(FeeStructure $feeStructure, Student $student, array $context = []): float
    {
        $feeType = $feeStructure->feeType;
        $baseAmount = $feeStructure->amount;

        // Apply fee type calculation rules if any
        if ($feeType->hasCalculationRules()) {
            $studentContext = $this->buildStudentContext($student, $context);
            $baseAmount = $feeType->calculateAmount($studentContext);
        }

        // Apply early payment discount if applicable
        if ($feeStructure->isEarlyPaymentDiscountValid()) {
            $baseAmount -= $feeStructure->calculateDiscountAmount();
        }

        return max(0, $baseAmount);
    }

    /**
     * Build student context for fee calculations.
     */
    protected function buildStudentContext(Student $student, array $additionalContext = []): array
    {
        $context = [
            'student_id' => $student->id,
            'class_id' => $student->class_id,
            'school_id' => $student->school_id,
            'enrollment_date' => $student->enrollment_date,
            'student_type' => $student->student_type ?? 'regular',
            'boarding_status' => $student->boarding_status ?? 'day',
            'transport_required' => $student->transport_required ?? false,
            'previous_balance' => $this->getPreviousBalance($student),
            'sibling_count' => $this->getSiblingCount($student),
            'parent_staff' => $this->isParentStaff($student),
        ];

        return array_merge($context, $additionalContext);
    }

    /**
     * Get previous balance for a student.
     */
    protected function getPreviousBalance(Student $student): float
    {
        return $student->feePayments()
            ->where('status', '!=', 'paid')
            ->sum('balance');
    }

    /**
     * Get sibling count for potential discounts.
     */
    protected function getSiblingCount(Student $student): int
    {
        return Student::where('parent_id', $student->parent_id)
            ->where('id', '!=', $student->id)
            ->count();
    }

    /**
     * Check if parent is staff member.
     */
    protected function isParentStaff(Student $student): bool
    {
        // This would need to be implemented based on your staff model
        return false;
    }

    /**
     * Create fee assignments for students in a class.
     */
    public function createFeeAssignmentsForClass(
        SchoolClass $class,
        FeeStructure $feeStructure,
        array $options = []
    ): Collection {
        $assignments = collect();
        $students = $class->students()->active()->get();

        foreach ($students as $student) {
            $assignment = $this->createFeeAssignment($student, $feeStructure, $options);
            $assignments->push($assignment);
        }

        return $assignments;
    }

    /**
     * Create fee assignment for a student.
     */
    public function createFeeAssignment(
        Student $student,
        FeeStructure $feeStructure,
        array $options = []
    ): FeeAssignment {
        // Check for existing assignment for this student and fee structure
        $assignment = \App\Models\FeeAssignment::where('student_id', $student->id)
            ->where('fee_structure_id', $feeStructure->id)
            ->first();

        $calculatedAmount = $this->calculateFeeAmount($feeStructure, $student, $options);

        if (!$assignment) {
            $assignment = new \App\Models\FeeAssignment();
            $assignment->student_id = $student->id;
            $assignment->fee_structure_id = $feeStructure->id;
            $assignment->assigned_by = auth()->id();
        }

        $assignment->custom_amount = $calculatedAmount != $feeStructure->amount ? $calculatedAmount : null;
        $assignment->discount_amount = $options['discount_amount'] ?? 0;
        $assignment->waiver_amount = $options['waiver_amount'] ?? 0;
        $assignment->discount_reason = $options['discount_reason'] ?? null;
        $assignment->waiver_reason = $options['waiver_reason'] ?? null;
        $assignment->custom_due_date = $options['custom_due_date'] ?? null;
        $assignment->save();

        // Create or update corresponding fee payment
        $assignment->createOrUpdateFeePayment();

        return $assignment;
    }

    /**
     * Bulk create fee assignments for multiple students.
     */
    public function bulkCreateFeeAssignments(
        Collection $students,
        FeeStructure $feeStructure,
        array $options = []
    ): Collection {
        $assignments = collect();

        foreach ($students as $student) {
            $assignment = $this->createFeeAssignment($student, $feeStructure, $options);
            $assignments->push($assignment);
        }

        return $assignments;
    }

    /**
     * Apply bulk discount to fee assignments.
     */
    public function applyBulkDiscount(
        Collection $assignments,
        float $discountAmount,
        string $reason = null
    ): void {
        foreach ($assignments as $assignment) {
            $assignment->applyDiscount($discountAmount, $reason);
        }
    }

    /**
     * Apply bulk waiver to fee assignments.
     */
    public function applyBulkWaiver(
        Collection $assignments,
        float $waiverAmount,
        string $reason = null
    ): void {
        foreach ($assignments as $assignment) {
            $assignment->applyWaiver($waiverAmount, $reason);
        }
    }

    /**
     * Calculate total fees for a student in a term.
     */
    public function calculateTotalFeesForStudent(Student $student, AcademicTerm $term): array
    {
        $feePayments = $student->feePayments()
            ->where('academic_term_id', $term->id)
            ->with(['feeAssignment.feeStructure.feeType'])
            ->get();

        $summary = [
            'total_due' => 0,
            'total_paid' => 0,
            'total_balance' => 0,
            'total_discount' => 0,
            'total_waiver' => 0,
            'total_late_fee' => 0,
            'fees_by_category' => [],
        ];

        foreach ($feePayments as $payment) {
            $category = $payment->fee_category;
            
            if (!isset($summary['fees_by_category'][$category])) {
                $summary['fees_by_category'][$category] = [
                    'amount_due' => 0,
                    'amount_paid' => 0,
                    'balance' => 0,
                    'discount' => 0,
                    'waiver' => 0,
                    'late_fee' => 0,
                ];
            }

            $summary['total_due'] += $payment->amount_due;
            $summary['total_paid'] += $payment->amount_paid;
            $summary['total_balance'] += $payment->balance;
            $summary['total_discount'] += $payment->discount_amount;
            $summary['total_waiver'] += $payment->waiver_amount;
            $summary['total_late_fee'] += $payment->late_fee;

            $summary['fees_by_category'][$category]['amount_due'] += $payment->amount_due;
            $summary['fees_by_category'][$category]['amount_paid'] += $payment->amount_paid;
            $summary['fees_by_category'][$category]['balance'] += $payment->balance;
            $summary['fees_by_category'][$category]['discount'] += $payment->discount_amount;
            $summary['fees_by_category'][$category]['waiver'] += $payment->waiver_amount;
            $summary['fees_by_category'][$category]['late_fee'] += $payment->late_fee;
        }

        return $summary;
    }

    /**
     * Generate fee structure for a new academic term.
     */
    public function generateFeeStructuresForTerm(
        AcademicTerm $term,
        AcademicTerm $previousTerm = null,
        array $options = []
    ): Collection {
        $structures = collect();
        $school = $term->school;
        $feeTypes = FeeType::bySchool($school->id)->active()->get();

        foreach ($feeTypes as $feeType) {
            if ($feeType->is_recurring || $options['include_non_recurring'] ?? false) {
                $classes = $school->classes;
                
                foreach ($classes as $class) {
                    $structure = $this->createFeeStructure($term, $feeType, $class, $previousTerm, $options);
                    $structures->push($structure);
                }
            }
        }

        return $structures;
    }

    /**
     * Create fee structure for a term, fee type, and class.
     */
    protected function createFeeStructure(
        AcademicTerm $term,
        FeeType $feeType,
        SchoolClass $class,
        AcademicTerm $previousTerm = null,
        array $options = []
    ): FeeStructure {
        $structure = new FeeStructure();
        $structure->school_id = $term->school_id;
        $structure->academic_term_id = $term->id;
        $structure->fee_type_id = $feeType->id;
        $structure->school_class_id = $class->id;
        
        // Calculate amount based on previous term or default
        $structure->amount = $this->calculateStructureAmount($feeType, $class, $previousTerm, $options);
        
        // Set due date
        $structure->due_date = $options['due_date'] ?? $this->calculateDueDate($term, $feeType);
        
        // Set other properties
        $structure->allow_partial_payment = $options['allow_partial_payment'] ?? true;
        $structure->late_fee_rate = $options['late_fee_rate'] ?? 5.0;
        $structure->late_fee_grace_days = $options['late_fee_grace_days'] ?? 7;
        $structure->discount_rate = $options['discount_rate'] ?? 0;
        $structure->discount_days = $options['discount_days'] ?? 0;
        $structure->description = $options['description'] ?? $feeType->description;
        
        $structure->save();

        return $structure;
    }

    /**
     * Calculate fee structure amount.
     */
    protected function calculateStructureAmount(
        FeeType $feeType,
        SchoolClass $class,
        AcademicTerm $previousTerm = null,
        array $options = []
    ): float {
        $baseAmount = $feeType->default_amount ?? 0;

        // Apply inflation adjustment if specified
        if ($options['inflation_rate'] ?? 0) {
            $baseAmount *= (1 + $options['inflation_rate'] / 100);
        }

        // Apply class-based adjustments
        if ($options['class_adjustments'][$class->id] ?? 0) {
            $baseAmount += $options['class_adjustments'][$class->id];
        }

        return $baseAmount;
    }

    /**
     * Calculate due date for a fee structure.
     */
    protected function calculateDueDate(AcademicTerm $term, FeeType $feeType): Carbon
    {
        $termStart = $term->start_date;
        
        return match($feeType->category) {
            'academic' => $termStart->addWeeks(2),
            'transport' => $termStart->addDays(10),
            'boarding' => $termStart->addDays(5),
            'meals' => $termStart->addDays(5),
            default => $termStart->addWeeks(1),
        };
    }

    /**
     * Process late fee calculations for overdue payments.
     */
    public function processLateFees(AcademicTerm $term = null): int
    {
        $query = \App\Models\FeePayment::query()
            ->where('status', '!=', 'paid')
            ->where('balance', '>', 0)
            ->where('auto_calculate_late_fee', true)
            ->where('due_date', '<', now());

        if ($term) {
            $query->where('academic_term_id', $term->id);
        }

        $overduePayments = $query->get();
        $processedCount = 0;

        foreach ($overduePayments as $payment) {
            $payment->applyLateFee();
            $processedCount++;
        }

        return $processedCount;
    }

    /**
     * Generate fee report for a term.
     */
    public function generateFeeReport(AcademicTerm $term): array
    {
        $payments = \App\Models\FeePayment::where('academic_term_id', $term->id)
            ->with(['student', 'feeAssignment.feeStructure.feeType'])
            ->get();

        $report = [
            'term' => $term->name,
            'total_students' => $payments->pluck('student_id')->unique()->count(),
            'total_amount_due' => $payments->sum('amount_due'),
            'total_amount_paid' => $payments->sum('amount_paid'),
            'total_balance' => $payments->sum('balance'),
            'total_discount' => $payments->sum('discount_amount'),
            'total_waiver' => $payments->sum('waiver_amount'),
            'total_late_fee' => $payments->sum('late_fee'),
            'collection_rate' => 0,
            'by_status' => [],
            'by_category' => [],
            'by_class' => [],
        ];

        // Calculate collection rate
        if ($report['total_amount_due'] > 0) {
            $report['collection_rate'] = ($report['total_amount_paid'] / $report['total_amount_due']) * 100;
        }

        // Group by status
        $report['by_status'] = $payments->groupBy('status')->map(function ($group) {
            return [
                'count' => $group->count(),
                'amount_due' => $group->sum('amount_due'),
                'amount_paid' => $group->sum('amount_paid'),
                'balance' => $group->sum('balance'),
            ];
        });

        // Group by category
        $report['by_category'] = $payments->groupBy('fee_category')->map(function ($group) {
            return [
                'count' => $group->count(),
                'amount_due' => $group->sum('amount_due'),
                'amount_paid' => $group->sum('amount_paid'),
                'balance' => $group->sum('balance'),
            ];
        });

        // Group by class
        $report['by_class'] = $payments->groupBy('student.class_id')->map(function ($group) {
            return [
                'count' => $group->count(),
                'amount_due' => $group->sum('amount_due'),
                'amount_paid' => $group->sum('amount_paid'),
                'balance' => $group->sum('balance'),
            ];
        });

        return $report;
    }
} 