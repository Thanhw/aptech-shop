<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\CouponUsage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CouponController extends Controller
{
    public function check(Request $request)
    {
        $request->validate([
            'code'   => 'required|string',
            'amount' => 'required|numeric|min:0',
        ]);

        $coupon = Coupon::where('code', strtoupper($request->code))->first();

        if (! $coupon) {
            return response()->json([
                'success' => false,
                'message' => 'Mã giảm giá không tồn tại!',
            ], 404);
        }

        if (! $coupon->is_valid) {
            return response()->json([
                'success' => false,
                'message' => 'Mã giảm giá không khả dụng hoặc đã hết hạn!',
            ], 400);
        }

        if ($request->amount < $coupon->min_order_amount) {
            return response()->json([
                'success' => false,
                'message' => 'Đơn hàng tối thiểu ' . number_format($coupon->min_order_amount, 0, ',', '.') . 'đ',
            ], 400);
        }

        if ($coupon->usage_limit) {
            $usedCount = CouponUsage::where('coupon_id', $coupon->id)
                ->where('user_id', Auth::id())
                ->count();

            if ($usedCount > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn đã sử dụng mã này rồi!',
                ], 400);
            }
        }

        $discount = $coupon->calculate_discount($request->amount);

        return response()->json([
            'success'   => true,
            'discount'  => $discount,
            'coupon_id' => $coupon->id,
            'code'      => $coupon->code,
            'message'   => 'Áp dụng mã ' . $coupon->code . ' thành công, giảm ' . number_format($discount, 0, ',', '.') . 'đ',
        ]);
    }
}