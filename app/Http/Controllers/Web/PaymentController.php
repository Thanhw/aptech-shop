<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;  // ← THÊM
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function show(Order $order)
    {
        // Kiểm tra quyền
        if ($order->buyer_id !== Auth::id()) {
            abort(403);
        }

        $payment = Payment::where('order_id', $order->id)->first();

        return view('payments.show', compact('order', 'payment'));
    }

    public function process(Request $request, Order $order)
    {
        // Kiểm tra quyền
        if ($order->buyer_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'method' => 'required|in:wallet,cod,bank_transfer',
        ]);

        // Kiểm tra thanh toán bằng ví
        if ($request->method === 'wallet') {
            $wallet = $request->user()->wallet;

            if (!$wallet || $wallet->balance < $order->total_amount) {
                return back()->with('error', 'Số dư ví không đủ!');
            }

            $balanceBefore = $wallet->balance;

            // Trừ tiền ví
            $wallet->decrement('balance', $order->total_amount);

            // Tạo transaction
            $wallet->transactions()->create([
                'type' => 'payment',
                'amount' => $order->total_amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceBefore - $order->total_amount,
                'reference_type' => 'order',
                'reference_id' => $order->id,
                'description' => 'Thanh toán đơn hàng ' . $order->order_code,
                'status' => 'completed',
            ]);

            // Cập nhật order
            $order->update([
                'payment_status' => 'paid',
                'status' => 'confirmed',
            ]);

            // Tạo payment record
            Payment::create([
                'order_id' => $order->id,
                'transaction_code' => 'PAY-' . strtoupper(Str::random(15)),
                'amount' => $order->total_amount,
                'method' => 'wallet',
                'status' => 'completed',
                'paid_at' => now(),
            ]);

            return redirect()->route('orders.show', $order)
                ->with('success', 'Thanh toán thành công!');
        }

        // COD hoặc Bank transfer
        Payment::create([
            'order_id' => $order->id,
            'transaction_code' => 'PAY-' . strtoupper(Str::random(15)),
            'amount' => $order->total_amount,
            'method' => $request->method,
            'status' => 'pending',
        ]);

        $message = $request->method === 'cod' 
            ? 'Đơn hàng sẽ được thanh toán khi nhận hàng!' 
            : 'Vui lòng chuyển khoản theo thông tin được cung cấp!';

        return redirect()->route('orders.show', $order)
            ->with('info', $message);
    }
}