@extends('layouts.app')
@section('title', 'Thêm địa chỉ')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-gray-500">
        <a href="{{ route('addresses.index') }}" class="hover:text-orange-600 transition-colors">Địa chỉ của tôi</a>
        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
        </svg>
        <span class="text-gray-800 font-medium">Thêm địa chỉ</span>
    </nav>

    {{-- Header --}}
    <div class="flex items-center gap-3">
        <div class="w-12 h-12 rounded-xl bg-orange-50 flex items-center justify-center shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Thêm địa chỉ mới</h1>
            <p class="text-sm text-gray-500 mt-0.5">Thêm địa chỉ để thuận tiện khi mua hàng</p>
        </div>
    </div>

    {{-- Error --}}
    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl">
            <div class="flex items-center gap-2 font-semibold mb-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                Có lỗi xảy ra
            </div>
            <ul class="list-disc list-inside text-sm space-y-0.5 pl-6">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form --}}
    <form action="{{ route('addresses.store') }}" method="POST" class="space-y-5">
        @csrf

        {{-- Card 1: Thông tin người nhận --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Thông tin người nhận</h2>
            </div>

            <div class="p-5 space-y-4">
                <div>
                    <label for="receiver_name" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Tên người nhận <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="receiver_name" name="receiver_name"
                           value="{{ old('receiver_name') }}"
                           required
                           placeholder="Nguyễn Văn A"
                           class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100 @error('receiver_name') border-red-500 @enderror">
                    @error('receiver_name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Số điện thoại <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="phone" name="phone"
                           value="{{ old('phone') }}"
                           required
                           placeholder="0901234567"
                           class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100 @error('phone') border-red-500 @enderror">
                    @error('phone')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Card 2: Địa chỉ --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Địa chỉ</h2>
            </div>

            <div class="p-5 space-y-4">
                {{-- Province / District / Ward --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label for="province" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Tỉnh/Thành phố <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="province" name="province"
                               value="{{ old('province') }}"
                               required
                               placeholder="Hà Nội"
                               class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100 @error('province') border-red-500 @enderror">
                        @error('province')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="district" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Quận/Huyện <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="district" name="district"
                               value="{{ old('district') }}"
                               required
                               placeholder="Quận 1"
                               class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100 @error('district') border-red-500 @enderror">
                        @error('district')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="ward" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Phường/Xã <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="ward" name="ward"
                               value="{{ old('ward') }}"
                               required
                               placeholder="Phường Bến Nghé"
                               class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100 @error('ward') border-red-500 @enderror">
                        @error('ward')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Address detail --}}
                <div>
                    <label for="address_detail" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Địa chỉ chi tiết <span class="text-red-500">*</span>
                    </label>
                    <textarea id="address_detail" name="address_detail"
                              rows="3"
                              required
                              placeholder="Số nhà, tên đường, tòa nhà, căn hộ..."
                              class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100 resize-none @error('address_detail') border-red-500 @enderror">{{ old('address_detail') }}</textarea>
                    @error('address_detail')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Card 3: Cài đặt --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5">
            <label class="flex items-start gap-3 cursor-pointer">
                <input type="checkbox" name="is_default" value="1"
                       class="mt-0.5 w-4 h-4 accent-orange-500 rounded cursor-pointer"
                       {{ old('is_default') ? 'checked' : '' }}>
                <div>
                    <div class="text-sm font-semibold text-gray-800">Đặt làm địa chỉ mặc định</div>
                    <div class="text-xs text-gray-500 mt-0.5">
                        Địa chỉ này sẽ được chọn sẵn khi bạn thanh toán
                    </div>
                </div>
            </label>
        </div>

        {{-- Buttons --}}
        <div class="flex gap-3 pt-2">
            <a href="{{ route('addresses.index') }}"
               class="flex-1 text-center border border-gray-300 text-gray-700 font-semibold text-sm py-3 rounded-xl hover:bg-gray-50 transition-colors">
                Hủy
            </a>
            <button type="submit"
                    class="flex-1 inline-flex items-center justify-center gap-2 bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm py-3 rounded-xl transition-colors shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
                Thêm địa chỉ
            </button>
        </div>
    </form>
</div>
@endsection