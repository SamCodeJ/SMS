<?php

namespace App\Services;

use App\Models\FeePayment;
use App\Models\PaymentTransaction;
use App\Models\AcademicTerm;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class FinancialReportService
{
    /**
     * Calculate revenue variance analysis.
     */
    public function calculateRevenueVariance(AcademicTerm $term, AcademicTerm $comparisonTerm = null): array
    {
        $currentRevenue = $this->getTermRevenue($term);
        
        if (!$comparisonTerm) {
            $comparisonTerm = AcademicTerm::where('end_date', '<', $term->start_date)
                ->orderBy('end_date', 'desc')
                ->first();
        }
        
        $comparisonRevenue = $comparisonTerm ? $this->getTermRevenue($comparisonTerm) : 0;
        
        $variance = $currentRevenue - $comparisonRevenue;
        $variancePercentage = $comparisonRevenue > 0 ? ($variance / $comparisonRevenue) * 100 : 0;
        
        return [
            'current_revenue' => $currentRevenue,
            'comparison_revenue' => $comparisonRevenue,
            'variance_amount' => $variance,
            'variance_percentage' => round($variancePercentage, 2),
            'trend' => $variance >= 0 ? 'positive' : 'negative',
        ];
    }

    /**
     * Analyze payment patterns and behaviors.
     */
    public function analyzePaymentPatterns(AcademicTerm $term): array
    {
        // Average days to payment - SQLite compatible
        $averageDaysToPayment = PaymentTransaction::select(
            DB::raw('AVG(julianday(completed_at) - julianday(created_at)) as avg_days')
        )
        ->where('status', 'completed')
        ->whereHas('feePayment', function ($query) use ($term) {
            $query->where('academic_term_id', $term->id);
        })
        ->value('avg_days') ?? 0;

        // Payment frequency by day of week - SQLite compatible
        $paymentsByDayOfWeek = PaymentTransaction::select(
            DB::raw("strftime('%w', completed_at) as day_num"),
            DB::raw('COUNT(*) as payment_count'),
            DB::raw('SUM(amount) as total_amount')
        )
        ->where('status', 'completed')
        ->whereHas('feePayment', function ($query) use ($term) {
            $query->where('academic_term_id', $term->id);
        })
        ->groupBy(DB::raw("strftime('%w', completed_at)"))
        ->get()
        ->map(function ($item) {
            $dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            $item->day_name = $dayNames[$item->day_num] ?? 'Unknown';
            return $item;
        });

        // Payment frequency by hour - SQLite compatible
        $paymentsByHour = PaymentTransaction::select(
            DB::raw("strftime('%H', completed_at) as hour"),
            DB::raw('COUNT(*) as payment_count')
        )
        ->where('status', 'completed')
        ->whereHas('feePayment', function ($query) use ($term) {
            $query->where('academic_term_id', $term->id);
        })
        ->groupBy(DB::raw("strftime('%H', completed_at)"))
        ->get();

        // Peak payment periods
        $peakHour = $paymentsByHour->sortByDesc('payment_count')->first();
        $peakDay = $paymentsByDayOfWeek->sortByDesc('payment_count')->first();

        return [
            'average_days_to_payment' => round($averageDaysToPayment, 1),
            'payments_by_day' => $paymentsByDayOfWeek,
            'payments_by_hour' => $paymentsByHour,
            'peak_payment_hour' => $peakHour ? $peakHour->hour : null,
            'peak_payment_day' => $peakDay ? $peakDay->day_name : null,
        ];
    }

    /**
     * Calculate collection efficiency trends.
     */
    public function calculateCollectionEfficiencyTrends(AcademicTerm $term, int $months = 6): array
    {
        $endDate = Carbon::now();
        $startDate = $endDate->copy()->subMonths($months);

        $monthlyEfficiency = [];
        $current = $startDate->copy();

        while ($current <= $endDate) {
            $monthStart = $current->copy()->startOfMonth();
            $monthEnd = $current->copy()->endOfMonth();

            // Get payments due in this month
            $paymentsDue = FeePayment::where('academic_term_id', $term->id)
                ->whereBetween('due_date', [$monthStart, $monthEnd])
                ->get();

            $totalDue = $paymentsDue->sum('amount_due');
            $totalPaid = $paymentsDue->sum('amount_paid');
            $efficiency = $totalDue > 0 ? ($totalPaid / $totalDue) * 100 : 0;

            $monthlyEfficiency[] = [
                'month' => $current->format('M Y'),
                'efficiency' => round($efficiency, 2),
                'total_due' => $totalDue,
                'total_paid' => $totalPaid,
            ];

            $current->addMonth();
        }

        return $monthlyEfficiency;
    }

    /**
     * Predict collection rates based on historical data.
     */
    public function predictCollectionRates(AcademicTerm $term): array
    {
        // Get historical collection rates for similar periods
        $historicalRates = AcademicTerm::where('id', '!=', $term->id)
            ->where('end_date', '<', now())
            ->get()
            ->map(function ($historicalTerm) {
                $payments = FeePayment::where('academic_term_id', $historicalTerm->id)->get();
                $totalDue = $payments->sum('amount_due');
                $totalPaid = $payments->sum('amount_paid');
                
                return $totalDue > 0 ? ($totalPaid / $totalDue) * 100 : 0;
            })
            ->filter()
            ->values();

        if ($historicalRates->isEmpty()) {
            return [
                'predicted_final_rate' => 75, // Default prediction
                'confidence_level' => 50,
                'based_on_terms' => 0,
            ];
        }

        $averageHistoricalRate = $historicalRates->avg();
        $standardDeviation = $this->calculateStandardDeviation($historicalRates->toArray());
        
        // Current collection rate
        $currentPayments = FeePayment::where('academic_term_id', $term->id)->get();
        $currentRate = $currentPayments->sum('amount_due') > 0 ? 
            ($currentPayments->sum('amount_paid') / $currentPayments->sum('amount_due')) * 100 : 0;

        // Predict final rate based on current progress and historical average
        $termProgress = $this->getTermProgress($term);
        $weightCurrentRate = min(1, $termProgress / 100);
        $weightHistoricalRate = 1 - $weightCurrentRate;
        
        $predictedRate = ($currentRate * $weightCurrentRate) + ($averageHistoricalRate * $weightHistoricalRate);
        
        // Confidence level based on consistency of historical data
        $confidenceLevel = max(50, 100 - ($standardDeviation * 2));

        return [
            'predicted_final_rate' => round($predictedRate, 2),
            'confidence_level' => round($confidenceLevel, 0),
            'based_on_terms' => $historicalRates->count(),
            'historical_average' => round($averageHistoricalRate, 2),
            'current_rate' => round($currentRate, 2),
        ];
    }

    /**
     * Analyze student payment behaviors and segmentation.
     */
    public function analyzeStudentPaymentBehaviors(AcademicTerm $term): array
    {
        $students = Student::whereHas('feePayments', function ($query) use ($term) {
            $query->where('academic_term_id', $term->id);
        })->with(['feePayments' => function ($query) use ($term) {
            $query->where('academic_term_id', $term->id);
        }])->get();

        $segments = [
            'early_payers' => 0,
            'regular_payers' => 0,
            'late_payers' => 0,
            'non_payers' => 0,
        ];

        $paymentBehaviors = [];

        foreach ($students as $student) {
            $payments = $student->feePayments;
            $totalDue = $payments->sum('amount_due');
            $totalPaid = $payments->sum('amount_paid');
            $paymentRate = $totalDue > 0 ? ($totalPaid / $totalDue) * 100 : 0;
            
            // Calculate average days overdue
            $avgDaysOverdue = $payments->filter(function ($payment) {
                return $payment->isOverdue();
            })->avg('days_overdue') ?? 0;

            // Segment students based on payment behavior
            if ($paymentRate >= 90 && $avgDaysOverdue <= 7) {
                $segments['early_payers']++;
                $segment = 'early_payer';
            } elseif ($paymentRate >= 70 && $avgDaysOverdue <= 30) {
                $segments['regular_payers']++;
                $segment = 'regular_payer';
            } elseif ($paymentRate >= 30) {
                $segments['late_payers']++;
                $segment = 'late_payer';
            } else {
                $segments['non_payers']++;
                $segment = 'non_payer';
            }

            $paymentBehaviors[] = [
                'student_id' => $student->id,
                'student_name' => $student->full_name,
                'payment_rate' => round($paymentRate, 2),
                'avg_days_overdue' => round($avgDaysOverdue, 1),
                'segment' => $segment,
                'total_due' => $totalDue,
                'total_paid' => $totalPaid,
            ];
        }

        return [
            'segments' => $segments,
            'total_students' => $students->count(),
            'segment_percentages' => [
                'early_payers' => $students->count() > 0 ? round(($segments['early_payers'] / $students->count()) * 100, 2) : 0,
                'regular_payers' => $students->count() > 0 ? round(($segments['regular_payers'] / $students->count()) * 100, 2) : 0,
                'late_payers' => $students->count() > 0 ? round(($segments['late_payers'] / $students->count()) * 100, 2) : 0,
                'non_payers' => $students->count() > 0 ? round(($segments['non_payers'] / $students->count()) * 100, 2) : 0,
            ],
            'behaviors' => $paymentBehaviors,
        ];
    }

    /**
     * Generate income statement for the term.
     */
    public function generateIncomeStatement(AcademicTerm $term): array
    {
        $payments = FeePayment::where('academic_term_id', $term->id)->get();
        
        // Revenue
        $totalRevenue = $payments->sum('amount_paid');
        $discounts = $payments->sum('discount_amount');
        $waivers = $payments->sum('waiver_amount');
        $netRevenue = $totalRevenue - $discounts - $waivers;
        
        // Outstanding (potential revenue)
        $outstandingAmount = $payments->sum('balance');
        
        // Late fees collected
        $lateFees = $payments->sum('late_fee');
        
        return [
            'gross_revenue' => $totalRevenue,
            'discounts_given' => $discounts,
            'waivers_granted' => $waivers,
            'net_revenue' => $netRevenue,
            'late_fees_collected' => $lateFees,
            'outstanding_receivables' => $outstandingAmount,
            'total_potential_revenue' => $netRevenue + $outstandingAmount,
            'revenue_realization_rate' => ($netRevenue + $outstandingAmount) > 0 ? 
                ($netRevenue / ($netRevenue + $outstandingAmount)) * 100 : 0,
        ];
    }

    /**
     * Analyze refund patterns and impact.
     */
    public function analyzeRefundPatterns(AcademicTerm $term): array
    {
        $refundedTransactions = PaymentTransaction::where('status', 'refunded')
            ->whereHas('feePayment', function ($query) use ($term) {
                $query->where('academic_term_id', $term->id);
            })
            ->get();

        $totalRefundAmount = $refundedTransactions->sum('amount');
        $refundCount = $refundedTransactions->count();
        
        // Refund reasons analysis (would need additional field in transactions)
        $refundsByMethod = $refundedTransactions->groupBy('payment_method')
            ->map(function ($group) {
                return [
                    'count' => $group->count(),
                    'amount' => $group->sum('amount'),
                ];
            });

        return [
            'total_refund_amount' => $totalRefundAmount,
            'refund_count' => $refundCount,
            'average_refund_amount' => $refundCount > 0 ? $totalRefundAmount / $refundCount : 0,
            'refunds_by_method' => $refundsByMethod,
        ];
    }

    // Helper methods

    private function getTermRevenue(AcademicTerm $term): float
    {
        return FeePayment::where('academic_term_id', $term->id)
            ->sum('amount_paid');
    }

    private function getTermProgress(AcademicTerm $term): float
    {
        $totalDays = $term->start_date->diffInDays($term->end_date);
        $elapsedDays = $term->start_date->diffInDays(now());
        
        return min(100, max(0, ($elapsedDays / $totalDays) * 100));
    }

    private function calculateStandardDeviation(array $values): float
    {
        if (count($values) < 2) return 0;
        
        $mean = array_sum($values) / count($values);
        $squaredDifferences = array_map(function ($value) use ($mean) {
            return pow($value - $mean, 2);
        }, $values);
        
        $variance = array_sum($squaredDifferences) / (count($values) - 1);
        
        return sqrt($variance);
    }

    /**
     * Calculate key performance indicators.
     */
    public function calculateKPIs(AcademicTerm $term): array
    {
        $payments = FeePayment::where('academic_term_id', $term->id)->get();
        $totalStudents = $payments->pluck('student_id')->unique()->count();
        
        return [
            'collection_rate' => $payments->sum('amount_due') > 0 ? 
                ($payments->sum('amount_paid') / $payments->sum('amount_due')) * 100 : 0,
            'average_payment_per_student' => $totalStudents > 0 ? 
                $payments->sum('amount_paid') / $totalStudents : 0,
            'overdue_rate' => $payments->count() > 0 ? 
                ($payments->filter->isOverdue()->count() / $payments->count()) * 100 : 0,
            'discount_rate' => $payments->sum('amount_due') > 0 ? 
                ($payments->sum('discount_amount') / $payments->sum('amount_due')) * 100 : 0,
            'waiver_rate' => $payments->sum('amount_due') > 0 ? 
                ($payments->sum('waiver_amount') / $payments->sum('amount_due')) * 100 : 0,
        ];
    }
} 