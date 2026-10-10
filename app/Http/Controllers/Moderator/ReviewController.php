<?php

namespace App\Http\Controllers\Moderator;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status', 'published');   // ← mặc định: đã công khai

        if ($status === 'trashed') {
            $query = Review::onlyTrashed()->with(['user', 'product', 'seller']);
        } else {
            $query = Review::with(['user', 'product', 'seller']);

            if ($status && $status !== 'all') {
                $query->where('status', $status);
            }
        }

        if ($request->filled('rating')) {
            $query->where('rating', $request->rating);
        }

        $reviews = $query->latest()->paginate(20)->withQueryString();

        return view('moderator.reviews.index', compact('reviews', 'status'));
    }

    public function hide(Review $review)
    {
        $review->update(['status' => 'hidden']);

        return back()->with('success', 'Đã ẩn đánh giá!');
    }

    public function publish(Review $review)
    {
        $review->update(['status' => 'published']);

        return back()->with('success', 'Đã công khai đánh giá!');
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return back()->with('success', 'Đã xóa đánh giá!');
    }
}
