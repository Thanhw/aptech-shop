<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\UserAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserAddressController extends Controller
{
    public function index()
    {
        $addresses = UserAddress::where('user_id', Auth::id())
            ->orderByDesc('is_default')
            ->orderByDesc('created_at')
            ->get();

        return view('addresses.index', compact('addresses'));
    }

    public function create()
    {
        return view('addresses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'receiver_name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'province' => 'required|string|max:100',
            'district' => 'required|string|max:100',
            'ward' => 'required|string|max:100',
            'address_detail' => 'required|string|max:500',
            'is_default' => 'nullable|boolean',
        ]);

        // Nếu là địa chỉ đầu tiên, tự động set mặc định
        $hasAddress = UserAddress::where('user_id', Auth::id())->exists();
        $isDefault = $request->has('is_default') || !$hasAddress;

        // Nếu đánh dấu mặc định, bỏ mặc định các địa chỉ khác
        if ($isDefault) {
            UserAddress::where('user_id', Auth::id())
                ->update(['is_default' => false]);
        }

        UserAddress::create([
            'user_id' => Auth::id(),
            'receiver_name' => $request->receiver_name,
            'phone' => $request->phone,
            'province' => $request->province,
            'district' => $request->district,
            'ward' => $request->ward,
            'address_detail' => $request->address_detail,
            'is_default' => $isDefault,
        ]);

        return redirect()->route('addresses.index')
            ->with('success', 'Thêm địa chỉ thành công!');
    }

    public function edit(UserAddress $address)
    {
        // Kiểm tra quyền sở hữu thủ công
        if ($address->user_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền sửa địa chỉ này!');
        }

        return view('addresses.edit', compact('address'));
    }

    public function update(Request $request, UserAddress $address)
    {
        // Kiểm tra quyền sở hữu thủ công
        if ($address->user_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền sửa địa chỉ này!');
        }

        $request->validate([
            'receiver_name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'province' => 'required|string|max:100',
            'district' => 'required|string|max:100',
            'ward' => 'required|string|max:100',
            'address_detail' => 'required|string|max:500',
            'is_default' => 'nullable|boolean',
        ]);

        $isDefault = $request->has('is_default');

        // Nếu set default, bỏ default các địa chỉ khác
        if ($isDefault) {
            UserAddress::where('user_id', Auth::id())
                ->where('id', '!=', $address->id)
                ->update(['is_default' => false]);
        }

        $address->update([
            'receiver_name' => $request->receiver_name,
            'phone' => $request->phone,
            'province' => $request->province,
            'district' => $request->district,
            'ward' => $request->ward,
            'address_detail' => $request->address_detail,
            'is_default' => $isDefault,
        ]);

        return redirect()->route('addresses.index')
            ->with('success', 'Cập nhật địa chỉ thành công!');
    }

    public function destroy(UserAddress $address)
    {
        // Kiểm tra quyền sở hữu thủ công
        if ($address->user_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền xóa địa chỉ này!');
        }

        // Không cho xóa địa chỉ mặc định
        if ($address->is_default) {
            return back()->with('error', 'Không thể xóa địa chỉ mặc định! Hãy đặt địa chỉ khác làm mặc định trước.');
        }

        $address->delete();

        return back()->with('success', 'Xóa địa chỉ thành công!');
    }

    public function setDefault(UserAddress $address)
    {
        // Kiểm tra quyền sở hữu thủ công
        if ($address->user_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền thay đổi địa chỉ này!');
        }

        // Bỏ default tất cả địa chỉ
        UserAddress::where('user_id', Auth::id())
            ->update(['is_default' => false]);

        // Set default cho địa chỉ này
        $address->update(['is_default' => true]);

        return back()->with('success', 'Đã đặt làm địa chỉ mặc định!');
    }
}