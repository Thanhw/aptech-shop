@extends('layouts.app')
@section('title', 'Thêm địa chỉ')

@section('content')
    <div class="max-w-lg mx-auto">
        <div class="bg-white rounded-xl border border-gray-100 p-6">
            <h1 class="text-xl font-bold text-gray-800 mb-5">Thêm địa chỉ mới</h1>
            
            <form action="{{ route('addresses.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium mb-1">Tên người nhận *</label>
                    <input type="text" name="receiver_name" required class="w-full border rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Số điện thoại *</label>
                    <input type="text" name="phone" required class="w-full border rounded-lg px-3 py-2">
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-sm font-medium mb-1">Tỉnh/TP *</label>
                        <input type="text" name="province" required class="w-full border rounded-lg px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Quận/Huyện *</label>
                        <input type="text" name="district" required class="w-full border rounded-lg px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Phường/Xã *</label>
                        <input type="text" name="ward" required class="w-full border rounded-lg px-3 py-2">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Địa chỉ chi tiết *</label>
                    <textarea name="address_detail" rows="3" required class="w-full border rounded-lg px-3 py-2"></textarea>
                </div>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_default" value="1" class="accent-orange-500">
                    <span class="text-sm">Đặt làm địa chỉ mặc định</span>
                </label>
                <button type="submit" class="w-full bg-orange-500 text-white py-2 rounded-lg font-semibold">Thêm địa chỉ</button>
            </form>
        </div>
    </div>
@endsection