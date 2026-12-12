<?php

namespace App\Services;

use App\Models\Order;
use App\Models\PaymentTransaction;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class PaymentService
{
    protected string $keyId;
    protected string $keySecret;
    protected string $webhookSecret;
    protected string $merchantName;
    protected string $currency;
    protected string $mode;

    public function __construct()
    {
        $this->keyId         = trim((string) config('services.razorpay.key_id', ''));
        $this->keySecret     = trim((string) config('services.razorpay.key_secret', ''));
        $this->webhookSecret = trim((string) config('services.razorpay.webhook_secret', ''));
        $this->merchantName  = trim((string) config('services.razorpay.merchant_name', config('app.name', 'BharatBazaar')));
        $this->currency      = strtoupper(trim((string) config('services.razorpay.currency', 'INR')));
        $this->mode          = strtolower(trim((string) config('services.razorpay.mode', 'test')));
    }

    public function isConfigured(): bool
    {
        return $this->keyId !== '' && $this->keySecret !== '';
    }

    /**
     * Create a Razorpay order (live/test API when configured, local sandbox fallback otherwise)
     * and persist the pending PaymentTransaction record.
     */
    public function createRazorpayOrder(Order $order): array
    {
        $amountInPaise = (int) round(((float) $order->total_amount) * 100);
        $configured = $this->isConfigured();
        $apiPayload = [];

        if ($configured) {
            $response = Http::withBasicAuth($this->keyId, $this->keySecret)
                ->acceptJson()
                ->timeout(15)
                ->post('https://api.razorpay.com/v1/orders', [
                    'amount'          => $amountInPaise,
                    'currency'        => $this->currency,
                    'receipt'         => $order->order_number,
                    'payment_capture' => 1,
                    'notes'           => [
                        'order_number'   => $order->order_number,
                        'customer_email' => $order->customer_email,
                    ],
                ]);

            if (!$response->successful()) {
                $message = $response->json('error.description') ?: 'Unable to initialize Razorpay order.';
                throw new RuntimeException($message);
            }

            $apiPayload = $response->json() ?? [];
            $razorpayOrderId = (string) ($apiPayload['id'] ?? '');
            if ($razorpayOrderId === '') {
                throw new RuntimeException('Razorpay did not return an order identifier.');
            }
        } else {
            $razorpayOrderId = 'order_test_' . Str::upper(Str::random(14));
        }

        $transaction = PaymentTransaction::where('order_id', $order->id)
            ->where('status', 'pending')
            ->latest()
            ->first();

        $transactionData = [
            'gateway'          => 'razorpay',
            'payment_method'   => 'razorpay',
            'amount'           => $order->total_amount,
            'currency'         => $this->currency,
            'status'           => 'pending',
            'gateway_order_id' => $razorpayOrderId,
            'payer_name'       => $order->customer_name,
            'payer_email'      => $order->customer_email,
            'payer_phone'      => $order->customer_phone,
            'raw_response'     => json_encode([
                'provider'    => 'razorpay',
                'configured'  => $configured,
                'mode'        => $this->mode,
                'order_reply' => $apiPayload,
            ]),
        ];

        if ($transaction) {
            $transaction->update($transactionData);
        } else {
            $transaction = PaymentTransaction::create(array_merge($transactionData, [
                'order_id'       => $order->id,
                'transaction_id' => 'TXN-' . strtoupper(Str::random(6)) . '-' . time(),
            ]));
        }

        return [
            'is_configured'     => $configured,
            'key_id'            => $this->keyId,
            'razorpay_order_id' => $razorpayOrderId,
            'amount'            => (float) $order->total_amount,
            'amount_paise'      => $amountInPaise,
            'currency'          => $this->currency,
            'merchant_name'     => $this->merchantName,
            'mode'              => $this->mode,
            'transaction_id'    => $transaction->transaction_id,
            'description'       => 'Order #' . $order->order_number,
            'prefill'           => [
                'name'    => $order->customer_name,
                'email'   => $order->customer_email,
                'contact' => $order->customer_phone,
            ],
        ];
    }

    /**
     * Verify Razorpay HMAC-SHA256 payment signature:
     * hash_hmac('sha256', razorpay_order_id . '|' . razorpay_payment_id, key_secret)
     */
    public function verifySignature(string $razorpayOrderId, string $razorpayPaymentId, string $razorpaySignature, ?string $secretOverride = null): bool
    {
        $secret = $secretOverride ?? $this->keySecret;
        if ($secret === '' || $razorpayOrderId === '' || $razorpayPaymentId === '' || $razorpaySignature === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $razorpayOrderId . '|' . $razorpayPaymentId, $secret);

        return hash_equals($expected, $razorpaySignature);
    }

    public function hasWebhookSecret(): bool
    {
        return $this->webhookSecret !== '';
    }

    /**
     * Verify Razorpay server-to-server webhook signature (X-Razorpay-Signature).
     */
    public function verifyWebhookSignature(string $rawPayload, string $signature, ?string $secretOverride = null): bool
    {
        $secret = $secretOverride ?? $this->webhookSecret;
        if ($secret === '' || $rawPayload === '' || $signature === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $rawPayload, $secret);

        return hash_equals($expected, $signature);
    }

    /**
     * Process Razorpay webhook event idempotently.
     */
    public function handleWebhook(array $eventPayload): array
    {
        $event = (string) ($eventPayload['event'] ?? '');
        $paymentEntity = $eventPayload['payload']['payment']['entity'] ?? [];
        $orderEntity = $eventPayload['payload']['order']['entity'] ?? [];

        $razorpayOrderId = (string) ($paymentEntity['order_id'] ?? $orderEntity['id'] ?? '');
        $razorpayPaymentId = (string) ($paymentEntity['id'] ?? '');
        $orderNumber = (string) ($paymentEntity['notes']['order_number'] ?? $orderEntity['receipt'] ?? '');

        $transaction = $razorpayOrderId !== ''
            ? PaymentTransaction::with('order')->where('gateway_order_id', $razorpayOrderId)->latest()->first()
            : null;

        $order = $transaction?->order
            ?? ($orderNumber !== '' ? Order::where('order_number', $orderNumber)->first() : null);

        if (!$order) {
            return ['handled' => false, 'reason' => 'order_not_found', 'event' => $event];
        }

        if (in_array($event, ['payment.captured', 'order.paid'], true)) {
            if (!$order->isPaid()) {
                $this->verifyPayment($order, [
                    'razorpay_order_id'   => $razorpayOrderId,
                    'razorpay_payment_id' => $razorpayPaymentId !== '' ? $razorpayPaymentId : ('pay_wh_' . Str::lower(Str::random(12))),
                    'razorpay_signature'  => 'razorpay_webhook_verified',
                    'gateway'             => 'razorpay',
                    'method'              => 'razorpay',
                    'webhook_event'       => $event,
                ]);
            }

            return ['handled' => true, 'status' => 'paid', 'order_number' => $order->order_number, 'event' => $event];
        }

        if ($event === 'payment.failed' && $transaction && $transaction->status !== 'success') {
            $transaction->update([
                'status'             => 'failed',
                'gateway_payment_id' => $razorpayPaymentId ?: $transaction->gateway_payment_id,
                'raw_response'       => json_encode([
                    'provider'          => 'razorpay',
                    'webhook_event'     => $event,
                    'error_code'        => $paymentEntity['error_code'] ?? null,
                    'error_description' => $paymentEntity['error_description'] ?? null,
                ]),
            ]);

            return ['handled' => true, 'status' => 'failed', 'order_number' => $order->order_number, 'event' => $event];
        }

        return ['handled' => false, 'reason' => 'ignored_event', 'event' => $event];
    }

    /**
     * Confirm payment & update Order, VendorOrders, and PaymentTransaction ledger.
     */
    public function verifyPayment(Order $order, array $data = []): bool
    {
        $paymentId = $data['razorpay_payment_id']
            ?? $data['payment_id']
            ?? ('pay_' . Str::lower(Str::random(14)));
        $gatewayOrderId = $data['razorpay_order_id'] ?? $data['gateway_order_id'] ?? null;
        $signature = $data['razorpay_signature'] ?? $data['signature'] ?? null;
        $gateway = $data['gateway'] ?? ($order->payment_gateway === 'cod' ? 'cod' : 'razorpay');
        $method = $data['method'] ?? ($gateway === 'cod' ? 'cod' : 'razorpay');

        $order->update([
            'payment_id'      => $paymentId,
            'payment_gateway' => $gateway,
            'payment_method'  => $method,
            'payment_status'  => 'paid',
            'paid_at'         => now(),
            'status'          => $order->status === 'pending' ? 'processing' : $order->status,
        ]);

        foreach ($order->vendorOrders as $vo) {
            if ($vo->status === 'pending') {
                $vo->update(['status' => 'processing']);
            }
        }

        $transaction = PaymentTransaction::where('order_id', $order->id)->latest()->first();
        $rawResponse = array_merge($data, [
            'provider'    => $gateway,
            'verified_at' => now()->toISOString(),
            'status'      => 'PAID_CONFIRMED',
        ]);

        if ($transaction) {
            $transaction->update([
                'status'             => 'success',
                'gateway'            => $gateway,
                'payment_method'     => $method,
                'gateway_order_id'   => $gatewayOrderId ?: $transaction->gateway_order_id,
                'gateway_payment_id' => $paymentId,
                'gateway_signature'  => $signature,
                'raw_response'       => json_encode($rawResponse),
                'paid_at'            => now(),
            ]);
        } else {
            PaymentTransaction::create([
                'order_id'           => $order->id,
                'transaction_id'     => 'TXN-' . strtoupper(Str::random(6)) . '-' . time(),
                'gateway'            => $gateway,
                'payment_method'     => $method,
                'amount'             => $order->total_amount,
                'currency'           => $this->currency,
                'status'             => 'success',
                'gateway_order_id'   => $gatewayOrderId,
                'gateway_payment_id' => $paymentId,
                'gateway_signature'  => $signature,
                'payer_name'         => $order->customer_name,
                'payer_email'        => $order->customer_email,
                'payer_phone'        => $order->customer_phone,
                'raw_response'       => json_encode($rawResponse),
                'paid_at'            => now(),
            ]);
        }

        session()->forget('cart');

        return true;
    }

    /**
     * Get aggregate payment metrics for Admin Financial Dashboard.
     */
    public function getMetrics(): array
    {
        $totalTransactions = PaymentTransaction::count();
        $successfulTransactions = PaymentTransaction::where('status', 'success')->count();
        $totalOnlineVolume = PaymentTransaction::where('status', 'success')
            ->where('gateway', '!=', 'cod')
            ->sum('amount');
        $totalCodVolume = Order::where('payment_method', 'cod')->sum('total_amount');
        $successRate = $totalTransactions > 0
            ? round(($successfulTransactions / $totalTransactions) * 100, 1)
            : 100.0;

        return [
            'total_transactions' => $totalTransactions,
            'successful_count'   => $successfulTransactions,
            'online_volume'      => $totalOnlineVolume,
            'cod_volume'         => $totalCodVolume,
            'total_volume'       => $totalOnlineVolume + $totalCodVolume,
            'success_rate'       => $successRate,
            'is_configured'      => $this->isConfigured(),
            'gateway_status'     => $this->isConfigured() ? 'active' : 'sandbox',
            'gateway_name'       => 'Razorpay',
            'gateway_mode'       => $this->mode,
            'merchant_name'      => $this->merchantName,
            'currency'           => $this->currency,
            'key_id_masked'      => $this->isConfigured()
                ? (substr($this->keyId, 0, min(8, strlen($this->keyId))) . '••••' . substr($this->keyId, -4))
                : null,
        ];
    }
}
