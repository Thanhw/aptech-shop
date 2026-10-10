<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Refund;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RefundController extends Controller
{
    public function create(Order $order)
    {
        if ($order->buyer_id !== Auth::id()) {
            abort(403);
        }

        if ($order->refunds()->exists()) {
            return back()->with('error', 'Đơn hàng đã có yêu cầu hoàn tiền!');
        }

        return view('refunds.create', compact('order'));
    }

    public function store(Request $request, Order $order)
    {
        if ($order->buyer_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'reason' => 'required|string|max:1000',
        ]);

        Refund::create([
            'order_id' => $order->id,
            'amount' => $order->total_amount,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);

        return redirect()->route('orders.show', $order)
            ->with('success', 'Đã gửi yêu cầu hoàn tiền!');
    }
}