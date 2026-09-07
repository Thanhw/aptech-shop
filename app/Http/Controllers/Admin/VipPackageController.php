<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VipPackage;
use App\Models\UserVip;
use Illuminate\Http\Request;

class VipPackageController extends Controller
{
    public function index()
    {
        $packages = VipPackage::withCount('userVips')->get();

        return view('admin.vip.index', compact('packages'));
    }

    public function create()
    {
        return view('admin.vip.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'boost_products_limit' => 'required|integer|min:0',
            'featured_products_limit' => 'required|integer|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        VipPackage::create($request->all());

        return redirect()->route('admin.vip.index')
            ->with('success', 'Tạo gói VIP thành công!');
    }

    public function edit(VipPackage $vipPackage)
    {
        return view('admin.vip.edit', compact('vipPackage'));
    }

    public function update(Request $request, VipPackage $vipPackage)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'boost_products_limit' => 'required|integer|min:0',
            'featured_products_limit' => 'required|integer|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        $vipPackage->update($request->all());

        return redirect()->route('admin.vip.index')
            ->with('success', 'Cập nhật gói VIP thành công!');
    }

    public function destroy(VipPackage $vipPackage)
    {
        $vipPackage->delete();

        return redirect()->route('admin.vip.index')
            ->with('success', 'Xóa gói VIP thành công!');
    }

    public function userVips()
    {
        $userVips = UserVip::with(['user', 'package'])
            ->latest()
            ->paginate(20);

        return view('admin.vip.user-vips', compact('userVips'));
    }
}