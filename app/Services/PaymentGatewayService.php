<?php

namespace App\Services;

use App\Models\PaymentTransaction;
use App\Models\FeePayment;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaymentGatewayService
{
    protected array $gateways = [
        'stripe' => \App\Services\Gateways\StripeGateway::class,
        'paypal' => \App\Services\Gateways\PayPalGateway::class,
        'flutterwave' => \App\Services\Gateways\FlutterwaveGateway::class,
        'paystack' => \App\Services\Gateways\PaystackGateway::class,
    ];

    /**
     * Process payment through the specified gateway.
     */
    public function processPayment(
        PaymentTransaction $transaction,
        array $paymentData = []
    ): array {
        $gateway = $this->getGateway($transaction->payment_gateway);
        
        try {
            $transaction->markAsProcessing();
            
            $response = $gateway->processPayment($transaction, $paymentData);
            
            if ($response['success']) {
                $transaction->markAsCompleted($response['data']);
                
                // Create receipt
                $receipt = $transaction->createReceipt();
                
                return [
                    'success' => true,
                    'transaction_id' => $transaction->id,
                    'receipt_id' => $receipt->id,
                    'message' => 'Payment processed successfully',
                    'data' => $response['data'],
                ];
            } else {
                $transaction->markAsFailed($response['message'], $response['data']);
                
                return [
                    'success' => false,
                    'message' => $response['message'],
                    'data' => $response['data'],
                ];
            }
        } catch (Exception $e) {
            $transaction->markAsFailed($e->getMessage());
            
            Log::error('Payment processing failed', [
                'transaction_id' => $transaction->id,
                'gateway' => $transaction->payment_gateway,
                'error' => $e->getMessage(),
            ]);
            
            return [
                'success' => false,
                'message' => 'Payment processing failed: ' . $e->getMessage(),
                'data' => [],
            ];
        }
    }

    /**
     * Initialize payment with gateway.
     */
    public function initializePayment(
        FeePayment $feePayment,
        float $amount,
        string $gatewayName,
        array $paymentData = []
    ): array {
        $gateway = $this->getGateway($gatewayName);
        
        try {
            // Create payment transaction
            $transaction = $feePayment->createPaymentTransaction(
                $amount,
                'online',
                $gatewayName,
                $paymentData
            );
            
            $response = $gateway->initializePayment($transaction, $paymentData);
            
            if ($response['success']) {
                $transaction->gateway_transaction_id = $response['data']['gateway_transaction_id'] ?? null;
                $transaction->save();
                
                return [
                    'success' => true,
                    'transaction_id' => $transaction->id,
                    'payment_url' => $response['data']['payment_url'] ?? null,
                    'reference' => $response['data']['reference'] ?? null,
                    'data' => $response['data'],
                ];
            } else {
                $transaction->markAsFailed($response['message'], $response['data']);
                
                return [
                    'success' => false,
                    'message' => $response['message'],
                    'data' => $response['data'],
                ];
            }
        } catch (Exception $e) {
            Log::error('Payment initialization failed', [
                'fee_payment_id' => $feePayment->id,
                'gateway' => $gatewayName,
                'error' => $e->getMessage(),
            ]);
            
            return [
                'success' => false,
                'message' => 'Payment initialization failed: ' . $e->getMessage(),
                'data' => [],
            ];
        }
    }

    /**
     * Verify payment status with gateway.
     */
    public function verifyPayment(PaymentTransaction $transaction): array
    {
        $gateway = $this->getGateway($transaction->payment_gateway);
        
        try {
            $response = $gateway->verifyPayment($transaction);
            
            if ($response['success']) {
                if ($response['data']['status'] === 'completed') {
                    $transaction->markAsCompleted($response['data']);
                    
                    return [
                        'success' => true,
                        'status' => 'completed',
                        'message' => 'Payment verified successfully',
                        'data' => $response['data'],
                    ];
                } else {
                    return [
                        'success' => true,
                        'status' => $response['data']['status'],
                        'message' => 'Payment status updated',
                        'data' => $response['data'],
                    ];
                }
            } else {
                return [
                    'success' => false,
                    'message' => $response['message'],
                    'data' => $response['data'],
                ];
            }
        } catch (Exception $e) {
            Log::error('Payment verification failed', [
                'transaction_id' => $transaction->id,
                'gateway' => $transaction->payment_gateway,
                'error' => $e->getMessage(),
            ]);
            
            return [
                'success' => false,
                'message' => 'Payment verification failed: ' . $e->getMessage(),
                'data' => [],
            ];
        }
    }

    /**
     * Handle webhook from payment gateway.
     */
    public function handleWebhook(string $gatewayName, array $payload): array
    {
        $gateway = $this->getGateway($gatewayName);
        
        try {
            $response = $gateway->handleWebhook($payload);
            
            if ($response['success'] && isset($response['transaction_id'])) {
                $transaction = PaymentTransaction::find($response['transaction_id']);
                
                if ($transaction) {
                    switch ($response['event']) {
                        case 'payment.completed':
                            $transaction->markAsCompleted($response['data']);
                            break;
                        case 'payment.failed':
                            $transaction->markAsFailed($response['message'], $response['data']);
                            break;
                        case 'payment.cancelled':
                            $transaction->markAsCancelled();
                            break;
                    }
                }
            }
            
            return $response;
        } catch (Exception $e) {
            Log::error('Webhook handling failed', [
                'gateway' => $gatewayName,
                'payload' => $payload,
                'error' => $e->getMessage(),
            ]);
            
            return [
                'success' => false,
                'message' => 'Webhook handling failed: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Refund payment through gateway.
     */
    public function refundPayment(
        PaymentTransaction $transaction,
        float $amount = null,
        string $reason = null
    ): array {
        $gateway = $this->getGateway($transaction->payment_gateway);
        
        try {
            $refundAmount = $amount ?? $transaction->amount;
            
            $response = $gateway->refundPayment($transaction, $refundAmount, $reason);
            
            if ($response['success']) {
                $transaction->markAsRefunded();
                
                return [
                    'success' => true,
                    'message' => 'Payment refunded successfully',
                    'data' => $response['data'],
                ];
            } else {
                return [
                    'success' => false,
                    'message' => $response['message'],
                    'data' => $response['data'],
                ];
            }
        } catch (Exception $e) {
            Log::error('Payment refund failed', [
                'transaction_id' => $transaction->id,
                'gateway' => $transaction->payment_gateway,
                'error' => $e->getMessage(),
            ]);
            
            return [
                'success' => false,
                'message' => 'Payment refund failed: ' . $e->getMessage(),
                'data' => [],
            ];
        }
    }

    /**
     * Get available payment gateways.
     */
    public function getAvailableGateways(): array
    {
        return collect($this->gateways)->map(function ($class, $name) {
            $gateway = new $class();
            return [
                'name' => $name,
                'display_name' => $gateway->getDisplayName(),
                'supported_methods' => $gateway->getSupportedMethods(),
                'is_enabled' => $gateway->isEnabled(),
                'configuration' => $gateway->getConfiguration(),
            ];
        })->toArray();
    }

    /**
     * Get gateway instance.
     */
    protected function getGateway(string $gatewayName): object
    {
        if (!isset($this->gateways[$gatewayName])) {
            throw new Exception("Gateway '{$gatewayName}' is not supported");
        }

        $gatewayClass = $this->gateways[$gatewayName];
        return new $gatewayClass();
    }
}

// Base Gateway Interface
interface PaymentGatewayInterface
{
    public function initializePayment(PaymentTransaction $transaction, array $data): array;
    public function processPayment(PaymentTransaction $transaction, array $data): array;
    public function verifyPayment(PaymentTransaction $transaction): array;
    public function refundPayment(PaymentTransaction $transaction, float $amount, string $reason = null): array;
    public function handleWebhook(array $payload): array;
    public function getDisplayName(): string;
    public function getSupportedMethods(): array;
    public function isEnabled(): bool;
    public function getConfiguration(): array;
}

// Abstract Base Gateway Class
abstract class BasePaymentGateway implements PaymentGatewayInterface
{
    protected array $config = [];

    public function __construct()
    {
        $this->config = $this->getConfiguration();
    }

    public function isEnabled(): bool
    {
        return $this->config['enabled'] ?? false;
    }

    protected function makeRequest(string $method, string $url, array $data = [], array $headers = []): array
    {
        $response = Http::withHeaders($headers)
            ->timeout(30)
            ->$method($url, $data);

        if ($response->successful()) {
            return [
                'success' => true,
                'data' => $response->json(),
            ];
        } else {
            return [
                'success' => false,
                'message' => $response->body(),
                'data' => [],
            ];
        }
    }

    protected function generateReference(): string
    {
        return 'PAY_' . now()->format('YmdHis') . '_' . strtoupper(substr(md5(uniqid()), 0, 8));
    }

    protected function buildCallbackUrl(PaymentTransaction $transaction): string
    {
        return route('payment.callback', [
            'gateway' => $transaction->payment_gateway,
            'transaction' => $transaction->id,
        ]);
    }

    protected function buildWebhookUrl(string $gatewayName): string
    {
        return route('payment.webhook', ['gateway' => $gatewayName]);
    }
} 