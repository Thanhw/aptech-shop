<?php

namespace App\Http\Controllers\Moderator;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Report;
use App\Models\Review;
use App\Models\SellerProfile;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'pending_products' => Product::where('status', 'pending')->count(),
            'pending_reports'  => Report::whereIn('status', ['pending', 'reviewing'])->count(),
            //'pending_reviews'  => Review::where('status', 'pending')->count(),
            'pending_sellers'  => SellerProfile::where('seller_status', 'pending')->count(),
        ];

        $recentProducts = Product::with(['seller', 'category', 'images'])
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $recentReports = Report::with(['reporter', 'reportedUser', 'product'])
            ->whereIn('status', ['pending', 'reviewing'])
            ->latest()
            ->take(5)
            ->get();

        $recentReviews = Review::with(['user', 'product'])
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $recentSellers = SellerProfile::with('user')
            ->where('seller_status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        return view('moderator.dashboard', compact(
            'stats',
            'recentProducts',
            'recentReports',
            'recentReviews',
            'recentSellers'
        ));
    }
}