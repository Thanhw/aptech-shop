@extends('layouts.app')
@section('title', 'Đăng sản phẩm - Kênh người bán')

@section('content')
<div class="flex flex-col lg:flex-row gap-6">
    @include('seller.partials.sidebar')

    <div class="flex-1 min-w-0">
        {{-- Header --}}
        <div class="mb-5">
            <h1 class="text-xl font-bold text-gray-800">Đăng sản phẩm mới</h1>
            <p class="text-xs text-gray-500 mt-0.5">Điền thông tin để đăng bán sản phẩm của bạn</p>
        </div>

        {{-- Errors --}}
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-5">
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

        <form method="POST" action="{{ route('seller.products.store') }}" enctype="multipart/form-data" id="product-form">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

                {{-- ==================== CỘT TRÁI: THÔNG TIN CHÍNH ==================== --}}
                <div class="lg:col-span-2 space-y-4">

                    {{-- Thông tin cơ bản --}}
                    <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
                        <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg bg-orange-50 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </div>
                            <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Thông tin cơ bản</h2>
                        </div>

                        <div class="p-5 space-y-4">
                            @include('products._form', ['product' => null, 'categories' => $categories])
                        </div>
                    </div>
                </div>

                {{-- ==================== CỘT PHẢI: ẢNH + SUBMIT ==================== --}}
                <div class="lg:col-span-1 space-y-4">

                    {{-- Hình ảnh --}}
                    <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
                        <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg bg-orange-50 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Hình ảnh</h2>
                        </div>

                        <div class="p-5">
                            <label class="block">
                                <div id="upload-area"
                                     class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center cursor-pointer hover:border-orange-400 hover:bg-orange-50/30 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 mx-auto mb-2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                    </svg>
                                    <p class="text-sm font-medium text-gray-700">Chọn ảnh sản phẩm</p>
                                    <p class="text-xs text-gray-400 mt-1">JPEG, PNG, GIF — tối đa 2MB/ảnh</p>
                                    <p class="text-xs text-orange-500 mt-1 font-medium">Có thể chọn nhiều ảnh</p>
                                </div>
                                <input type="file" name="images[]" multiple accept="image/*" class="hidden" id="images-input">
                            </label>

                            {{-- Preview --}}
                            <div id="image-preview" class="mt-3 grid grid-cols-3 gap-2"></div>
                        </div>
                    </div>

                    {{-- Submit --}}
                    <div class="bg-white rounded-xl border border-gray-100 p-5 lg:sticky lg:top-20">
                        <div class="text-xs text-gray-500 mb-3 flex items-start gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-amber-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <span>Sản phẩm sẽ được <strong class="text-amber-600">chờ duyệt</strong> trước khi hiển thị công khai.</span>
                        </div>

                        <button type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm px-6 py-3 rounded-xl transition-colors shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                            Đăng sản phẩm
                        </button>

                        <a href="{{ route('seller.products.index') }}"
                           class="mt-2 w-full inline-flex items-center justify-center gap-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-medium text-sm px-6 py-2.5 rounded-xl transition-colors">
                            Hủy
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    const input = document.getElementById('images-input');
    const preview = document.getElementById('image-preview');

    input?.addEventListener('change', function () {
        preview.innerHTML = '';
        Array.from(this.files).forEach((file, i) => {
            const reader = new FileReader();
            reader.onload = function (e) {
                const div = document.createElement('div');
                div.className = 'relative aspect-square rounded-lg overflow-hidden border border-gray-200 group';
                div.innerHTML = `
                    <img src="${e.target.result}" class="w-full h-full object-cover">
                    ${i === 0 ? '<span class="absolute top-1 left-1 bg-orange-500 text-white text-[9px] font-bold px-1.5 py-0.5 rounded">Ảnh chính</span>' : ''}
                `;
                preview.appendChild(div);
            };
            reader.readAsDataURL(file);
        });
    });
</script>
@endsection