<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PayoutRequest;
use Illuminate\Http\Request;

class PayoutController extends Controller
{
    public function index(Request $request)
    {
        $query = PayoutRequest::with('vendor.user');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $payouts = $query->latest()->paginate(15)->withQueryString();

        return view('admin.payouts.index', compact('payouts'));
    }

    public function updateStatus(Request $request, $id)
    {
        $payout = PayoutRequest::with('vendor')->findOrFail($id);

        $request->validate([
            'status' => 'required|in:approved,rejected',
            'admin_note' => 'nullable|string|max:500',
        ]);

        if ($payout->status !== 'pending') {
            return back()->with('error', 'This payout request has already been processed.');
        }

        if ($request->status === 'rejected') {
            // Refund amount back to vendor balance
            $payout->vendor->increment('balance', $payout->amount);
        }

        $payout->update([
            'status' => $request->status,
            'admin_note' => $request->admin_note,
        ]);

        return back()->with('success', "Payout request #{$payout->id} marked as " . ucfirst($request->status));
    }
}
