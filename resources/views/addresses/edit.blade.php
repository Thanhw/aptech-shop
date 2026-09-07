@extends('layouts.app')
@section('title', 'Sửa địa chỉ')

@section('content')
    <div class="max-w-lg mx-auto">
        <div class="bg-white rounded-xl border border-gray-100 p-6">
            <h1 class="text-xl font-bold text-gray-800 mb-5">Sửa địa chỉ</h1>
            
            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form action="{{ route('addresses.update', $address) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                
                <div>
                    <label class="block text-sm font-medium mb-1">Tên người nhận *</label>
                    <input type="text" name="receiver_name" value="{{ old('receiver_name', $address->receiver_name) }}" 
                           required class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                    @error('receiver_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-1">Số điện thoại *</label>
                    <input type="text" name="phone" value="{{ old('phone', $address->phone) }}" 
                           required class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                    @error('phone')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-sm font-medium mb-1">Tỉnh/TP *</label>
                        <input type="text" name="province" value="{{ old('province', $address->province) }}" 
                               required class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                        @error('province')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Quận/Huyện *</label>
                        <input type="text" name="district" value="{{ old('district', $address->district) }}" 
                               required class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                        @error('district')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Phường/Xã *</label>
                        <input type="text" name="ward" value="{{ old('ward', $address->ward) }}" 
                               required class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                        @error('ward')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-1">Địa chỉ chi tiết *</label>
                    <textarea name="address_detail" rows="3" required 
                              class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-orange-500">{{ old('address_detail', $address->address_detail) }}</textarea>
                    @error('address_detail')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_default" value="1" 
                           class="accent-orange-500"
                           {{ $address->is_default ? 'checked' : '' }}>
                    <span class="text-sm">Đặt làm địa chỉ mặc định</span>
                </label>
                
                <div class="flex gap-3">
                    <button type="submit" class="flex-1 bg-orange-500 hover:bg-orange-600 text-white py-2 rounded-lg font-semibold transition-colors">
                        Cập nhật
                    </button>
                    <a href="{{ route('addresses.index') }}" 
                       class="flex-1 text-center border border-gray-300 text-gray-700 py-2 rounded-lg font-semibold hover:bg-gray-50 transition-colors">
                        Hủy
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection