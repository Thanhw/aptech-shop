<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\WalletTransaction;
use App\Models\ProductPromotion;
use Illuminate\Http\Request;

class CashflowController extends Controller
{
    public function index(Request $request)
    {
        // Tổng quan
        $totalRevenue = Payment::where('status', 'completed')->sum('amount');
        $totalOrdersAmount = Order::sum('total_amount');
        $totalWalletDeposits = WalletTransaction::where('type', 'deposit')->sum('amount');
        $totalWalletWithdrawals = WalletTransaction::where('type', 'withdrawal')->sum('amount');
        $totalPromotionRevenue = ProductPromotion::sum('price');

        // Lọc theo thời gian
        $startDate = $request->start_date ?? now()->startOfMonth();
        $endDate = $request->end_date ?? now()->endOfMonth();

        // Doanh thu theo ngày
        $dailyRevenue = Payment::where('status', 'completed')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('DATE(created_at) as date, SUM(amount) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Giao dịch ví
        $walletTransactions = WalletTransaction::with('wallet.user')
            ->latest()
            ->take(50)
            ->get();

        // Thanh toán gần đây
        $recentPayments = Payment::with('order.buyer')
            ->latest()
            ->take(50)
            ->get();

        return view('admin.cashflow', compact(
            'totalRevenue',
            'totalOrdersAmount',
            'totalWalletDeposits',
            'totalWalletWithdrawals',
            'totalPromotionRevenue',
            'dailyRevenue',
            'walletTransactions',
            'recentPayments',
            'startDate',
            'endDate'
        ));
    }
}