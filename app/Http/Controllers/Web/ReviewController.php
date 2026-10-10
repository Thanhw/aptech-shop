<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $user = Auth::user();

        // ✅ KIỂM TRA ĐÃ MUA HÀNG CHƯA
        if (!$product->canBeReviewedBy($user->id)) {
            return back()->with('error', 'Bạn cần mua sản phẩm này và đơn hàng đã hoàn thành để có thể đánh giá!');
        }

        // ✅ LẤY ORDER ITEM ĐỂ LIÊN KẾT
        $orderItem = $product->getReviewableOrderItem($user->id);

        if (!$orderItem) {
            return back()->with('error', 'Không tìm thấy đơn hàng hợp lệ để đánh giá!');
        }

        // ✅ TẠO REVIEW VỚI ORDER_ITEM_ID
        Review::create([
            'order_item_id' => $orderItem->id,
            'product_id' => $product->id,
            'seller_id' => $product->seller_id,
            'user_id' => $user->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'status' => 'published',
        ]);

        return back()->with('success', 'Cảm ơn bạn đã đánh giá sản phẩm!');
    }

    /**
     * Cập nhật đánh giá (chỉ người tạo mới sửa được)
     */
    public function update(Request $request, Review $review)
    {
        // Kiểm tra quyền
        if ($review->user_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền sửa đánh giá này!');
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $review->update([
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Đã cập nhật đánh giá!');
    }

    /**
     * Xóa đánh giá
     */
    public function destroy(Review $review)
    {
        if ($review->user_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền xóa đánh giá này!');
        }

        $review->delete();

        return back()->with('success', 'Đã xóa đánh giá!');
    }
}