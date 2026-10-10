<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\ProductPromotion;
use App\Models\SellerOrder;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;

class CashflowController extends Controller
{
    public function index(Request $request)
    {
        // ==================== TỔNG QUAN ====================
        $totalRevenue = Payment::where('status', 'completed')->sum('amount');
        $totalOrdersAmount = Order::sum('total_amount');
        $totalWalletDeposits = WalletTransaction::where('type', 'deposit')->sum('amount');
        $totalWalletWithdrawals = WalletTransaction::where('type', 'withdrawal')->sum('amount');
        $totalPromotionRevenue = ProductPromotion::sum('price');

        // ==================== PHÍ NỀN TẢNG ====================
        $totalCommission = SellerOrder::whereIn('status', ['completed', 'shipping', 'confirmed', 'preparing'])
            ->sum('commission_fee');
        $totalCommissionAllTime = SellerOrder::sum('commission_fee');
        $thisMonthCommission = SellerOrder::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->sum('commission_fee');
        $totalCommissionOrders = SellerOrder::where('commission_fee', '>', 0)->count();

        // ==================== CHART PHÍ 6 THÁNG ====================
        $monthlyCommissions = collect(range(5, 0))->map(function ($i) {
            $month = now()->subMonths($i);
            $total = SellerOrder::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('commission_fee');
            return [
                'label' => $month->format('m/Y'),
                'short' => $month->format('M'),
                'total' => $total,
            ];
        });
        $maxMonthly = max($monthlyCommissions->max('total'), 1);

        // ==================== CHART DOANH THU 6 THÁNG ====================
        $monthlyRevenue = collect(range(5, 0))->map(function ($i) {
            $month = now()->subMonths($i);
            $total = Order::whereIn('payment_status', ['paid', 'completed'])
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('total_amount');
            return [
                'label' => $month->format('m/Y'),
                'short' => $month->format('M'),
                'total' => $total,
            ];
        });
        $maxRevenue = max($monthlyRevenue->max('total'), 1);

        // ==================== CHART ĐƠN HÀNG 6 THÁNG ====================
        $monthlyOrders = collect(range(5, 0))->map(function ($i) {
            $month = now()->subMonths($i);
            $count = Order::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
            return [
                'label' => $month->format('m/Y'),
                'short' => $month->format('M'),
                'total' => $count,
            ];
        });
        $maxOrders = max($monthlyOrders->max('total'), 1);

        // ==================== TOP SELLERS THEO PHÍ NỀN TẢNG ====================
        $topSellers = SellerOrder::with('seller')
            ->selectRaw('seller_id, SUM(commission_fee) as total_commission, COUNT(*) as total_orders')
            ->whereHas('order', fn($q) => $q->whereIn('status', ['completed', 'shipping', 'confirmed', 'preparing']))
            ->groupBy('seller_id')
            ->orderByDesc('total_commission')
            ->take(10)
            ->get();

        // ==================== TOP SELLERS THEO DOANH THU ====================
        $topRevenueSellers = SellerOrder::with('seller')
            ->selectRaw('seller_id, SUM(total_amount) as total_revenue, COUNT(*) as total_orders')
            ->whereIn('status', ['completed', 'shipping', 'confirmed', 'preparing'])
            ->groupBy('seller_id')
            ->orderByDesc('total_revenue')
            ->take(5)
            ->get();

        // ==================== PHÍ GẦN ĐÂY ====================
        $recentCommissions = SellerOrder::with(['seller', 'order'])
            ->where('commission_fee', '>', 0)
            ->latest()
            ->take(15)
            ->get();

        // ==================== LỌC THEO THỜI GIAN ====================
        $startDate = $request->start_date ?? now()->startOfMonth();
        $endDate = $request->end_date ?? now()->endOfMonth();

        // Doanh thu theo ngày
        $dailyRevenue = Payment::where('status', 'completed')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('DATE(created_at) as date, SUM(amount) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // ==================== GIAO DỊCH VÍ ====================
        $walletTransactions = WalletTransaction::with('wallet.user')
            ->latest()
            ->take(50)
            ->get();

        // ==================== THANH TOÁN GẦN ĐÂY ====================
        $recentPayments = Payment::with('order.buyer')
            ->latest()
            ->take(50)
            ->get();

        return view('admin.cashflow', compact(
            // Tổng quan
            'totalRevenue',
            'totalOrdersAmount',
            'totalWalletDeposits',
            'totalWalletWithdrawals',
            'totalPromotionRevenue',
            // Phí nền tảng
            'totalCommission',
            'totalCommissionAllTime',
            'thisMonthCommission',
            'totalCommissionOrders',
            // Chart phí
            'monthlyCommissions',
            'maxMonthly',
            // Chart doanh thu
            'monthlyRevenue',
            'maxRevenue',
            // Chart đơn hàng
            'monthlyOrders',
            'maxOrders',
            // Top sellers
            'topSellers',
            'topRevenueSellers',
            // Phí gần đây
            'recentCommissions',
            // Lọc
            'dailyRevenue',
            'walletTransactions',
            'recentPayments',
            'startDate',
            'endDate'
        ));
    }
}