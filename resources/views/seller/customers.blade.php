@extends('layouts.app')
@section('title', 'Chăm sóc khách hàng - Kênh người bán')

@section('content')
    @php
        $conversations = [
            [
                'id' => 1, 'name' => 'Ngô Thị Trang', 'unread' => 2,
                'last' => 'San pham con hang khong shop oi?', 'time' => '10 phút trước',
                'product' => 'iPhone 13 Pro Max 256GB cũ đẹp',
                'messages' => [
                    ['from' => 'them', 'text' => 'Chao shop, san pham nay con hang khong a?', 'time' => '09:12'],
                    ['from' => 'me', 'text' => 'Chao ban, san pham van con hang nhe!', 'time' => '09:15'],
                    ['from' => 'them', 'text' => 'Cho minh xin them anh pin duoc khong shop?', 'time' => '09:20'],
                    ['from' => 'them', 'text' => 'San pham con hang khong shop oi?', 'time' => '09:45'],
                ],
            ],
            [
                'id' => 2, 'name' => 'Đoàn Thị Bích Ngọc', 'unread' => 0,
                'last' => 'Cam on shop, minh da nhan duoc hang roi a', 'time' => '1 giờ trước',
                'product' => 'MacBook Air M1 2020 8GB/256GB',
                'messages' => [
                    ['from' => 'them', 'text' => 'Shop oi khi nao ship hang a?', 'time' => 'Hôm qua'],
                    ['from' => 'me', 'text' => 'Minh gui hang trong hom nay nhe ban!', 'time' => 'Hôm qua'],
                    ['from' => 'them', 'text' => 'Cam on shop, minh da nhan duoc hang roi a', 'time' => '1 giờ trước'],
                ],
            ],
            [
                'id' => 3, 'name' => 'Võ Thị Minh Nguyệt', 'unread' => 1,
                'last' => 'Co the giam gia them chut khong shop?', 'time' => 'Hôm qua',
                'product' => 'Laptop Dell XPS 13 i7',
                'messages' => [
                    ['from' => 'them', 'text' => 'Co the giam gia them chut khong shop?', 'time' => 'Hôm qua'],
                ],
            ],
        ];
    @endphp

    <div class="flex flex-col lg:flex-row gap-6">
        @include('seller.partials.sidebar')

        <div class="flex-1 min-w-0">
            <h1 class="text-xl font-bold text-gray-800 mb-5">Chăm sóc khách hàng</h1>

            <div class="bg-white rounded-xl border border-gray-100 overflow-hidden flex flex-col md:flex-row h-[560px]">
                <div class="w-full md:w-72 shrink-0 border-b md:border-b-0 md:border-r border-gray-100 overflow-y-auto">
                    @foreach($conversations as $c)
                        <button type="button" onclick="showConversation({{ $c['id'] }})" id="conv-btn-{{ $c['id'] }}"
                                class="conv-btn w-full text-left px-4 py-3 flex items-start gap-3 border-b border-gray-50 hover:bg-gray-50 {{ $loop->first ? 'bg-orange-50' : '' }}">
                            <span class="w-9 h-9 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold text-sm shrink-0">
                                {{ mb_strtoupper(mb_substr($c['name'], 0, 1)) }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-sm font-semibold text-gray-800 truncate">{{ $c['name'] }}</span>
                                    <span class="text-[11px] text-gray-400 shrink-0">{{ $c['time'] }}</span>
                                </div>
                                <div class="text-xs text-gray-500 truncate mt-0.5">{{ $c['last'] }}</div>
                            </div>
                            @if($c['unread'] > 0)
                                <span class="w-5 h-5 rounded-full bg-orange-500 text-white text-[10px] font-bold flex items-center justify-center shrink-0">{{ $c['unread'] }}</span>
                            @endif
                        </button>
                    @endforeach
                </div>

                <div class="flex-1 flex flex-col min-w-0">
                    @foreach($conversations as $c)
                        <div id="conv-panel-{{ $c['id'] }}" class="conv-panel {{ $loop->first ? '' : 'hidden' }} flex-1 flex flex-col min-h-0">
                            <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between">
                                <div>
                                    <div class="text-sm font-semibold text-gray-800">{{ $c['name'] }}</div>
                                    <div class="text-xs text-gray-400">Về: {{ $c['product'] }}</div>
                                </div>
                            </div>

                            <div class="flex-1 overflow-y-auto p-4 space-y-3">
                                @foreach($c['messages'] as $m)
                                    <div class="flex {{ $m['from'] === 'me' ? 'justify-end' : 'justify-start' }}">
                                        <div class="max-w-[75%]">
                                            <div @class([
                                                'text-sm px-3.5 py-2 rounded-2xl',
                                                'bg-orange-500 text-white rounded-br-sm' => $m['from'] === 'me',
                                                'bg-gray-100 text-gray-800 rounded-bl-sm' => $m['from'] === 'them',
                                            ])>
                                                {{ $m['text'] }}
                                            </div>
                                            <div class="text-[11px] text-gray-400 mt-1 {{ $m['from'] === 'me' ? 'text-right' : '' }}">{{ $m['time'] }}</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="p-3 border-t border-gray-100 flex items-center gap-2">
                                <input type="text" disabled placeholder="Tinh nang nhan tin dang duoc xay dung..."
                                       class="flex-1 !border !border-gray-200 rounded-full px-4 py-2 text-sm bg-gray-50 text-gray-400 cursor-not-allowed">
                                <button type="button" disabled
                                        class="bg-gray-200 text-gray-400 font-semibold text-sm px-5 py-2 rounded-full cursor-not-allowed shrink-0">
                                    Gửi
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <script>
        function showConversation(id) {
            document.querySelectorAll('.conv-panel').forEach(el => el.classList.add('hidden'));
            document.getElementById('conv-panel-' + id).classList.remove('hidden');

            document.querySelectorAll('.conv-btn').forEach(el => el.classList.remove('bg-orange-50'));
            document.getElementById('conv-btn-' + id).classList.add('bg-orange-50');
        }
    </script>
@endsection