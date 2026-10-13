<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\PayoutRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PayoutController extends Controller
{
    public function index()
    {
        $vendor = Auth::user()->vendorProfile;
        $payouts = $vendor->payoutRequests()->latest()->paginate(10);

        return view('vendor.payouts.index', compact('vendor', 'payouts'));
    }

    public function store(Request $request)
    {
        $vendor = Auth::user()->vendorProfile;

        $request->validate([
            'amount' => 'required|numeric|min:10|max:' . $vendor->balance,
            'payout_method' => 'required|in:bank_transfer,paypal,upi',
            'payout_details' => 'required|string|max:500',
        ]);

        PayoutRequest::create([
            'vendor_id' => $vendor->id,
            'amount' => $request->amount,
            'payout_method' => $request->payout_method,
            'payout_details' => $request->payout_details,
            'status' => 'pending',
        ]);

        // Deduct from balance
        $vendor->decrement('balance', $request->amount);

        return redirect()->route('vendor.payouts.index')->with('success', 'Payout request submitted successfully. Our admin team will process it shortly.');
    }
}
