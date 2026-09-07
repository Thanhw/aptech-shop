<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductPromotion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductPromotionController extends Controller
{
    public function index()
    {
        $promotions = ProductPromotion::with(['product.images'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(20);

        return view('promotions.index', compact('promotions'));
    }

    public function create(Request $request)
    {
        $products = Product::where('seller_id', Auth::id())
            ->whereIn('status', ['active', 'pending', 'draft'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('promotions.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'promotion_type' => 'required|in:boost,featured,highlight',
            'start_at' => 'required|date',
            'end_at' => 'required|date|after:start_at',
        ]);

        // Bảng giá theo loại
        $prices = [
            'boost' => 10000,
            'featured' => 50000,
            'highlight' => 100000,
        ];

        $price = $prices[$request->promotion_type] ?? 0;

        // Kiểm tra sản phẩm
        $product = Product::where('id', $request->product_id)
            ->where('seller_id', Auth::id())
            ->first();

        if (!$product) {
            return back()->with('error', 'Sản phẩm không tồn tại hoặc không thuộc về bạn!');
        }

        // Kiểm tra ví
        $wallet = Auth::user()->wallet;

        if (!$wallet || $wallet->balance < $price) {
            return back()->with('error', 'Số dư ví không đủ! Cần ' . number_format($price, 0, ',', '.') . 'đ');
        }

        // Trừ tiền
        $balanceBefore = $wallet->balance;
        $wallet->decrement('balance', $price);

        // Tạo transaction
        $wallet->transactions()->create([
            'type' => 'payment',
            'amount' => $price,
            'balance_before' => $balanceBefore,
            'balance_after' => $balanceBefore - $price,
            'reference_type' => 'promotion',
            'reference_id' => $product->id,
            'description' => 'Thanh toán khuyến mãi ' . $request->promotion_type . ' cho: ' . $product->title,
            'status' => 'completed',
        ]);

        // Tạo promotion
        ProductPromotion::create([
            'product_id' => $product->id,
            'user_id' => Auth::id(),
            'promotion_type' => $request->promotion_type,
            'price' => $price,
            'start_at' => $request->start_at,
            'end_at' => $request->end_at,
            'status' => 'active',
        ]);

        // Cập nhật sản phẩm
        $product->update([
            'is_boosted' => true,
            'boosted_until' => $request->end_at,
        ]);

        return redirect()->route('seller.promotions.index')
            ->with('success', 'Tạo khuyến mãi thành công!');
    }
}
