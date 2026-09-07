<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\UserVip;
use App\Models\VipPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VipController extends Controller
{
    public function index()
    {
        $packages = VipPackage::where('status', 'active')
            ->orderBy('price')
            ->get();

        return view('vip.index', compact('packages'));
    }

    public function purchase(Request $request, VipPackage $vipPackage)
    {
        $user = Auth::user();
        $wallet = $user->wallet;
        $package = $vipPackage;  // ← Dùng $vipPackage từ route binding

        // Kiểm tra package tồn tại
        if (!$package || !$package->id) {
            return back()->with('error', 'Gói VIP không tồn tại!');
        }

        // Chuyển price thành float
        $price = (float) $package->price;

        // Kiểm tra ví
        if (!$wallet || (float) $wallet->balance < $price) {
            return back()->with('error', 'Số dư ví không đủ! Vui lòng nạp thêm tiền.');
        }

        // Kiểm tra đã có VIP active chưa
        $activeVip = $user->vipSubscriptions()
            ->where('status', 'active')
            ->where('end_date', '>', now())
            ->first();

        if ($activeVip) {
            return back()->with('error', 'Bạn đã có gói VIP đang hoạt động đến ' . $activeVip->end_date->format('d/m/Y'));
        }

        // Trừ tiền
        $balanceBefore = (float) $wallet->balance;
        $balanceAfter = $balanceBefore - $price;
        
        $wallet->update(['balance' => $balanceAfter]);

        // Tạo transaction
        $wallet->transactions()->create([
            'type' => 'payment',
            'amount' => $price,
            'balance_before' => $balanceBefore,
            'balance_after' => $balanceAfter,
            'reference_type' => 'vip',
            'reference_id' => $package->id,
            'description' => 'Mua gói VIP: ' . $package->name,
            'status' => 'completed',
        ]);

        // Tạo UserVip
        UserVip::create([
            'user_id' => $user->id,
            'vip_package_id' => $package->id,
            'start_date' => now(),
            'end_date' => now()->addDays($package->duration_days),
            'status' => 'active',
        ]);

        return redirect()->route('vip.index')
            ->with('success', 'Nâng cấp VIP thành công! Gói ' . $package->name . ' có hiệu lực đến ' . now()->addDays($package->duration_days)->format('d/m/Y'));
    }
}