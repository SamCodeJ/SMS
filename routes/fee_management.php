<?php

use App\Http\Controllers\FeeManagementController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\FeeAnalyticsController;
use Illuminate\Support\Facades\Route;

// Fee Management Routes
Route::middleware(['auth', 'role:super_admin|admin|finance'])->group(function () {
    // Fee Management Dashboard
    Route::get('/fee-management', [FeeManagementController::class, 'index'])->name('fee-management.index');
    
    // Fee Types Management
    Route::get('/fee-management/fee-types', [FeeManagementController::class, 'feeTypes'])->name('fee-management.fee-types');
    Route::post('/fee-management/fee-types', [FeeManagementController::class, 'storeFeeType'])->name('fee-management.fee-types.store');
    
    // Fee Structures Management
    Route::get('/fee-management/fee-structures', [FeeManagementController::class, 'feeStructures'])->name('fee-management.fee-structures');
    Route::post('/fee-management/fee-structures', [FeeManagementController::class, 'storeFeeStructure'])->name('fee-management.fee-structures.store');
    Route::post('/fee-management/generate-fee-structures', [FeeManagementController::class, 'generateFeeStructures'])->name('fee-management.generate-structures');
    
    // Fee Assignments Management
    Route::get('/fee-management/fee-assignments', [FeeManagementController::class, 'feeAssignments'])->name('fee-management.fee-assignments');
    Route::post('/fee-management/bulk-assign-fees', [FeeManagementController::class, 'bulkAssignFees'])->name('fee-management.bulk-assign');
    Route::post('/fee-management/bulk-apply-discount', [FeeManagementController::class, 'bulkApplyDiscount'])->name('fee-management.bulk-discount');
    Route::post('/fee-management/bulk-apply-waiver', [FeeManagementController::class, 'bulkApplyWaiver'])->name('fee-management.bulk-waiver');
    
    // Outstanding and Overdue Fees
    Route::get('/fee-management/outstanding-fees', [FeeManagementController::class, 'outstandingFees'])->name('fee-management.outstanding');
    Route::get('/fee-management/overdue-fees', [FeeManagementController::class, 'overdueFees'])->name('fee-management.overdue');
    Route::post('/fee-management/process-late-fees', [FeeManagementController::class, 'processLateFees'])->name('fee-management.process-late-fees');
    
    // Reports and Analytics
    Route::get('/fee-management/statistics', [FeeManagementController::class, 'getStatistics'])->name('fee-management.statistics');
    Route::get('/fee-management/student-summary', [FeeManagementController::class, 'getStudentFeeSummary'])->name('fee-management.student-summary');
    Route::post('/fee-management/export', [FeeManagementController::class, 'exportFees'])->name('fee-management.export');
});

// Payment Routes
Route::middleware(['auth'])->group(function () {
    // Payment Forms and Processing
    Route::get('/payments/{feePayment}', [PaymentController::class, 'show'])->name('payments.show');
    Route::post('/payments/manual', [PaymentController::class, 'processManualPayment'])->name('payments.manual');
    Route::post('/payments/online/initialize', [PaymentController::class, 'initializeOnlinePayment'])->name('payments.online.initialize');
    Route::post('/payments/validate-amount', [PaymentController::class, 'validatePaymentAmount'])->name('payments.validate-amount');
    
    // Payment Callbacks and Webhooks
    Route::get('/payments/callback/{gateway}/{transaction}', [PaymentController::class, 'handleCallback'])->name('payment.callback');
    Route::post('/payments/webhook/{gateway}', [PaymentController::class, 'handleWebhook'])->name('payment.webhook');
    
    // Payment Results
    Route::get('/payments/success/{transaction}', [PaymentController::class, 'paymentSuccess'])->name('payments.success');
    Route::get('/payments/failed/{transaction}', [PaymentController::class, 'paymentFailed'])->name('payments.failed');
    
    // Payment History and Receipts
    Route::get('/payments/history', [PaymentController::class, 'paymentHistory'])->name('payments.history');
    Route::get('/payments/receipt/{receipt}', [PaymentController::class, 'receipt'])->name('payments.receipt');
    Route::get('/payments/receipt/{receipt}/download', [PaymentController::class, 'downloadReceipt'])->name('payments.receipt.download');
    Route::post('/payments/receipt/{receipt}/email', [PaymentController::class, 'emailReceipt'])->name('payments.receipt.email');
    
    // Payment Statistics
    Route::get('/payments/statistics', [PaymentController::class, 'getStatistics'])->name('payments.statistics');
});

// Admin Payment Management
Route::middleware(['auth', 'role:super_admin|admin|finance'])->group(function () {
    Route::post('/payments/refund', [PaymentController::class, 'refundPayment'])->name('payments.refund');
});

// Fee Analytics Routes
Route::middleware(['auth', 'role:super_admin|admin|finance'])->group(function () {
    // Analytics Dashboard
    Route::get('/fee-analytics', [FeeAnalyticsController::class, 'index'])->name('fee-analytics.index');
    
    // Reports
    Route::get('/fee-analytics/detailed-report', [FeeAnalyticsController::class, 'getDetailedReport'])->name('fee-analytics.detailed-report');
    Route::get('/fee-analytics/revenue-trends', [FeeAnalyticsController::class, 'getRevenueTrends'])->name('fee-analytics.revenue-trends');
    Route::get('/fee-analytics/payment-analytics', [FeeAnalyticsController::class, 'getPaymentAnalytics'])->name('fee-analytics.payment-analytics');
    Route::get('/fee-analytics/collection-efficiency', [FeeAnalyticsController::class, 'getCollectionEfficiency'])->name('fee-analytics.collection-efficiency');
});

// Student and Parent Access Routes
Route::middleware(['auth', 'role:student|parent'])->group(function () {
    // View own fees and make payments
    Route::get('/my-fees', [PaymentController::class, 'myFees'])->name('my-fees');
    Route::get('/my-payment-history', [PaymentController::class, 'myPaymentHistory'])->name('my-payment-history');
});

// Academic Access Control Routes
Route::middleware(['auth'])->group(function () {
    // Check fee payment status for academic access
    Route::get('/academic-access-check', function () {
        $user = auth()->user();
        
        if ($user->hasRole('student')) {
            $student = $user->student;
            $hasOutstandingFees = $student->feePayments()
                ->withRestrictedAccess()
                ->exists();
                
            return response()->json([
                'can_access' => !$hasOutstandingFees,
                'restricted_due_to_fees' => $hasOutstandingFees,
            ]);
        }
        
        return response()->json(['can_access' => true]);
    })->name('academic.access.check');
}); 