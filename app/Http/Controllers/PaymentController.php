<?php

namespace App\Http\Controllers;

use App\Models\FeePayment;
use App\Models\PaymentTransaction;
use App\Models\PaymentReceipt;
use App\Services\PaymentGatewayService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    protected PaymentGatewayService $paymentGatewayService;

    public function __construct(PaymentGatewayService $paymentGatewayService)
    {
        $this->paymentGatewayService = $paymentGatewayService;
    }

    /**
     * Display payment form.
     */
    public function show(FeePayment $feePayment): View
    {
        $feePayment->load(['student', 'academicTerm', 'feeAssignment.feeStructure.feeType']);
        
        $availableGateways = $this->paymentGatewayService->getAvailableGateways();
        $paymentMethods = PaymentTransaction::getPaymentMethods();

        return view('payments.show', compact('feePayment', 'availableGateways', 'paymentMethods'));
    }

    /**
     * Process manual payment (cash, bank transfer, etc.).
     */
    public function processManualPayment(Request $request): JsonResponse
    {
        $request->validate([
            'fee_payment_id' => 'required|exists:fee_payments,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,bank_transfer,cheque',
            'reference_number' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $feePayment = FeePayment::findOrFail($request->fee_payment_id);
            
            // Validate payment amount
            if ($request->amount > $feePayment->balance) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment amount cannot exceed outstanding balance.',
                ], 400);
            }

            // Process payment
            $transaction = $feePayment->processPayment(
                $request->amount,
                $request->payment_method,
                null,
                [
                    'reference_number' => $request->reference_number,
                    'notes' => $request->notes,
                ]
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Payment processed successfully.',
                'transaction_id' => $transaction->id,
                'receipt_url' => $transaction->paymentReceipt 
                    ? route('payments.receipt', $transaction->paymentReceipt->id)
                    : null,
            ]);
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json([
                'success' => false,
                'message' => 'Payment processing failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Initialize online payment.
     */
    public function initializeOnlinePayment(Request $request): JsonResponse
    {
        $request->validate([
            'fee_payment_id' => 'required|exists:fee_payments,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_gateway' => 'required|string',
            'callback_url' => 'nullable|url',
        ]);

        try {
            $feePayment = FeePayment::findOrFail($request->fee_payment_id);
            
            // Validate payment amount
            if ($request->amount > $feePayment->balance) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment amount cannot exceed outstanding balance.',
                ], 400);
            }

            $paymentData = [
                'amount' => $request->amount,
                'currency' => 'NGN', // Changed from USD to NGN
                'callback_url' => $request->callback_url,
                'customer_email' => $feePayment->student->email,
                'customer_name' => $feePayment->student->full_name,
                'description' => $feePayment->payment_description,
            ];

            $response = $this->paymentGatewayService->initializePayment(
                $feePayment,
                $request->amount,
                $request->payment_gateway,
                $paymentData
            );

            return response()->json($response);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Payment initialization failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Handle payment callback.
     */
    public function handleCallback(Request $request, string $gateway, int $transactionId): RedirectResponse
    {
        try {
            $transaction = PaymentTransaction::findOrFail($transactionId);
            
            $response = $this->paymentGatewayService->verifyPayment($transaction);
            
            if ($response['success'] && $response['status'] === 'completed') {
                return redirect()->route('payments.success', $transaction->id)
                    ->with('success', 'Payment completed successfully!');
            } else {
                return redirect()->route('payments.failed', $transaction->id)
                    ->with('error', $response['message'] ?? 'Payment verification failed.');
            }
        } catch (\Exception $e) {
            return redirect()->route('payments.failed', $transactionId)
                ->with('error', 'Payment verification failed: ' . $e->getMessage());
        }
    }

    /**
     * Handle payment webhook.
     */
    public function handleWebhook(Request $request, string $gateway): JsonResponse
    {
        try {
            $response = $this->paymentGatewayService->handleWebhook($gateway, $request->all());
            
            return response()->json($response);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Webhook handling failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display payment success page.
     */
    public function paymentSuccess(PaymentTransaction $transaction): View
    {
        $transaction->load(['feePayment.student', 'paymentReceipt']);
        
        return view('payments.success', compact('transaction'));
    }

    /**
     * Display payment failed page.
     */
    public function paymentFailed(PaymentTransaction $transaction): View
    {
        $transaction->load(['feePayment.student']);
        
        return view('payments.failed', compact('transaction'));
    }

    /**
     * Display payment receipt.
     */
    public function receipt(PaymentReceipt $receipt): View
    {
        $receipt->load(['paymentTransaction.feePayment.student']);
        
        return view('payments.receipt', compact('receipt'));
    }

    /**
     * Download payment receipt PDF.
     */
    public function downloadReceipt(PaymentReceipt $receipt)
    {
        if (!$receipt->hasFile()) {
            $receipt->generatePdf();
        }

        return Storage::download($receipt->file_path, "receipt-{$receipt->receipt_number}.pdf");
    }

    /**
     * Email payment receipt.
     */
    public function emailReceipt(Request $request, PaymentReceipt $receipt): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        try {
            $receipt->sendViaEmail($request->email);
            
            return response()->json([
                'success' => true,
                'message' => 'Receipt sent successfully.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send receipt: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display payment history.
     */
    public function paymentHistory(Request $request): View
    {
        $request->validate([
            'student_id' => 'nullable|exists:students,id',
            'academic_term_id' => 'nullable|exists:academic_terms,id',
            'status' => 'nullable|in:pending,processing,completed,failed,cancelled,refunded',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date',
        ]);

        $query = PaymentTransaction::with(['feePayment.student', 'feePayment.academicTerm', 'paymentReceipt'])
            ->orderBy('created_at', 'desc');

        if ($request->student_id) {
            $query->whereHas('feePayment', function ($q) use ($request) {
                $q->where('student_id', $request->student_id);
            });
        }

        if ($request->academic_term_id) {
            $query->whereHas('feePayment', function ($q) use ($request) {
                $q->where('academic_term_id', $request->academic_term_id);
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $transactions = $query->paginate(20);

        return view('payments.history', compact('transactions'));
    }

    /**
     * Refund payment.
     */
    public function refundPayment(Request $request): JsonResponse
    {
        $request->validate([
            'transaction_id' => 'required|exists:payment_transactions,id',
            'amount' => 'nullable|numeric|min:0.01',
            'reason' => 'required|string',
        ]);

        try {
            $transaction = PaymentTransaction::findOrFail($request->transaction_id);
            
            if (!$transaction->isCompleted()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Can only refund completed transactions.',
                ], 400);
            }

            $response = $this->paymentGatewayService->refundPayment(
                $transaction,
                $request->amount,
                $request->reason
            );

            return response()->json($response);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Refund failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get payment statistics.
     */
    public function getStatistics(Request $request): JsonResponse
    {
        $request->validate([
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date',
            'academic_term_id' => 'nullable|exists:academic_terms,id',
        ]);

        $query = PaymentTransaction::query();

        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->academic_term_id) {
            $query->whereHas('feePayment', function ($q) use ($request) {
                $q->where('academic_term_id', $request->academic_term_id);
            });
        }

        $transactions = $query->get();

        $stats = [
            'total_transactions' => $transactions->count(),
            'total_amount' => $transactions->sum('amount'),
            'completed_transactions' => $transactions->where('status', 'completed')->count(),
            'completed_amount' => $transactions->where('status', 'completed')->sum('amount'),
            'failed_transactions' => $transactions->where('status', 'failed')->count(),
            'pending_transactions' => $transactions->where('status', 'pending')->count(),
            'by_method' => $transactions->groupBy('payment_method')->map->count(),
            'by_gateway' => $transactions->groupBy('payment_gateway')->map->count(),
            'by_status' => $transactions->groupBy('status')->map->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats,
        ]);
    }

    /**
     * Validate payment amount.
     */
    public function validatePaymentAmount(Request $request): JsonResponse
    {
        $request->validate([
            'fee_payment_id' => 'required|exists:fee_payments,id',
            'amount' => 'required|numeric|min:0.01',
        ]);

        $feePayment = FeePayment::findOrFail($request->fee_payment_id);

        if ($request->amount > $feePayment->balance) {
            return response()->json([
                'valid' => false,
                'message' => 'Payment amount cannot exceed outstanding balance.',
                'max_amount' => $feePayment->balance,
            ]);
        }

        return response()->json([
            'valid' => true,
            'amount' => $request->amount,
            'balance_after' => $feePayment->balance - $request->amount,
        ]);
    }
} 