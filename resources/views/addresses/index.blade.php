@extends('layouts.app')
@section('title', 'Địa chỉ của tôi')

@section('content')
@php
    $totalAddresses = $addresses->count();
    $defaultAddress = $addresses->firstWhere('is_default', true);
@endphp

<div class="max-w-3xl mx-auto space-y-6">

    {{-- ==================== HEADER ==================== --}}
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-orange-50 flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Địa chỉ của tôi</h1>
                <p class="text-sm text-gray-500 mt-0.5">
                    @if($totalAddresses > 0)
                        {{ $totalAddresses }} địa chỉ đã lưu
                    @else
                        Chưa có địa chỉ nào
                    @endif
                </p>
            </div>
        </div>

        @if($totalAddresses > 0)
            <a href="{{ route('addresses.create') }}"
               class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold px-5 py-2.5 rounded-full transition-colors shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Thêm địa chỉ
            </a>
        @endif
    </div>

    {{-- ==================== EMPTY STATE ==================== --}}
    @if($addresses->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm py-20 text-center">
            <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-orange-50 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-orange-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <p class="text-gray-700 font-semibold mb-1">Bạn chưa có địa chỉ nào</p>
            <p class="text-sm text-gray-400 mb-6">Thêm địa chỉ để thuận tiện hơn khi mua hàng</p>
            <a href="{{ route('addresses.create') }}"
               class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold px-6 py-3 rounded-full transition-colors shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Thêm địa chỉ đầu tiên
            </a>
        </div>
    @else
        {{-- ==================== ADDRESS LIST ==================== --}}
        <div class="space-y-3">
            @foreach($addresses as $address)
                @php $isDefault = $address->is_default; @endphp

                <div class="bg-white rounded-2xl border-2 {{ $isDefault ? 'border-orange-300 bg-orange-50/30' : 'border-gray-200' }} shadow-sm overflow-hidden transition-all hover:shadow-md">

                    {{-- Badge default --}}
                    @if($isDefault)
                        <div class="bg-orange-500 text-white text-[10px] font-bold uppercase tracking-wide px-4 py-1.5 flex items-center gap-1.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2l2.39 7.36H22l-6.18 4.49 2.39 7.36L12 16.72 5.79 21.2l2.39-7.36L2 9.36h7.61L12 2z"/>
                            </svg>
                            Địa chỉ mặc định
                        </div>
                    @endif

                    <div class="p-5">
                        {{-- Info --}}
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-full {{ $isDefault ? 'bg-orange-100' : 'bg-gray-100' }} flex items-center justify-center shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 {{ $isDefault ? 'text-orange-600' : 'text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 flex-wrap mb-1">
                                    <span class="font-semibold text-gray-800">{{ $address->receiver_name }}</span>
                                    <span class="text-gray-300">|</span>
                                    <span class="text-sm text-gray-600">{{ $address->phone }}</span>
                                </div>
                                <div class="text-sm text-gray-500 leading-relaxed">
                                    {{ $address->address_detail }},
                                    {{ $address->ward }},
                                    {{ $address->district }},
                                    {{ $address->province }}
                                </div>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="flex items-center gap-2 mt-4 pt-4 border-t border-gray-100 flex-wrap">
                            <a href="{{ route('addresses.edit', $address) }}"
                               class="inline-flex items-center gap-1.5 text-sm text-blue-600 hover:text-blue-700 font-medium px-3 py-1.5 rounded-lg hover:bg-blue-50 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                Sửa
                            </a>

                            @if(!$isDefault)
                                <form action="{{ route('addresses.default', $address) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="inline-flex items-center gap-1.5 text-sm text-emerald-600 hover:text-emerald-700 font-medium px-3 py-1.5 rounded-lg hover:bg-emerald-50 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        Đặt mặc định
                                    </button>
                                </form>

                                <form action="{{ route('addresses.destroy', $address) }}" method="POST"
                                      class="inline ml-auto"
                                      onsubmit="return confirm('Bạn có chắc muốn xóa địa chỉ này?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center gap-1.5 text-sm text-red-500 hover:text-red-700 font-medium px-3 py-1.5 rounded-lg hover:bg-red-50 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        Xóa
                                    </button>
                                </form>
                            @else
                                {{-- Nếu là default → không xóa, chỉ có "Sửa" --}}
                                <span class="ml-auto text-xs text-gray-400 italic">
                                    Không thể xóa địa chỉ mặc định
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection