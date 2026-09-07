<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Report;
use App\Models\Store;
use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Thống kê tổng quan
        $totalUsers = User::count();
        $totalSellers = User::whereHas('sellerProfile')->count();
        $totalProducts = Product::count();
        $totalStores = Store::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::where('payment_status', 'paid')->sum('total_amount');
        $pendingReports = Report::where('status', 'pending')->count();
        $pendingProducts = Product::where('status', 'draft')->count();

        // Đơn hàng gần đây
        $recentOrders = Order::with(['buyer', 'payments'])
            ->latest()
            ->take(10)
            ->get();

        // Người dùng mới
        $recentUsers = User::latest()
            ->take(10)
            ->get();

        // Sản phẩm mới
        $recentProducts = Product::with(['seller', 'category'])
            ->latest()
            ->take(10)
            ->get();

        // Thống kê theo tháng
        $monthlyRevenue = Order::where('payment_status', 'paid')
            ->whereMonth('created_at', now()->month)
            ->sum('total_amount');

        $monthlyOrders = Order::whereMonth('created_at', now()->month)->count();
        $monthlyUsers = User::whereMonth('created_at', now()->month)->count();

        // Thống kê 7 ngày gần nhất
        $last7DaysOrders = Order::where('created_at', '>=', now()->subDays(7))
            ->selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $last7DaysRevenue = Order::where('payment_status', 'paid')
            ->where('created_at', '>=', now()->subDays(7))
            ->selectRaw('DATE(created_at) as date, SUM(total_amount) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalSellers',
            'totalProducts',
            'totalStores',
            'totalOrders',
            'totalRevenue',
            'pendingReports',
            'pendingProducts',
            'recentOrders',
            'recentUsers',
            'recentProducts',
            'monthlyRevenue',
            'monthlyOrders',
            'monthlyUsers',
            'last7DaysOrders',
            'last7DaysRevenue'
        ));
    }
}