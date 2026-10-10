@extends('layouts.app')
@section('title', 'Chỉnh sửa cửa hàng')

@section('content')
<div class="flex flex-col lg:flex-row gap-6">
    @include('seller.partials.sidebar')

    <div class="flex-1 min-w-0 space-y-6">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <h1 class="text-xl font-bold text-gray-800">Chỉnh sửa cửa hàng</h1>
            <a href="{{ route('stores.show', $store) }}" target="_blank"
               class="inline-flex items-center gap-2 text-sm text-orange-600 hover:text-orange-700 font-medium w-fit">
                Xem shop bên ngoài →
            </a>
        </div>

        {{-- Errors --}}
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl">
                <ul class="list-disc list-inside text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('seller.store.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- BANNER --}}
            <div class="bg-white rounded-xl border border-gray-100 overflow-hidden mb-4">
                <div class="px-5 py-4 border-b border-gray-100">
                    <h2 class="text-sm font-bold text-gray-800">Ảnh bìa cửa hàng</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Kích thước khuyến nghị: 1200x400px, tối đa 5MB</p>
                </div>

                <div class="p-5">
                    <div class="relative h-48 rounded-lg overflow-hidden bg-gradient-to-r from-orange-400 to-amber-500 mb-4">
                        @if($store->banner)
                            <img id="banner-preview"
                                 src="{{ asset('storage/' . $store->banner) }}"
                                 alt="Banner"
                                 class="w-full h-full object-cover">
                        @else
                            <div id="banner-placeholder" class="w-full h-full flex items-center justify-center text-white/90">
                                <div class="text-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <p class="text-sm">Chưa có ảnh bìa</p>
                                </div>
                            </div>
                            <img id="banner-preview" src="" alt="Banner Preview" class="w-full h-full object-cover hidden">
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <label class="cursor-pointer bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors">
                            Chọn ảnh bìa
                            <input type="file" name="banner" accept="image/*" class="hidden" onchange="previewBanner(this)">
                        </label>
                        <span id="banner-name" class="text-xs text-gray-500"></span>

                        @if($store->banner)
                            <button type="button" onclick="deleteBanner()"
                                    class="text-sm text-red-500 hover:text-red-700 font-medium ml-auto">
                                Xóa ảnh bìa hiện tại
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            {{-- LOGO --}}
            <div class="bg-white rounded-xl border border-gray-100 overflow-hidden mb-4">
                <div class="px-5 py-4 border-b border-gray-100">
                    <h2 class="text-sm font-bold text-gray-800">Logo cửa hàng</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Kích thước khuyến nghị: 400x400px (vuông), tối đa 2MB</p>
                </div>

                <div class="p-5">
                    <div class="flex items-center gap-5">
                        <div class="w-28 h-28 rounded-xl overflow-hidden border border-gray-200 bg-gray-50 flex items-center justify-center shrink-0">
                            @if($store->logo)
                                <img id="logo-preview"
                                     src="{{ asset('storage/' . $store->logo) }}"
                                     alt="Logo"
                                     class="w-full h-full object-cover">
                            @else
                                <span id="logo-placeholder" class="text-4xl font-bold text-gray-300">
                                    {{ mb_strtoupper(mb_substr($store->name ?? 'S', 0, 1)) }}
                                </span>
                                <img id="logo-preview" src="" alt="Logo Preview" class="w-full h-full object-cover hidden">
                            @endif
                        </div>

                        <div class="flex-1">
                            <div class="flex flex-wrap items-center gap-3 mb-3">
                                <label class="cursor-pointer bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors">
                                    Chọn logo
                                    <input type="file" name="logo" accept="image/*" class="hidden" onchange="previewLogo(this)">
                                </label>
                                <span id="logo-name" class="text-xs text-gray-500"></span>
                            </div>

                            @if($store->logo)
                                <button type="button" onclick="deleteLogo()"
                                        class="text-sm text-red-500 hover:text-red-700 font-medium">
                                    Xóa logo hiện tại
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- THÔNG TIN --}}
            <div class="bg-white rounded-xl border border-gray-100 overflow-hidden mb-4">
                <div class="px-5 py-4 border-b border-gray-100">
                    <h2 class="text-sm font-bold text-gray-800">Thông tin cửa hàng</h2>
                </div>

                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Tên cửa hàng <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" value="{{ old('name', $store->name) }}" required
                               class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange-500">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Giới thiệu cửa hàng
                        </label>
                        <textarea name="description" rows="5"
                                  placeholder="Giới thiệu về cửa hàng của bạn..."
                                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange-500">{{ old('description', $store->description) }}</textarea>
                        <p class="text-xs text-gray-400 mt-1">Tối đa 2000 ký tự</p>
                    </div>
                </div>
            </div>

            {{-- SUBMIT --}}
            <div class="flex flex-col sm:flex-row gap-3">
                <button type="submit"
                        class="flex-1 sm:flex-initial bg-orange-500 hover:bg-orange-600 text-white font-bold px-8 py-3 rounded-lg transition-colors">
                    Lưu thay đổi
                </button>
                <a href="{{ route('seller.dashboard') }}"
                   class="flex-1 sm:flex-initial text-center border border-gray-300 text-gray-700 font-semibold px-8 py-3 rounded-lg hover:bg-gray-50 transition-colors">
                    Hủy
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Hidden forms --}}
<form id="delete-banner-form" action="{{ route('seller.store.banner.delete') }}" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>
<form id="delete-logo-form" action="{{ route('seller.store.logo.delete') }}" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>

<script>
    function previewBanner(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('banner-preview');
                const placeholder = document.getElementById('banner-placeholder');
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                if (placeholder) placeholder.classList.add('hidden');
                document.getElementById('banner-name').textContent = input.files[0].name;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function previewLogo(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('logo-preview');
                const placeholder = document.getElementById('logo-placeholder');
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                if (placeholder) placeholder.classList.add('hidden');
                document.getElementById('logo-name').textContent = input.files[0].name;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function deleteBanner() {
        if (confirm('Bạn có chắc muốn xóa ảnh bìa?')) {
            document.getElementById('delete-banner-form').submit();
        }
    }

    function deleteLogo() {
        if (confirm('Bạn có chắc muốn xóa logo?')) {
            document.getElementById('delete-logo-form').submit();
        }
    }
</script>
@endsection