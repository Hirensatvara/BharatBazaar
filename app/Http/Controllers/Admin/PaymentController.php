<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentTransaction;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request, PaymentService $paymentService)
    {
        $metrics = $paymentService->getMetrics();

        $query = PaymentTransaction::with('order.user')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('gateway')) {
            $query->where('gateway', $request->gateway);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('transaction_id', 'like', "%{$search}%")
                  ->orWhere('gateway_payment_id', 'like', "%{$search}%")
                  ->orWhere('payer_name', 'like', "%{$search}%")
                  ->orWhere('payer_email', 'like', "%{$search}%")
                  ->orWhereHas('order', function ($oq) use ($search) {
                      $oq->where('order_number', 'like', "%{$search}%");
                  });
            });
        }

        $transactions = $query->paginate(15)->withQueryString();

        return view('admin.payments.index', compact('metrics', 'transactions'));
    }

    public function verify(Request $request, $id, PaymentService $paymentService)
    {
        $transaction = PaymentTransaction::with('order')->findOrFail($id);

        if ($transaction->status === 'success') {
            return back()->with('info', 'This transaction is already marked as verified and paid.');
        }

        $paymentService->verifyPayment($transaction->order, [
            'razorpay_order_id'   => $transaction->gateway_order_id,
            'razorpay_payment_id' => $transaction->gateway_payment_id ?: ('pay_admin_verified_' . time()),
            'razorpay_signature'  => $transaction->gateway_signature ?: 'admin_manual_verification',
            'gateway'             => $transaction->gateway ?: 'razorpay',
            'method'              => $transaction->payment_method ?: ($transaction->gateway === 'cod' ? 'cod' : 'razorpay'),
        ]);

        return back()->with('success', "Transaction #{$transaction->transaction_id} verified and marked as paid.");
    }
}
