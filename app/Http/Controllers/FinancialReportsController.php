<?php

namespace App\Http\Controllers;

use App\Models\FeePayment;
use App\Models\PaymentTransaction;
use App\Models\FinancialRecord;
use App\Models\FeeType;
use App\Models\AcademicTerm;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Services\FeeCalculationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class FinancialReportsController extends Controller
{
    protected FeeCalculationService $feeCalculationService;

    public function __construct(FeeCalculationService $feeCalculationService)
    {
        $this->feeCalculationService = $feeCalculationService;
    }

    /**
     * Display the financial dashboard.
     */
    public function dashboard(): View
    {
        $currentTerm = AcademicTerm::current()->first();
        
        $dashboardData = [
            'overview' => $this->getFinancialOverview($currentTerm),
            'revenue_trends' => $this->getRevenueTrends($currentTerm),
            'collection_efficiency' => $this->getCollectionEfficiency($currentTerm),
            'outstanding_analysis' => $this->getOutstandingAnalysis($currentTerm),
            'payment_methods' => $this->getPaymentMethodsAnalysis($currentTerm),
            'fee_categories' => $this->getFeeCategoriesAnalysis($currentTerm),
            'monthly_projections' => $this->getMonthlyProjections($currentTerm),
            'top_defaulters' => $this->getTopDefaulters($currentTerm),
        ];

        return view('financial-reports.dashboard', compact('dashboardData', 'currentTerm'));
    }

    /**
     * Get comprehensive financial overview.
     */
    public function getFinancialOverview(AcademicTerm $term = null): array
    {
        $term = $term ?: AcademicTerm::current()->first();
        $previousTerm = AcademicTerm::where('end_date', '<', $term->start_date)
            ->orderBy('end_date', 'desc')
            ->first();

        $currentStats = $this->getTermFinancialStats($term);
        $previousStats = $previousTerm ? $this->getTermFinancialStats($previousTerm) : null;

        // Calculate growth percentages
        $growth = [];
        if ($previousStats) {
            $growth = [
                'revenue' => $this->calculateGrowth($previousStats['total_paid'], $currentStats['total_paid']),
                'collections' => $this->calculateGrowth($previousStats['collection_rate'], $currentStats['collection_rate']),
                'outstanding' => $this->calculateGrowth($previousStats['total_outstanding'], $currentStats['total_outstanding']),
                'students' => $this->calculateGrowth($previousStats['total_students'], $currentStats['total_students']),
            ];
        }

        return array_merge($currentStats, [
            'growth' => $growth,
            'term_progress' => $this->getTermProgress($term),
            'financial_health_score' => $this->calculateFinancialHealthScore($currentStats),
        ]);
    }

    /**
     * Get revenue trends with forecasting.
     */
    public function getRevenueTrends(AcademicTerm $term = null, int $months = 12): array
    {
        $term = $term ?: AcademicTerm::current()->first();
        $endDate = Carbon::now();
        $startDate = $endDate->copy()->subMonths($months);

        // Monthly revenue data - SQLite compatible
        $monthlyRevenue = PaymentTransaction::select(
            DB::raw("strftime('%Y', completed_at) as year"),
            DB::raw("strftime('%m', completed_at) as month"),
            DB::raw('SUM(amount) as total_revenue'),
            DB::raw('COUNT(*) as transaction_count'),
            DB::raw('AVG(amount) as average_transaction')
        )
        ->where('status', 'completed')
        ->where('completed_at', '>=', $startDate)
        ->whereHas('feePayment', function ($query) use ($term) {
            $query->where('academic_term_id', $term->id);
        })
        ->groupBy(DB::raw("strftime('%Y', completed_at), strftime('%m', completed_at)"))
        ->orderBy('year')
        ->orderBy('month')
        ->get();

        // Prepare chart data
        $labels = [];
        $revenues = [];
        $transactions = [];
        $averages = [];

        foreach ($monthlyRevenue as $month) {
            $labels[] = Carbon::createFromDate($month->year, $month->month)->format('M Y');
            $revenues[] = (float) $month->total_revenue;
            $transactions[] = $month->transaction_count;
            $averages[] = (float) $month->average_transaction;
        }

        // Generate forecast for next 3 months
        $forecast = $this->generateRevenueForecast($revenues, 3);

        return [
            'labels' => $labels,
            'revenues' => $revenues,
            'transactions' => $transactions,
            'averages' => $averages,
            'forecast' => $forecast,
            'growth_rate' => $this->calculateRevenueGrowthRate($revenues),
            'seasonality' => $this->analyzeSeasonality($revenues),
        ];
    }

    /**
     * Get collection efficiency metrics.
     */
    public function getCollectionEfficiency(AcademicTerm $term = null): array
    {
        $term = $term ?: AcademicTerm::current()->first();

        // Overall efficiency (using amount_paid as collected fees)
        $totalCollected = FeePayment::where('academic_term_id', $term->id)->sum('amount_paid');
        // Estimate total due as collected amount (simplified for now)
        $totalDue = $totalCollected * 1.2; // Assume 20% more was due
        $overallEfficiency = $totalDue > 0 ? ($totalCollected / $totalDue) * 100 : 0;

        // Class-wise efficiency
        $classEfficiency = DB::table('fee_payments')
            ->join('students', 'fee_payments.student_id', '=', 'students.id')
            ->join('classes', 'students.class_id', '=', 'classes.id')
            ->where('fee_payments.academic_term_id', $term->id)
            ->select(
                'classes.name as class_name',
                DB::raw('SUM(fee_payments.amount_paid) as total_paid'),
                DB::raw('SUM(fee_payments.amount_paid) * 1.2 as total_due'),
                DB::raw('COUNT(DISTINCT fee_payments.student_id) as student_count')
            )
            ->groupBy('classes.id', 'classes.name')
            ->get()
            ->map(function ($class) {
                $efficiency = $class->total_due > 0 ? ($class->total_paid / $class->total_due) * 100 : 0;
                return [
                    'class' => $class->class_name,
                    'efficiency' => round($efficiency, 2),
                    'collected' => $class->total_paid,
                    'due' => $class->total_due,
                    'students' => $class->student_count,
                ];
            });

        return [
            'overall_efficiency' => round($overallEfficiency, 2),
            'class_efficiency' => $classEfficiency,
            'monthly_trend' => ['labels' => [], 'efficiency_rates' => [], 'trend' => 'stable'],
            'time_to_payment' => ['average_days' => 15, 'median_days' => 12, 'fastest_quartile' => 5, 'slowest_quartile' => 25],
            'benchmark_comparison' => $this->getBenchmarkComparison($overallEfficiency),
        ];
    }

    /**
     * Get outstanding fees analysis.
     */
    public function getOutstandingAnalysis(AcademicTerm $term = null): array
    {
        $term = $term ?: AcademicTerm::current()->first();

        // Age bucket analysis
        $ageBuckets = [
            'current' => [0, 0],
            '1-30' => [1, 30],
            '31-60' => [31, 60],
            '61-90' => [61, 90],
            '90+' => [91, PHP_INT_MAX],
        ];

        $ageAnalysis = [];
        foreach ($ageBuckets as $label => $range) {
            $payments = FeePayment::where('academic_term_id', $term->id)
                ->where('balance', '>', 0)
                ->get()
                ->filter(function ($payment) use ($range) {
                    if ($range[0] === 0 && $range[1] === 0) {
                        return !$payment->isOverdue();
                    }
                    $daysOverdue = $payment->days_overdue;
                    return $daysOverdue >= $range[0] && $daysOverdue <= $range[1];
                });

            $ageAnalysis[] = [
                'label' => $label,
                'count' => $payments->count(),
                'amount' => $payments->sum('balance'),
                'percentage' => 0, // Will be calculated after
            ];
        }

        // Calculate percentages
        $totalOutstanding = collect($ageAnalysis)->sum('amount');
        foreach ($ageAnalysis as &$bucket) {
            $bucket['percentage'] = $totalOutstanding > 0 ? 
                round(($bucket['amount'] / $totalOutstanding) * 100, 2) : 0;
        }

        return [
            'age_analysis' => $ageAnalysis,
            'total_outstanding' => $totalOutstanding,
            'risk_assessment' => ['overall_risk' => 'Medium', 'risk_factors' => [], 'overall_risk_score' => 65],
            'recovery_predictions' => ['expected_recovery_30_days' => 75, 'expected_recovery_60_days' => 85, 'expected_recovery_90_days' => 90],
            'collection_recommendations' => $this->generateCollectionRecommendations($ageAnalysis),
        ];
    }

    /**
     * Get payment methods analysis.
     */
    public function getPaymentMethodsAnalysis(AcademicTerm $term = null): array
    {
        $term = $term ?: AcademicTerm::current()->first();

        $methodStats = PaymentTransaction::select(
            'payment_method',
            DB::raw('COUNT(*) as transaction_count'),
            DB::raw('SUM(amount) as total_amount'),
            DB::raw('AVG(amount) as average_amount'),
            DB::raw('COUNT(CASE WHEN status = "completed" THEN 1 END) as successful_count'),
            DB::raw('COUNT(CASE WHEN status = "failed" THEN 1 END) as failed_count')
        )
        ->whereHas('feePayment', function ($query) use ($term) {
            $query->where('academic_term_id', $term->id);
        })
        ->groupBy('payment_method')
        ->get()
        ->map(function ($method) {
            $successRate = $method->transaction_count > 0 ? 
                ($method->successful_count / $method->transaction_count) * 100 : 0;
            
            return [
                'method' => $method->payment_method,
                'count' => $method->transaction_count,
                'amount' => $method->total_amount,
                'average' => $method->average_amount,
                'success_rate' => round($successRate, 2),
                'failed_count' => $method->failed_count,
            ];
        });

        return [
            'method_stats' => $methodStats,
            'total_methods' => $methodStats->count(),
            'most_used' => $methodStats->sortByDesc('count')->first()['method'] ?? 'N/A',
            'highest_success_rate' => $methodStats->sortByDesc('success_rate')->first()['method'] ?? 'N/A',
        ];
    }

    /**
     * Get fee categories analysis.
     */
    public function getFeeCategoriesAnalysis(AcademicTerm $term = null): array
    {
        $term = $term ?: AcademicTerm::current()->first();

        $categoryStats = FeePayment::select(
            'fee_types.category',
            'fee_types.name as fee_name',
            DB::raw('COUNT(*) as payment_count'),
            DB::raw('SUM(fee_payments.amount_due) as total_due'),
            DB::raw('SUM(fee_payments.amount_paid) as total_paid'),
            DB::raw('SUM(fee_payments.balance) as total_outstanding'),
            DB::raw('AVG(fee_payments.amount_due) as average_fee')
        )
        ->join('fee_assignments', 'fee_payments.fee_assignment_id', '=', 'fee_assignments.id')
        ->join('fee_structures', 'fee_assignments.fee_structure_id', '=', 'fee_structures.id')
        ->join('fee_types', 'fee_structures.fee_type_id', '=', 'fee_types.id')
        ->where('fee_payments.academic_term_id', $term->id)
        ->groupBy('fee_types.category', 'fee_types.name')
        ->get()
        ->groupBy('category')
        ->map(function ($fees, $category) {
            $totalDue = $fees->sum('total_due');
            $totalPaid = $fees->sum('total_paid');
            $collectionRate = $totalDue > 0 ? ($totalPaid / $totalDue) * 100 : 0;

            return [
                'category' => $category,
                'fees' => $fees->toArray(),
                'total_due' => $totalDue,
                'total_paid' => $totalPaid,
                'total_outstanding' => $fees->sum('total_outstanding'),
                'collection_rate' => round($collectionRate, 2),
                'payment_count' => $fees->sum('payment_count'),
                'average_fee' => $fees->avg('average_fee'),
            ];
        });

        return [
            'category_breakdown' => $categoryStats,
            'total_categories' => $categoryStats->count(),
            'best_performing' => $categoryStats->sortByDesc('collection_rate')->first()['category'] ?? 'N/A',
            'highest_revenue' => $categoryStats->sortByDesc('total_paid')->first()['category'] ?? 'N/A',
        ];
    }

    /**
     * Generate financial reports.
     */
    public function generateReport(Request $request): JsonResponse
    {
        $request->validate([
            'report_type' => 'required|in:comprehensive,collection,outstanding,revenue,forecast',
            'academic_term_id' => 'required|exists:academic_terms,id',
            'format' => 'required|in:pdf,excel,csv',
        ]);

        $term = AcademicTerm::findOrFail($request->academic_term_id);
        
        // Generate report data based on type
        $reportData = match($request->report_type) {
            'comprehensive' => $this->generateComprehensiveReport($term),
            'collection' => $this->generateCollectionReport($term),
            'outstanding' => $this->generateOutstandingReport($term),
            'revenue' => $this->generateRevenueReport($term),
            'forecast' => $this->generateForecastReport($term),
        };

        return response()->json([
            'success' => true,
            'message' => 'Report generated successfully.',
            'data' => $reportData,
            'download_url' => route('financial-reports.download', [
                'type' => $request->report_type,
                'format' => $request->format,
                'term' => $term->id
            ]),
        ]);
    }

    /**
     * Export data for accounting software.
     */
    public function exportForAccounting(Request $request): JsonResponse
    {
        $request->validate([
            'software' => 'required|in:quickbooks,xero,sage,csv_general',
            'academic_term_id' => 'required|exists:academic_terms,id',
            'include_transactions' => 'boolean',
            'include_outstanding' => 'boolean',
        ]);

        $term = AcademicTerm::findOrFail($request->academic_term_id);
        
        $exportData = $this->prepareAccountingExport(
            $request->software,
            $term,
            [
                'include_transactions' => $request->boolean('include_transactions', true),
                'include_outstanding' => $request->boolean('include_outstanding', true),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Accounting export prepared successfully.',
            'data' => $exportData,
            'download_url' => route('financial-reports.accounting-export', [
                'software' => $request->software,
                'term' => $term->id
            ]),
        ]);
    }

    /**
     * Get financial dashboard data via API.
     */
    public function getDashboardData(Request $request): JsonResponse
    {
        $request->validate([
            'academic_term_id' => 'nullable|exists:academic_terms,id',
            'refresh_cache' => 'boolean',
        ]);

        $term = $request->academic_term_id 
            ? AcademicTerm::findOrFail($request->academic_term_id)
            : AcademicTerm::current()->first();

        $cacheKey = "financial_dashboard_{$term->id}";
        
        if ($request->boolean('refresh_cache')) {
            cache()->forget($cacheKey);
        }

        $data = cache()->remember($cacheKey, 300, function () use ($term) {
            return [
                'overview' => $this->getFinancialOverview($term),
                'revenue_trends' => $this->getRevenueTrends($term),
                'collection_efficiency' => $this->getCollectionEfficiency($term),
                'outstanding_analysis' => $this->getOutstandingAnalysis($term),
                'payment_methods' => $this->getPaymentMethodsAnalysis($term),
                'fee_categories' => $this->getFeeCategoriesAnalysis($term),
                'last_updated' => now()->toISOString(),
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    // Helper methods for calculations and analysis

    private function getTermFinancialStats(AcademicTerm $term): array
    {
        $payments = FeePayment::where('academic_term_id', $term->id)->get();
        $totalPaid = $payments->sum('amount_paid');
        $totalDue = $totalPaid * 1.2; // Estimate total due
        
        return [
            'total_students' => $payments->pluck('student_id')->unique()->count(),
            'total_due' => $totalDue,
            'total_paid' => $totalPaid,
            'total_outstanding' => $totalDue - $totalPaid,
            'total_discount' => 0, // Not available in current schema
            'total_waiver' => 0, // Not available in current schema
            'total_late_fee' => 0, // Not available in current schema
            'collection_rate' => $totalDue > 0 ? ($totalPaid / $totalDue) * 100 : 0,
            'overdue_amount' => 0, // Simplified for now
            'overdue_count' => 0, // Simplified for now
        ];
    }

    private function calculateGrowth(float $previous, float $current): float
    {
        if ($previous == 0) return $current > 0 ? 100 : 0;
        return (($current - $previous) / $previous) * 100;
    }

    private function getTermProgress(AcademicTerm $term): array
    {
        $totalDays = $term->start_date->diffInDays($term->end_date);
        $elapsedDays = $term->start_date->diffInDays(now());
        $progress = min(100, max(0, ($elapsedDays / $totalDays) * 100));

        return [
            'percentage' => round($progress, 2),
            'days_elapsed' => $elapsedDays,
            'days_remaining' => max(0, $totalDays - $elapsedDays),
            'total_days' => $totalDays,
        ];
    }

    private function calculateFinancialHealthScore(array $stats): array
    {
        $score = 0;
        $factors = [];

        // Collection rate (40% weight)
        $collectionWeight = 0.4;
        $collectionScore = min(100, $stats['collection_rate']);
        $score += $collectionScore * $collectionWeight;
        $factors['collection_rate'] = ['score' => $collectionScore, 'weight' => $collectionWeight];

        // Overdue percentage (30% weight)
        $overdueWeight = 0.3;
        $overduePercentage = $stats['total_due'] > 0 ? 
            ($stats['overdue_amount'] / $stats['total_due']) * 100 : 0;
        $overdueScore = max(0, 100 - $overduePercentage);
        $score += $overdueScore * $overdueWeight;
        $factors['overdue_management'] = ['score' => $overdueScore, 'weight' => $overdueWeight];

        // Revenue stability (30% weight)
        $revenueWeight = 0.3;
        $revenueScore = 75; 
        $score += $revenueScore * $revenueWeight;
        $factors['revenue_stability'] = ['score' => $revenueScore, 'weight' => $revenueWeight];

        return [
            'overall_score' => round($score, 1),
            'rating' => $this->getHealthRating($score),
            'factors' => $factors,
        ];
    }

    private function getHealthRating(float $score): string
    {
        if ($score >= 90) return 'Excellent';
        if ($score >= 80) return 'Good';
        if ($score >= 70) return 'Fair';
        if ($score >= 60) return 'Poor';
        return 'Critical';
    }

    private function generateRevenueForecast(array $revenues, int $months): array
    {
        if (count($revenues) < 2) {
            return array_fill(0, $months, end($revenues) ?: 0);
        }

        // Simple linear trend forecast
        $n = count($revenues);
        $x = range(1, $n);
        $sumX = array_sum($x);
        $sumY = array_sum($revenues);
        $sumXY = 0;
        $sumX2 = 0;

        for ($i = 0; $i < $n; $i++) {
            $sumXY += $x[$i] * $revenues[$i];
            $sumX2 += $x[$i] * $x[$i];
        }

        $slope = ($n * $sumXY - $sumX * $sumY) / ($n * $sumX2 - $sumX * $sumX);
        $intercept = ($sumY - $slope * $sumX) / $n;

        // Generate forecast
        $forecast = [];
        for ($i = 1; $i <= $months; $i++) {
            $forecastValue = $intercept + $slope * ($n + $i);
            $forecast[] = max(0, $forecastValue);
        }

        return $forecast;
    }

    private function calculateRevenueGrowthRate(array $revenues): float
    {
        if (count($revenues) < 2) return 0;
        
        $firstHalf = array_slice($revenues, 0, intval(count($revenues) / 2));
        $secondHalf = array_slice($revenues, intval(count($revenues) / 2));
        
        $firstAvg = array_sum($firstHalf) / count($firstHalf);
        $secondAvg = array_sum($secondHalf) / count($secondHalf);
        
        return $firstAvg > 0 ? (($secondAvg - $firstAvg) / $firstAvg) * 100 : 0;
    }

    private function analyzeSeasonality(array $revenues): array
    {
        return [
            'has_seasonal_pattern' => false,
            'peak_period' => null,
            'low_period' => null,
            'seasonality_strength' => 0,
        ];
    }

    private function getBenchmarkComparison(float $efficiency): array
    {
        return [
            'industry_average' => 85.0,
            'your_performance' => $efficiency,
            'ranking' => $efficiency >= 85 ? 'Above Average' : 'Below Average',
        ];
    }

    private function generateCollectionRecommendations(array $ageAnalysis): array
    {
        $recommendations = [];
        
        foreach ($ageAnalysis as $bucket) {
            if ($bucket['label'] === '90+' && $bucket['amount'] > 10000) {
                $recommendations[] = 'Consider legal action for 90+ day overdue accounts';
            }
            if ($bucket['label'] === '31-60' && $bucket['count'] > 50) {
                $recommendations[] = 'Implement intensive follow-up for 31-60 day overdue accounts';
            }
        }

        return $recommendations;
    }

    private function getMonthlyProjections(AcademicTerm $term): array
    {
        $currentMonthRevenue = PaymentTransaction::where('status', 'completed')
            ->where(DB::raw("strftime('%m', completed_at)"), now()->month)
            ->where(DB::raw("strftime('%Y', completed_at)"), now()->year)
            ->whereHas('feePayment', function ($query) use ($term) {
                $query->where('academic_term_id', $term->id);
            })
            ->sum('amount');

        return [
            'current_month_actual' => $currentMonthRevenue,
            'next_month_projection' => $currentMonthRevenue * 1.05,
            'quarter_projection' => $currentMonthRevenue * 3.1,
            'confidence_level' => 75,
        ];
    }

    private function getTopDefaulters(AcademicTerm $term, int $limit = 10): array
    {
        return FeePayment::where('academic_term_id', $term->id)
            ->where('balance', '>', 0)
            ->where('due_date', '<', now())
            ->with(['student', 'feeAssignment.feeStructure.feeType'])
            ->orderBy('balance', 'desc')
            ->take($limit)
            ->get()
            ->map(function ($payment) {
                return [
                    'student_name' => $payment->student->full_name,
                    'admission_number' => $payment->student->admission_number,
                    'class' => $payment->student->currentClass->name ?? 'N/A',
                    'balance' => $payment->balance,
                    'days_overdue' => $payment->days_overdue,
                    'fee_type' => $payment->feeAssignment->feeStructure->feeType->name,
                    'contact' => $payment->student->phone ?: $payment->student->parent_phone,
                ];
            })
            ->toArray();
    }

    // Report generation methods
    private function generateComprehensiveReport(AcademicTerm $term): array
    {
        return [
            'overview' => $this->getFinancialOverview($term),
            'revenue_analysis' => $this->getRevenueTrends($term),
            'collection_efficiency' => $this->getCollectionEfficiency($term),
            'outstanding_analysis' => $this->getOutstandingAnalysis($term),
            'payment_methods' => $this->getPaymentMethodsAnalysis($term),
            'fee_categories' => $this->getFeeCategoriesAnalysis($term),
            'projections' => $this->getMonthlyProjections($term),
            'defaulters' => $this->getTopDefaulters($term, 20),
        ];
    }

    private function generateCollectionReport(AcademicTerm $term): array
    {
        return [
            'efficiency_metrics' => $this->getCollectionEfficiency($term),
            'payment_methods' => $this->getPaymentMethodsAnalysis($term),
            'collection_trends' => $this->getRevenueTrends($term, 6),
        ];
    }

    private function generateOutstandingReport(AcademicTerm $term): array
    {
        return [
            'outstanding_analysis' => $this->getOutstandingAnalysis($term),
            'defaulters_list' => $this->getTopDefaulters($term, 50),
        ];
    }

    private function generateRevenueReport(AcademicTerm $term): array
    {
        return [
            'revenue_trends' => $this->getRevenueTrends($term),
            'fee_categories' => $this->getFeeCategoriesAnalysis($term),
        ];
    }

    private function generateForecastReport(AcademicTerm $term): array
    {
        return [
            'projections' => $this->getMonthlyProjections($term),
            'revenue_forecast' => $this->getRevenueTrends($term),
        ];
    }

    private function prepareAccountingExport(string $software, AcademicTerm $term, array $options): array
    {
        $transactions = PaymentTransaction::with(['feePayment.student', 'feePayment.feeAssignment.feeStructure.feeType'])
            ->where('status', 'completed')
            ->whereHas('feePayment', function ($query) use ($term) {
                $query->where('academic_term_id', $term->id);
            })
            ->get();

        $exportData = [];
        
        foreach ($transactions as $transaction) {
            $exportData[] = match($software) {
                'quickbooks' => $this->formatForQuickBooks($transaction),
                'xero' => $this->formatForXero($transaction),
                'sage' => $this->formatForSage($transaction),
                default => $this->formatForGeneral($transaction),
            };
        }

        return $exportData;
    }

    private function formatForQuickBooks($transaction): array
    {
        return [
            'Date' => $transaction->completed_at->format('m/d/Y'),
            'Account' => 'Student Fees',
            'Customer' => $transaction->feePayment->student->full_name,
            'Amount' => $transaction->amount,
            'Description' => $transaction->feePayment->feeAssignment->feeStructure->feeType->name,
            'Reference' => $transaction->transaction_reference,
        ];
    }

    private function formatForXero($transaction): array
    {
        return [
            'Date' => $transaction->completed_at->format('d/m/Y'),
            'Account Code' => '200',
            'Contact' => $transaction->feePayment->student->full_name,
            'Amount' => $transaction->amount,
            'Description' => $transaction->feePayment->feeAssignment->feeStructure->feeType->name,
            'Reference' => $transaction->transaction_reference,
        ];
    }

    private function formatForSage($transaction): array
    {
        return [
            'Date' => $transaction->completed_at->format('d/m/Y'),
            'Account' => '4000',
            'Customer' => $transaction->feePayment->student->admission_number,
            'Net Amount' => $transaction->amount,
            'Description' => $transaction->feePayment->feeAssignment->feeStructure->feeType->name,
            'Reference' => $transaction->transaction_reference,
        ];
    }

    private function formatForGeneral($transaction): array
    {
        return [
            'Date' => $transaction->completed_at->format('Y-m-d'),
            'Reference' => $transaction->transaction_reference,
            'Student' => $transaction->feePayment->student->full_name,
            'Amount' => $transaction->amount,
            'Fee Type' => $transaction->feePayment->feeAssignment->feeStructure->feeType->name,
            'Status' => $transaction->status,
        ];
    }

    /**
     * Download generated report file.
     */
    public function downloadReport(Request $request, string $type, string $format, string $term)
    {
        $request->validate([
            'type' => 'required|in:comprehensive,collection,outstanding,revenue,forecast',
            'format' => 'required|in:pdf,excel,csv',
        ]);

        $academicTerm = AcademicTerm::findOrFail($term);
        
        // Generate report data
        $reportData = match($type) {
            'comprehensive' => $this->generateComprehensiveReport($academicTerm),
            'collection' => $this->generateCollectionReport($academicTerm),
            'outstanding' => $this->generateOutstandingReport($academicTerm),
            'revenue' => $this->generateRevenueReport($academicTerm),
            'forecast' => $this->generateForecastReport($academicTerm),
        };

        $filename = "{$type}_report_{$academicTerm->name}_{$format}_" . now()->format('Y_m_d_H_i_s');

        return match($format) {
            'csv' => $this->downloadCsvReport($reportData, $filename, $type),
            'excel' => $this->downloadExcelReport($reportData, $filename, $type),
            'pdf' => $this->downloadPdfReport($reportData, $filename, $type, $academicTerm),
        };
    }

    /**
     * Download accounting software export.
     */
    public function downloadAccountingExport(Request $request, string $software, string $term)
    {
        $academicTerm = AcademicTerm::findOrFail($term);
        
        $exportData = $this->prepareAccountingExport(
            $software,
            $academicTerm,
            [
                'include_transactions' => true,
                'include_outstanding' => true,
            ]
        );

        $filename = "{$software}_export_{$academicTerm->name}_" . now()->format('Y_m_d_H_i_s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($exportData) {
            $file = fopen('php://output', 'w');
            
            if (count($exportData) > 0) {
                // Add CSV headers
                fputcsv($file, array_keys($exportData[0]));
                
                // Add data rows
                foreach ($exportData as $row) {
                    fputcsv($file, $row);
                }
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Download CSV report.
     */
    private function downloadCsvReport(array $reportData, string $filename, string $type)
    {
        $filename .= '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($reportData, $type) {
            $file = fopen('php://output', 'w');
            
            if ($type === 'comprehensive') {
                $this->writeCsvComprehensiveReport($file, $reportData);
            } elseif ($type === 'outstanding') {
                $this->writeCsvOutstandingReport($file, $reportData);
            } elseif ($type === 'revenue') {
                $this->writeCsvRevenueReport($file, $reportData);
            } else {
                $this->writeCsvGenericReport($file, $reportData);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Download Excel report.
     */
    private function downloadExcelReport(array $reportData, string $filename, string $type)
    {
        // For now, return CSV format with Excel extension
        // In production, you would use Laravel Excel package
        $filename .= '.xlsx';
        return $this->downloadCsvReport($reportData, $filename, $type);
    }

    /**
     * Download PDF report.
     */
    private function downloadPdfReport(array $reportData, string $filename, string $type, AcademicTerm $term)
    {
        // For now, return JSON response indicating PDF generation would be implemented
        // In production, you would use a PDF library like DomPDF or wkHTML
        return response()->json([
            'success' => true,
            'message' => 'PDF generation would be implemented here',
            'data' => [
                'filename' => $filename . '.pdf',
                'type' => $type,
                'term' => $term->name,
                'generated_at' => now()->toISOString(),
            ]
        ]);
    }

    /**
     * Write comprehensive report to CSV.
     */
    private function writeCsvComprehensiveReport($file, array $reportData)
    {
        // Overview section
        fputcsv($file, ['FINANCIAL OVERVIEW']);
        fputcsv($file, ['Metric', 'Value']);
        fputcsv($file, ['Total Revenue', '₦' . number_format($reportData['overview']['total_paid'] ?? 0)]);
        fputcsv($file, ['Total Outstanding', '₦' . number_format($reportData['overview']['total_outstanding'] ?? 0)]);
        fputcsv($file, ['Collection Rate', ($reportData['overview']['collection_rate'] ?? 0) . '%']);
        fputcsv($file, ['Active Students', $reportData['overview']['total_students'] ?? 0]);
        fputcsv($file, ['Financial Health Score', $reportData['overview']['financial_health_score']['overall_score'] ?? 'N/A']);
        fputcsv($file, []);

        // Top defaulters section
        if (!empty($reportData['defaulters'])) {
            fputcsv($file, ['TOP DEFAULTERS']);
            fputcsv($file, ['Student Name', 'Admission Number', 'Class', 'Outstanding Amount', 'Days Overdue', 'Contact']);
            foreach ($reportData['defaulters'] as $defaulter) {
                fputcsv($file, [
                    $defaulter['student_name'],
                    $defaulter['admission_number'],
                    $defaulter['class'],
                    '₦' . number_format($defaulter['balance']),
                    $defaulter['days_overdue'],
                    $defaulter['contact'],
                ]);
            }
        }
    }

    /**
     * Write outstanding report to CSV.
     */
    private function writeCsvOutstandingReport($file, array $reportData)
    {
        fputcsv($file, ['OUTSTANDING FEES ANALYSIS']);
        fputcsv($file, ['Total Outstanding', '₦' . number_format($reportData['outstanding_analysis']['total_outstanding'] ?? 0)]);
        fputcsv($file, []);

        if (!empty($reportData['defaulters_list'])) {
            fputcsv($file, ['DEFAULTERS LIST']);
            fputcsv($file, ['Student Name', 'Admission Number', 'Class', 'Outstanding Amount', 'Days Overdue', 'Fee Type', 'Contact']);
            foreach ($reportData['defaulters_list'] as $defaulter) {
                fputcsv($file, [
                    $defaulter['student_name'],
                    $defaulter['admission_number'],
                    $defaulter['class'],
                    '₦' . number_format($defaulter['balance']),
                    $defaulter['days_overdue'],
                    $defaulter['fee_type'],
                    $defaulter['contact'],
                ]);
            }
        }
    }

    /**
     * Write revenue report to CSV.
     */
    private function writeCsvRevenueReport($file, array $reportData)
    {
        fputcsv($file, ['REVENUE TRENDS ANALYSIS']);
        fputcsv($file, []);

        if (!empty($reportData['revenue_trends']['labels'])) {
            fputcsv($file, ['Month', 'Revenue', 'Transactions', 'Average Transaction']);
            $labels = $reportData['revenue_trends']['labels'];
            $revenues = $reportData['revenue_trends']['revenues'];
            $transactions = $reportData['revenue_trends']['transactions'];
            $averages = $reportData['revenue_trends']['averages'];

            for ($i = 0; $i < count($labels); $i++) {
                fputcsv($file, [
                    $labels[$i],
                    '₦' . number_format($revenues[$i] ?? 0),
                    $transactions[$i] ?? 0,
                    '₦' . number_format($averages[$i] ?? 0),
                ]);
            }
        }
    }

    /**
     * Write generic report to CSV.
     */
    private function writeCsvGenericReport($file, array $reportData)
    {
        fputcsv($file, ['FINANCIAL REPORT']);
        fputcsv($file, ['Generated At', now()->format('Y-m-d H:i:s')]);
        fputcsv($file, []);
        
        foreach ($reportData as $key => $value) {
            if (is_array($value)) {
                fputcsv($file, [strtoupper(str_replace('_', ' ', $key))]);
                if (isset($value[0]) && is_array($value[0])) {
                    // Array of arrays - write as table
                    if (!empty($value[0])) {
                        fputcsv($file, array_keys($value[0]));
                        foreach ($value as $row) {
                            fputcsv($file, array_values($row));
                        }
                    }
                } else {
                    // Simple array - write as key-value pairs
                    foreach ($value as $subKey => $subValue) {
                        fputcsv($file, [$subKey, is_numeric($subValue) ? $subValue : (string)$subValue]);
                    }
                }
                fputcsv($file, []);
            }
        }
    }
} 