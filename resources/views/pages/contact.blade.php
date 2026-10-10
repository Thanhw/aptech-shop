@extends('layouts.app')
@section('title', 'Liên hệ - AptechShop')

@section('content')
<div class="bg-gray-100 py-8">
    <div class="max-w-7xl mx-auto px-4">
        
        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-sm text-gray-500 mb-4">
            <a href="{{ route('home') }}" class="hover:text-orange-600">Trang chủ</a>
            <span>/</span>
            <span class="text-gray-800">Liên hệ</span>
        </nav>

        {{-- Hero --}}
        <div class="bg-gradient-to-r from-blue-500 to-purple-500 rounded-2xl p-8 mb-8 text-center">
            <h1 class="text-3xl font-bold text-white mb-3">✉️ Liên hệ với chúng tôi</h1>
            <p class="text-white/90 max-w-2xl mx-auto">
                Chúng tôi luôn lắng nghe ý kiến của bạn. Gửi tin nhắn cho chúng tôi và nhận phản hồi trong vòng 24 giờ.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            {{-- Contact Info --}}
            <div class="lg:col-span-1 space-y-4">
                
                {{-- Address --}}
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-start gap-3">
                        <div class="w-12 h-12 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800 mb-1">Địa chỉ</h3>
                            <p class="text-sm text-gray-600">Tầng 18, Toà nhà UOA, Số 6 đường Tân Trào, Phường Tân Mỹ, TP. Hồ Chí Minh</p>
                        </div>
                    </div>
                </div>

                {{-- Phone --}}
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-start gap-3">
                        <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800 mb-1">Điện thoại</h3>
                            <a href="tel:1900123456" class="text-sm text-blue-600 hover:text-blue-700 font-medium">1900 xxxx</a>
                            <p class="text-xs text-gray-500 mt-1">Thứ 2 - Chủ nhật: 8:00 - 22:00</p>
                        </div>
                    </div>
                </div>

                {{-- Email --}}
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-start gap-3">
                        <div class="w-12 h-12 rounded-xl bg-green-100 text-green-600 flex items-center justify-center shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800 mb-1">Email</h3>
                            <a href="mailto:hotro@aptechshop.vn" class="text-sm text-green-600 hover:text-green-700 font-medium break-all">hotro@aptechshop.vn</a>
                            <p class="text-xs text-gray-500 mt-1">Phản hồi trong vòng 24h</p>
                        </div>
                    </div>
                </div>

                {{-- Social --}}
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                    <h3 class="font-bold text-gray-800 mb-3">Theo dõi chúng tôi</h3>
                    <div class="flex gap-2">
                        <a href="#" class="w-10 h-10 rounded-full bg-blue-600 hover:bg-blue-700 flex items-center justify-center text-white transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12.06C22 6.5 17.52 2 12 2S2 6.5 2 12.06c0 5 3.66 9.13 8.44 9.94v-7.03H7.9v-2.91h2.54V9.85c0-2.5 1.49-3.89 3.77-3.89 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56v1.88h2.78l-.44 2.91h-2.34V22c4.78-.81 8.44-4.94 8.44-9.94z"/></svg>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-sky-500 hover:bg-sky-600 flex items-center justify-center text-white transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.02 2 11c0 2.8 1.44 5.3 3.7 6.94-.12.9-.46 2.05-1.2 3.06 0 0 1.9-.2 3.65-1.44.8.24 1.66.38 2.55.42.1.01.2.02.3.02 5.52 0 10-4.02 10-9s-4.48-9-10-9z"/></svg>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-red-600 hover:bg-red-700 flex items-center justify-center text-white transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M21.8 8.001s-.2-1.4-.8-2.02c-.77-.8-1.63-.8-2.03-.85C16.11 5 12 5 12 5h-.02s-4.11 0-6.97.13c-.4.05-1.26.05-2.03.85-.6.62-.8 2.02-.8 2.02S2 9.64 2 11.28v1.44c0 1.64.2 3.28.2 3.28s.2 1.4.8 2.02c.77.8 1.78.77 2.23.86C6.8 19 12 19 12 19s4.11-.01 6.97-.14c.4-.05 1.26-.05 2.03-.85.6-.62.8-2.02.8-2.02s.2-1.64.2-3.28v-1.44c0-1.64-.2-3.27-.2-3.27zM9.98 14.6V8.93l5.4 2.84-5.4 2.83z"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Contact Form --}}
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8">
                    <h2 class="text-xl font-bold text-gray-800 mb-2">Gửi tin nhắn cho chúng tôi</h2>
                    <p class="text-sm text-gray-500 mb-6">Điền thông tin bên dưới, chúng tôi sẽ phản hồi sớm nhất</p>

                    @if(session('success'))
                        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
                            <ul class="list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('contact.send') }}" method="POST">
                        @csrf
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Họ và tên <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="name" value="{{ old('name', Auth::user()->display_name ?? '') }}" required
                                       placeholder="Nguyễn Văn A"
                                       class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-orange-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Email <span class="text-red-500">*</span>
                                </label>
                                <input type="email" name="email" value="{{ old('email', Auth::user()->email ?? '') }}" required
                                       placeholder="email@example.com"
                                       class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-orange-500">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Số điện thoại</label>
                                <input type="text" name="phone" value="{{ old('phone', Auth::user()->phone ?? '') }}"
                                       placeholder="0912345678"
                                       class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-orange-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Chủ đề <span class="text-red-500">*</span>
                                </label>
                                <select name="subject" required
                                        class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-orange-500">
                                    <option value="">-- Chọn chủ đề --</option>
                                    <option value="Tư vấn mua hàng" {{ old('subject') === 'Tư vấn mua hàng' ? 'selected' : '' }}>Tư vấn mua hàng</option>
                                    <option value="Hỗ trợ kỹ thuật" {{ old('subject') === 'Hỗ trợ kỹ thuật' ? 'selected' : '' }}>Hỗ trợ kỹ thuật</option>
                                    <option value="Khiếu nại" {{ old('subject') === 'Khiếu nại' ? 'selected' : '' }}>Khiếu nại</option>
                                    <option value="Hợp tác kinh doanh" {{ old('subject') === 'Hợp tác kinh doanh' ? 'selected' : '' }}>Hợp tác kinh doanh</option>
                                    <option value="Khác" {{ old('subject') === 'Khác' ? 'selected' : '' }}>Khác</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Nội dung <span class="text-red-500">*</span>
                            </label>
                            <textarea name="message" rows="6" required
                                      placeholder="Mô tả chi tiết vấn đề bạn cần hỗ trợ..."
                                      class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-orange-500">{{ old('message') }}</textarea>
                        </div>

                        <button type="submit" 
                                class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-3.5 rounded-xl transition-colors">
                            ✉️ Gửi tin nhắn
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection