<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RazorpayWebhookController extends Controller
{
    public function __invoke(Request $request, PaymentService $paymentService): JsonResponse
    {
        if (!$paymentService->hasWebhookSecret()) {
            return response()->json([
                'ok'      => false,
                'message' => 'RAZORPAY_WEBHOOK_SECRET is not configured.',
            ], 503);
        }

        $signature = (string) $request->header('X-Razorpay-Signature', '');
        $rawPayload = $request->getContent();

        if (!$paymentService->verifyWebhookSignature($rawPayload, $signature)) {
            return response()->json([
                'ok'      => false,
                'message' => 'Invalid Razorpay webhook signature.',
            ], 403);
        }

        $payload = json_decode($rawPayload, true);
        if (!is_array($payload)) {
            return response()->json([
                'ok'      => false,
                'message' => 'Malformed webhook JSON payload.',
            ], 400);
        }

        $result = $paymentService->handleWebhook($payload);

        return response()->json([
            'ok'     => true,
            'result' => $result,
        ], 200);
    }
}
