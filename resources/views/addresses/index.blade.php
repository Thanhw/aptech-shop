@extends('layouts.app')
@section('title', 'Địa chỉ của tôi')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="flex items-center justify-between mb-5">
            <h1 class="text-xl font-bold text-gray-800">📍 Địa chỉ của tôi</h1>
            <a href="{{ route('addresses.create') }}" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                + Thêm địa chỉ
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
                {{ session('error') }}
            </div>
        @endif

        @if($addresses->isEmpty())
            <div class="bg-white rounded-xl border border-gray-100 py-16 text-center text-gray-500">
                <p class="mb-4">Bạn chưa có địa chỉ nào.</p>
                <a href="{{ route('addresses.create') }}" class="text-orange-500 hover:text-orange-600 font-medium">
                    + Thêm địa chỉ ngay
                </a>
            </div>
        @else
            <div class="space-y-3">
                @foreach($addresses as $address)
                    <div class="bg-white rounded-xl border {{ $address->is_default ? 'border-orange-300' : 'border-gray-100' }} p-5">
                        <div class="flex items-start justify-between">
                            <div>
                                <div class="font-semibold text-gray-800">
                                    {{ $address->receiver_name }} - {{ $address->phone }}
                                </div>
                                <div class="text-sm text-gray-500 mt-1">
                                    {{ $address->address_detail }}, {{ $address->ward }}, {{ $address->district }}, {{ $address->province }}
                                </div>
                            </div>
                            @if($address->is_default)
                                <span class="text-xs bg-orange-100 text-orange-600 px-2 py-1 rounded-full font-medium">
                                    Mặc định
                                </span>
                            @endif
                        </div>
                        
                        <div class="flex gap-4 mt-3 pt-3 border-t border-gray-100">
                            {{-- Nút Sửa --}}
                            <a href="{{ route('addresses.edit', $address) }}" 
                               class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                                ✏️ Sửa
                            </a>
                            
                            {{-- Nút Đặt mặc định --}}
                            @if(!$address->is_default)
                                <form action="{{ route('addresses.default', $address) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-sm text-green-600 hover:text-green-800 font-medium">
                                        ⭐ Đặt mặc định
                                    </button>
                                </form>
                            @endif
                            
                            {{-- Nút Xóa --}}
                            @if(!$address->is_default)
                                <form action="{{ route('addresses.destroy', $address) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Bạn có chắc muốn xóa địa chỉ này?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm text-red-500 hover:text-red-700 font-medium">
                                        🗑️ Xóa
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection