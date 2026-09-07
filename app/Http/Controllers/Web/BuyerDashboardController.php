<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;

class BuyerDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $totalOrders = Order::where('buyer_id', $user->id)->count();
        $totalWishlist = Wishlist::where('user_id', $user->id)->count();
        $recentOrders = Order::where('buyer_id', $user->id)
            ->orderByDesc('created_at')
            ->take(5)
            ->get();
        
        return view('buyer.dashboard', compact('totalOrders', 'totalWishlist', 'recentOrders'));
    }
}