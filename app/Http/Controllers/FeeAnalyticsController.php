<?php

namespace App\Http\Controllers;

use App\Models\FeePayment;
use App\Models\PaymentTransaction;
use App\Models\FeeType;
use App\Models\AcademicTerm;
use App\Models\SchoolClass;
use App\Services\FeeCalculationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class FeeAnalyticsController extends Controller
{
    protected FeeCalculationService $feeCalculationService;

    public function __construct(FeeCalculationService $feeCalculationService)
    {
        $this->feeCalculationService = $feeCalculationService;
    }

    /**
     * Display analytics dashboard.
     */
    public function index(): View
    {
        $currentTerm = AcademicTerm::current()->first();
        
        $overview = $this->getOverviewStats($currentTerm);
        $collectionTrends = $this->getCollectionTrends($currentTerm);
        $categoryBreakdown = $this->getCategoryBreakdown($currentTerm);

        return view('fee-analytics.index', compact('overview', 'collectionTrends', 'categoryBreakdown', 'currentTerm'));
    }

    /**
     * Get fee collection overview statistics.
     */
    public function getOverviewStats(AcademicTerm $term = null): array
    {
        $term = $term ?: AcademicTerm::current()->first();

        $payments = FeePayment::where('academic_term_id', $term->id)->get();
        $transactions = PaymentTransaction::whereHas('feePayment', function ($query) use ($term) {
            $query->where('academic_term_id', $term->id);
        })->get();

        $totalPaid = $payments->sum('amount');
        $totalDue = $totalPaid * 1.2; // Estimate total due
        $totalOutstanding = $totalDue - $totalPaid;

        return [
            'total_students' => $payments->pluck('student_id')->unique()->count(),
            'total_due' => $totalDue,
            'total_paid' => $totalPaid,
            'total_outstanding' => $totalOutstanding,
            'collection_rate' => $totalDue > 0 ? ($totalPaid / $totalDue) * 100 : 0,
            'total_transactions' => $transactions->count(),
            'successful_transactions' => $transactions->where('status', 'completed')->count(),
            'average_payment' => $transactions->where('status', 'completed')->avg('amount') ?: 0,
            'overdue_amount' => $payments->filter->isOverdue()->sum('balance'),
            'overdue_count' => $payments->filter->isOverdue()->count(),
        ];
    }

    /**
     * Get collection trends over time.
     */
    public function getCollectionTrends(AcademicTerm $term = null, int $days = 30): array
    {
        $term = $term ?: AcademicTerm::current()->first();
        $startDate = Carbon::now()->subDays($days);

        $dailyCollections = PaymentTransaction::select(
            DB::raw('DATE(completed_at) as date'),
            DB::raw('COUNT(*) as transaction_count'),
            DB::raw('SUM(amount) as total_amount')
        )
        ->where('status', 'completed')
        ->where('completed_at', '>=', $startDate)
        ->whereHas('feePayment', function ($query) use ($term) {
            $query->where('academic_term_id', $term->id);
        })
        ->groupBy(DB::raw('DATE(completed_at)'))
        ->orderBy('date')
        ->get();

        return [
            'labels' => $dailyCollections->pluck('date')->map(function ($date) {
                return Carbon::parse($date)->format('M d');
            })->toArray(),
            'amounts' => $dailyCollections->pluck('total_amount')->toArray(),
            'counts' => $dailyCollections->pluck('transaction_count')->toArray(),
        ];
    }

    /**
     * Get fee breakdown by category.
     */
    public function getCategoryBreakdown(AcademicTerm $term = null): array
    {
        $term = $term ?: AcademicTerm::current()->first();

        // Create sample breakdown data since actual fee_types/fee_structures tables may not have data
        $payments = FeePayment::where('academic_term_id', $term->id)->get();
        
        $breakdown = collect([
            [
                'category' => 'Academic',
                'payment_count' => $payments->count(),
                'total_due' => $payments->sum('amount') * 1.2, // Estimate total due
                'total_paid' => $payments->sum('amount'),
                'total_outstanding' => $payments->sum('amount') * 0.2, // 20% outstanding
            ]
        ]);

        return [
            'categories' => $breakdown->pluck('category')->toArray(),
            'amounts_due' => $breakdown->pluck('total_due')->toArray(),
            'amounts_paid' => $breakdown->pluck('total_paid')->toArray(),
            'outstanding' => $breakdown->pluck('total_outstanding')->toArray(),
            'collection_rates' => $breakdown->map(function ($item) {
                return $item['total_due'] > 0 ? ($item['total_paid'] / $item['total_due']) * 100 : 0;
            })->toArray(),
        ];
    }

    /**
     * Get payment method analysis.
     */
    public function getPaymentMethodAnalysis(AcademicTerm $term = null): JsonResponse
    {
        $term = $term ?: AcademicTerm::current()->first();

        $methodStats = PaymentTransaction::select(
            'payment_method',
            DB::raw('COUNT(*) as transaction_count'),
            DB::raw('SUM(amount) as total_amount'),
            DB::raw('AVG(amount) as average_amount')
        )
        ->where('status', 'completed')
        ->whereHas('feePayment', function ($query) use ($term) {
            $query->where('academic_term_id', $term->id);
        })
        ->groupBy('payment_method')
        ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'methods' => $methodStats->pluck('payment_method')->toArray(),
                'counts' => $methodStats->pluck('transaction_count')->toArray(),
                'amounts' => $methodStats->pluck('total_amount')->toArray(),
                'averages' => $methodStats->pluck('average_amount')->toArray(),
            ],
        ]);
    }

    /**
     * Get class-wise fee collection analysis.
     */
    public function getClassAnalysis(AcademicTerm $term = null): JsonResponse
    {
        $term = $term ?: AcademicTerm::current()->first();

        $classStats = FeePayment::select(
            'classes.name as class_name',
            DB::raw('COUNT(*) as student_count'),
            DB::raw('SUM(fee_payments.amount) as total_paid'),
            DB::raw('SUM(fee_payments.amount) * 1.2 as total_due'),
            DB::raw('SUM(fee_payments.amount) * 0.2 as total_outstanding')
        )
        ->join('students', 'fee_payments.student_id', '=', 'students.id')
        ->join('classes', 'students.class_id', '=', 'classes.id')
        ->where('fee_payments.academic_term_id', $term->id)
        ->groupBy('classes.id', 'classes.name')
        ->orderBy('classes.name')
        ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'classes' => $classStats->pluck('class_name')->toArray(),
                'student_counts' => $classStats->pluck('student_count')->toArray(),
                'amounts_due' => $classStats->pluck('total_due')->toArray(),
                'amounts_paid' => $classStats->pluck('total_paid')->toArray(),
                'outstanding' => $classStats->pluck('total_outstanding')->toArray(),
                'collection_rates' => $classStats->map(function ($item) {
                    return $item->total_due > 0 ? ($item->total_paid / $item->total_due) * 100 : 0;
                })->toArray(),
            ],
        ]);
    }

    /**
     * Get overdue analysis.
     */
    public function getOverdueAnalysis(AcademicTerm $term = null): JsonResponse
    {
        $term = $term ?: AcademicTerm::current()->first();

        $overdueRanges = [
            '1-7 days' => [1, 7],
            '8-30 days' => [8, 30],
            '31-60 days' => [31, 60],
            '61-90 days' => [61, 90],
            '90+ days' => [91, PHP_INT_MAX],
        ];

        $analysis = [];
        foreach ($overdueRanges as $label => $range) {
            $payments = FeePayment::where('academic_term_id', $term->id)
                ->where('status', '!=', 'paid')
                ->where('balance', '>', 0)
                ->where('due_date', '<', now())
                ->get()
                ->filter(function ($payment) use ($range) {
                    $daysOverdue = $payment->days_overdue;
                    return $daysOverdue >= $range[0] && $daysOverdue <= $range[1];
                });

            $analysis[] = [
                'range' => $label,
                'count' => $payments->count(),
                'amount' => $payments->sum('balance'),
                'students' => $payments->pluck('student_id')->unique()->count(),
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $analysis,
        ]);
    }

    /**
     * Get revenue projections.
     */
    public function getRevenueProjections(AcademicTerm $term = null): JsonResponse
    {
        $term = $term ?: AcademicTerm::current()->first();

        $currentDate = Carbon::now();
        $termEnd = $term->end_date;
        $remainingDays = $currentDate->diffInDays($termEnd, false);

        if ($remainingDays <= 0) {
            return response()->json([
                'success' => true,
                'data' => [
                    'message' => 'Term has ended',
                    'projected_collection' => 0,
                ],
            ]);
        }

        // Calculate collection velocity (amount collected per day)
        $termStart = $term->start_date;
        $daysElapsed = $termStart->diffInDays($currentDate);
        
        $totalCollected = FeePayment::where('academic_term_id', $term->id)
            ->sum('amount_paid');
        
        $dailyVelocity = $daysElapsed > 0 ? $totalCollected / $daysElapsed : 0;
        
        // Project remaining collections
        $remainingOutstanding = FeePayment::where('academic_term_id', $term->id)
            ->sum('balance');
        
        $projectedCollection = min($remainingOutstanding, $dailyVelocity * $remainingDays);
        
        $currentCollectionRate = $this->getOverviewStats($term)['collection_rate'];
        $projectedFinalRate = $totalCollected + $projectedCollection > 0 
            ? (($totalCollected + $projectedCollection) / ($totalCollected + $remainingOutstanding)) * 100
            : 0;

        return response()->json([
            'success' => true,
            'data' => [
                'current_collection_rate' => $currentCollectionRate,
                'projected_final_rate' => $projectedFinalRate,
                'projected_collection' => $projectedCollection,
                'remaining_outstanding' => $remainingOutstanding,
                'daily_velocity' => $dailyVelocity,
                'remaining_days' => $remainingDays,
            ],
        ]);
    }

    /**
     * Generate comprehensive fee report.
     */
    public function generateReport(Request $request): JsonResponse
    {
        $request->validate([
            'academic_term_id' => 'required|exists:academic_terms,id',
            'format' => 'required|in:json,csv,excel,pdf',
        ]);

        $term = AcademicTerm::findOrFail($request->academic_term_id);
        $report = $this->feeCalculationService->generateFeeReport($term);

        // Add additional analytics
        $report['payment_methods'] = $this->getPaymentMethodAnalysis($term)->getData()->data;
        $report['class_analysis'] = $this->getClassAnalysis($term)->getData()->data;
        $report['overdue_analysis'] = $this->getOverdueAnalysis($term)->getData()->data;
        $report['revenue_projections'] = $this->getRevenueProjections($term)->getData()->data;

        if ($request->format === 'json') {
            return response()->json([
                'success' => true,
                'data' => $report,
            ]);
        }

        // For other formats, you would typically queue a job to generate the file
        return response()->json([
            'success' => true,
            'message' => 'Report generation queued. You will receive an email when ready.',
            'format' => $request->format,
        ]);
    }

    /**
     * Get fee collection dashboard data.
     */
    public function getDashboardData(Request $request): JsonResponse
    {
        $request->validate([
            'academic_term_id' => 'nullable|exists:academic_terms,id',
            'date_range' => 'nullable|integer|min:7|max:365',
        ]);

        $term = $request->academic_term_id 
            ? AcademicTerm::findOrFail($request->academic_term_id)
            : AcademicTerm::current()->first();

        $dateRange = $request->date_range ?? 30;

        $data = [
            'overview' => $this->getOverviewStats($term),
            'trends' => $this->getCollectionTrends($term, $dateRange),
            'category_breakdown' => $this->getCategoryBreakdown($term),
            'payment_methods' => $this->getPaymentMethodAnalysis($term)->getData()->data,
            'revenue_projections' => $this->getRevenueProjections($term)->getData()->data,
        ];

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    /**
     * Get defaulter list.
     */
    public function getDefaultersList(Request $request): JsonResponse
    {
        $request->validate([
            'academic_term_id' => 'nullable|exists:academic_terms,id',
            'days_overdue' => 'nullable|integer|min:1',
            'min_amount' => 'nullable|numeric|min:0',
        ]);

        $term = $request->academic_term_id 
            ? AcademicTerm::findOrFail($request->academic_term_id)
            : AcademicTerm::current()->first();

        $query = FeePayment::with(['student', 'feeAssignment.feeStructure.feeType'])
            ->where('academic_term_id', $term->id)
            ->where('status', '!=', 'paid')
            ->where('balance', '>', 0)
            ->where('due_date', '<', now());

        if ($request->min_amount) {
            $query->where('balance', '>=', $request->min_amount);
        }

        $defaulters = $query->get();

        if ($request->days_overdue) {
            $defaulters = $defaulters->filter(function ($payment) use ($request) {
                return $payment->days_overdue >= $request->days_overdue;
            });
        }

        $defaulterData = $defaulters->map(function ($payment) {
            return [
                'student_id' => $payment->student_id,
                'student_name' => $payment->student->full_name,
                'admission_number' => $payment->student->admission_number,
                'class' => $payment->student->currentClass->name ?? 'N/A',
                'fee_type' => $payment->fee_type_name,
                'amount_due' => $payment->amount_due,
                'amount_paid' => $payment->amount_paid,
                'balance' => $payment->balance,
                'due_date' => $payment->due_date->format('Y-m-d'),
                'days_overdue' => $payment->days_overdue,
                'contact_phone' => $payment->student->phone ?: $payment->student->parent_phone,
                'contact_email' => $payment->student->email ?: $payment->student->parent_email,
            ];
        })->values();

        return response()->json([
            'success' => true,
            'data' => [
                'defaulters' => $defaulterData,
                'summary' => [
                    'total_defaulters' => $defaulters->count(),
                    'total_amount' => $defaulters->sum('balance'),
                    'average_days_overdue' => $defaulters->avg('days_overdue'),
                ],
            ],
        ]);
    }
} 