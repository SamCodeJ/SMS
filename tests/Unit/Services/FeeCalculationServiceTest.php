<?php

namespace Tests\Unit\Services;

use App\Services\FeeCalculationService;
use App\Models\Student;
use App\Models\FeeType;
use App\Models\FeeStructure;
use App\Models\FeePayment;
use App\Models\School;
use App\Models\SchoolClass;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;

class FeeCalculationServiceTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    private FeeCalculationService $feeCalculationService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->feeCalculationService = new FeeCalculationService();
    }

    public function test_can_calculate_total_fees_for_student(): void
    {
        $student = Student::factory()->create();
        $feeType1 = FeeType::factory()->create(['amount' => 1000]);
        $feeType2 = FeeType::factory()->create(['amount' => 500]);

        $totalFees = $this->feeCalculationService->calculateTotalFees($student, [$feeType1, $feeType2]);

        $this->assertEquals(1500, $totalFees);
    }

    public function test_can_calculate_outstanding_fees_for_student(): void
    {
        $student = Student::factory()->create();
        
        // Create fee payments
        FeePayment::factory()->create([
            'student_id' => $student->id,
            'amount' => 1000,
            'paid_amount' => 600,
            'balance' => 400,
            'status' => 'partial'
        ]);
        
        FeePayment::factory()->create([
            'student_id' => $student->id,
            'amount' => 500,
            'paid_amount' => 0,
            'balance' => 500,
            'status' => 'pending'
        ]);

        $outstandingFees = $this->feeCalculationService->calculateOutstandingFees($student);

        $this->assertEquals(900, $outstandingFees); // 400 + 500
    }

    public function test_can_calculate_overdue_fees_for_student(): void
    {
        $student = Student::factory()->create();
        
        // Create overdue fee payment
        FeePayment::factory()->create([
            'student_id' => $student->id,
            'amount' => 1000,
            'paid_amount' => 0,
            'balance' => 1000,
            'status' => 'overdue',
            'due_date' => now()->subDays(10)
        ]);

        $overdueFees = $this->feeCalculationService->calculateOverdueFees($student);

        $this->assertEquals(1000, $overdueFees);
    }

    public function test_can_calculate_fees_by_term(): void
    {
        $student = Student::factory()->create();
        $academicTerm = \App\Models\AcademicTerm::factory()->create();
        
        FeePayment::factory()->create([
            'student_id' => $student->id,
            'academic_term_id' => $academicTerm->id,
            'amount' => 1000,
            'paid_amount' => 300,
            'balance' => 700,
        ]);

        $termFees = $this->feeCalculationService->calculateFeesByTerm($student, $academicTerm);

        $this->assertEquals(1000, $termFees['total']);
        $this->assertEquals(300, $termFees['paid']);
        $this->assertEquals(700, $termFees['outstanding']);
    }

    public function test_can_calculate_late_fees(): void
    {
        $student = Student::factory()->create();
        $daysLate = 10;
        $originalAmount = 1000;
        $lateFeePercentage = 5; // 5% late fee

        $lateFees = $this->feeCalculationService->calculateLateFees($originalAmount, $daysLate, $lateFeePercentage);

        $this->assertEquals(50, $lateFees); // 5% of 1000
    }

    public function test_can_calculate_discount_for_student(): void
    {
        $student = Student::factory()->create();
        $originalAmount = 1000;
        $discountPercentage = 10; // 10% discount

        $discountAmount = $this->feeCalculationService->calculateDiscount($originalAmount, $discountPercentage);

        $this->assertEquals(100, $discountAmount); // 10% of 1000
    }

    public function test_can_calculate_installment_amount(): void
    {
        $totalAmount = 1200;
        $numberOfInstallments = 3;

        $installmentAmount = $this->feeCalculationService->calculateInstallmentAmount($totalAmount, $numberOfInstallments);

        $this->assertEquals(400, $installmentAmount); // 1200 / 3
    }

    public function test_can_calculate_monthly_fees(): void
    {
        $student = Student::factory()->create();
        $year = 2024;
        $month = 3;

        // Create fee payments for March 2024
        FeePayment::factory()->create([
            'student_id' => $student->id,
            'amount' => 500,
            'payment_date' => '2024-03-15',
        ]);

        FeePayment::factory()->create([
            'student_id' => $student->id,
            'amount' => 300,
            'payment_date' => '2024-03-20',
        ]);

        $monthlyFees = $this->feeCalculationService->calculateMonthlyFees($student, $year, $month);

        $this->assertEquals(800, $monthlyFees);
    }

    public function test_can_calculate_fees_with_scholarship(): void
    {
        $student = Student::factory()->create();
        $totalFees = 1000;
        $scholarshipPercentage = 25; // 25% scholarship

        $feesAfterScholarship = $this->feeCalculationService->calculateFeesWithScholarship($totalFees, $scholarshipPercentage);

        $this->assertEquals(750, $feesAfterScholarship); // 1000 - 25% = 750
    }

    public function test_can_calculate_refund_amount(): void
    {
        $student = Student::factory()->create();
        $paidAmount = 1000;
        $refundPercentage = 80; // 80% refund policy

        $refundAmount = $this->feeCalculationService->calculateRefundAmount($paidAmount, $refundPercentage);

        $this->assertEquals(800, $refundAmount); // 80% of 1000
    }

    public function test_can_calculate_fees_for_transferred_student(): void
    {
        $student = Student::factory()->create();
        $transferDate = now()->subDays(15);
        $monthlyFee = 1000;
        $daysInMonth = 30;

        $proRatedFee = $this->feeCalculationService->calculateProRatedFee($monthlyFee, $transferDate, $daysInMonth);

        $this->assertEquals(500, $proRatedFee); // 15/30 * 1000
    }

    public function test_can_calculate_bulk_payment_discount(): void
    {
        $student = Student::factory()->create();
        $totalAmount = 10000;
        $bulkDiscountPercentage = 5; // 5% discount for bulk payment

        $discountAmount = $this->feeCalculationService->calculateBulkPaymentDiscount($totalAmount, $bulkDiscountPercentage);

        $this->assertEquals(500, $discountAmount); // 5% of 10000
    }

    public function test_can_calculate_sibling_discount(): void
    {
        $school = School::factory()->create();
        $parent = \App\Models\User::factory()->create(['role' => 'parent']);
        
        // Create multiple students with same parent
        $student1 = Student::factory()->create(['school_id' => $school->id]);
        $student2 = Student::factory()->create(['school_id' => $school->id]);
        $student3 = Student::factory()->create(['school_id' => $school->id]);

        $siblings = [$student1, $student2, $student3];
        $baseFee = 1000;
        $siblingDiscountPercentage = 10; // 10% discount for siblings

        $discountedFees = $this->feeCalculationService->calculateSiblingDiscount($siblings, $baseFee, $siblingDiscountPercentage);

        // First child pays full fee, others get discount
        $this->assertEquals(1000, $discountedFees[0]); // First child
        $this->assertEquals(900, $discountedFees[1]); // Second child with discount
        $this->assertEquals(900, $discountedFees[2]); // Third child with discount
    }

    public function test_can_calculate_fees_summary_for_student(): void
    {
        $student = Student::factory()->create();
        
        // Create various fee payments
        FeePayment::factory()->paid()->create(['student_id' => $student->id, 'amount' => 1000]);
        FeePayment::factory()->pending()->create(['student_id' => $student->id, 'amount' => 500]);
        FeePayment::factory()->overdue()->create(['student_id' => $student->id, 'amount' => 300]);

        $feesSummary = $this->feeCalculationService->calculateFeesSummary($student);

        $this->assertEquals(1800, $feesSummary['total_fees']);
        $this->assertEquals(1000, $feesSummary['paid_fees']);
        $this->assertEquals(800, $feesSummary['outstanding_fees']);
        $this->assertEquals(300, $feesSummary['overdue_fees']);
    }

    public function test_can_calculate_payment_plan(): void
    {
        $totalAmount = 3000;
        $numberOfMonths = 6;
        $interestRate = 0; // No interest

        $paymentPlan = $this->feeCalculationService->calculatePaymentPlan($totalAmount, $numberOfMonths, $interestRate);

        $this->assertEquals(500, $paymentPlan['monthly_amount']); // 3000 / 6
        $this->assertEquals(6, $paymentPlan['number_of_payments']);
        $this->assertEquals(3000, $paymentPlan['total_amount']);
    }

    public function test_can_calculate_early_payment_discount(): void
    {
        $amount = 1000;
        $paymentDate = now()->subDays(30); // Paid 30 days early
        $dueDate = now();
        $earlyPaymentDiscountPercentage = 2; // 2% for early payment

        $discount = $this->feeCalculationService->calculateEarlyPaymentDiscount($amount, $paymentDate, $dueDate, $earlyPaymentDiscountPercentage);

        $this->assertEquals(20, $discount); // 2% of 1000
    }
} 