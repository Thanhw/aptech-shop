@extends('layouts.app')
@section('title', 'Hỗ trợ - AptechShop')

@section('content')
<div class="bg-gray-100 py-8">
    <div class="max-w-7xl mx-auto px-4">

        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-sm text-gray-500 mb-4">
            <a href="{{ route('home') }}" class="hover:text-orange-600">Trang chủ</a>
            <span>/</span>
            <span class="text-gray-800">Hỗ trợ</span>
        </nav>

        {{-- Hero --}}
        <div class="bg-gradient-to-r from-orange-500 to-amber-500 rounded-2xl p-8 mb-8 text-center">
            <h1 class="text-3xl font-bold text-white mb-3">🎧 Trung tâm hỗ trợ</h1>
            <p class="text-white/90 max-w-2xl mx-auto">
                Chúng tôi luôn sẵn sàng giúp đỡ bạn. Tìm câu trả lời cho các câu hỏi thường gặp hoặc liên hệ trực tiếp với chúng tôi.
            </p>
        </div>

        {{-- Quick Contact --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 text-center">
                <div class="w-14 h-14 mx-auto mb-3 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                </div>
                <h3 class="font-bold text-gray-800 mb-1">Hotline</h3>
                <p class="text-sm text-gray-500 mb-2">Hỗ trợ 24/7</p>
                <a href="tel:1900123456" class="text-orange-600 font-semibold">1900 xxxx</a>
            </div>

            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 text-center">
                <div class="w-14 h-14 mx-auto mb-3 rounded-full bg-green-100 text-green-600 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <h3 class="font-bold text-gray-800 mb-1">Email</h3>
                <p class="text-sm text-gray-500 mb-2">Phản hồi trong 24h</p>
                <a href="mailto:hotro@aptechshop.vn" class="text-orange-600 font-semibold">hotro@aptechshop.vn</a>
            </div>

            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 text-center">
                <div class="w-14 h-14 mx-auto mb-3 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                </div>
                <h3 class="font-bold text-gray-800 mb-1">Live Chat</h3>
                <p class="text-sm text-gray-500 mb-2">Phản hồi tức thì</p>
                <a href="{{ route('contact') }}" class="text-orange-600 font-semibold">Gửi tin nhắn →</a>
            </div>
        </div>

        {{-- FAQ --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Sidebar --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sticky top-32">
                    <h2 class="text-lg font-bold text-gray-800 mb-4">📚 Chủ đề hỗ trợ</h2>
                    <nav class="space-y-1">
                        <a href="#faq" class="block px-4 py-2.5 text-sm text-orange-600 bg-orange-50 rounded-lg font-medium">
                            ❓ Câu hỏi thường gặp
                        </a>
                        <a href="{{ route('guide') }}" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 rounded-lg transition-colors">
                            📖 Hướng dẫn sử dụng
                        </a>
                        <a href="{{ route('policy') }}" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 rounded-lg transition-colors">
                            📋 Chính sách & Điều khoản
                        </a>
                        <a href="{{ route('contact') }}" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 rounded-lg transition-colors">
                            ✉️ Liên hệ trực tiếp
                        </a>
                    </nav>
                </div>
            </div>

            {{-- FAQ Content --}}
            <div class="lg:col-span-2" id="faq">
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-6">❓ Câu hỏi thường gặp</h2>

                    <div class="space-y-3">
                        @foreach($faqs as $index => $faq)
                        <details class="group border border-gray-200 rounded-xl overflow-hidden" {{ $index === 0 ? 'open' : '' }}>
                            <summary class="flex items-center justify-between px-5 py-4 cursor-pointer hover:bg-gray-50 transition-colors list-none">
                                <span class="font-medium text-gray-800 pr-4">{{ $faq['question'] }}</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400 shrink-0 group-open:rotate-180 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </summary>
                            <div class="px-5 pb-4 text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-4">
                                {{ $faq['answer'] }}
                            </div>
                        </details>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- CTA --}}
        <div class="bg-gradient-to-r from-amber-400 to-orange-500 rounded-2xl p-8 mt-8 text-center">
            <h2 class="text-2xl font-bold text-white mb-3">Không tìm thấy câu trả lời?</h2>
            <p class="text-white/90 mb-5">Liên hệ với chúng tôi để được hỗ trợ nhanh nhất</p>
            <a href="{{ route('contact') }}"
                class="inline-block bg-white text-orange-600 font-bold px-8 py-3 rounded-full hover:bg-gray-100 transition-colors">
                ✉️ Gửi yêu cầu hỗ trợ
            </a>
        </div>
    </div>
</div>
@endsection