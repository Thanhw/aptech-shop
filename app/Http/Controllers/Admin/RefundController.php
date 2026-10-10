<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Refund;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RefundController extends Controller
{
    public function index(Request $request)
    {
        $query = Refund::with(['order.buyer', 'sellerOrder.seller']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $refunds = $query->latest()->paginate(20);

        return view('admin.refunds.index', compact('refunds'));
    }

    public function show(Refund $refund)
    {
        $refund->load(['order.buyer', 'sellerOrder.seller', 'payment', 'handledBy']);

        return view('admin.refunds.show', compact('refund'));
    }

    public function approve(Request $request, Refund $refund)
    {
        $request->validate([
            'admin_note' => 'nullable|string',
        ]);

        $refund->update([
            'status' => 'approved',
            'handled_by' => Auth::id(),
            'handled_at' => now(),
        ]);

        // Hoàn tiền vào ví
        $user = $refund->order->buyer;
        $wallet = $user->wallet;

        if ($wallet) {
            $balanceBefore = (float) $wallet->balance;
            $wallet->increment('balance', $refund->amount);

            $wallet->transactions()->create([
                'type' => 'refund',
                'amount' => (float) $refund->amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceBefore + (float) $refund->amount,
                'reference_type' => 'refund',
                'reference_id' => $refund->id,
                'description' => 'Hoàn tiền đơn hàng #' . $refund->order->order_code,
                'status' => 'completed',
            ]);
        }

        $refund->update(['status' => 'completed']);

        return back()->with('success', 'Đã duyệt và hoàn tiền!');
    }

    public function reject(Request $request, Refund $refund)
    {
        $request->validate([
            'admin_note' => 'required|string',
        ]);

        $refund->update([
            'status' => 'rejected',
            'handled_by' => Auth::id(),
            'handled_at' => now(),
        ]);

        return back()->with('success', 'Đã từ chối hoàn tiền!');
    }
}