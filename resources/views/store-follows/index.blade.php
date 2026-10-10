@extends('layouts.app')
@section('title', 'Cửa hàng đang theo dõi')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">🏪 Cửa hàng đang theo dõi</h1>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if($follows->isEmpty())
        <div class="bg-white rounded-xl border border-gray-100 py-16 text-center text-gray-500">
            <p class="text-5xl mb-4">🏪</p>
            <p class="mb-4">Bạn chưa theo dõi cửa hàng nào.</p>
            <a href="{{ route('stores.index') }}" class="text-orange-500 hover:text-orange-600 font-medium">
                Khám phá cửa hàng ngay
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($follows as $follow)
                @if($follow->store)
                    <div class="bg-white rounded-xl border border-gray-100 p-4 hover:shadow-lg transition-all">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-14 h-14 rounded-xl bg-gray-100 flex items-center justify-center text-2xl overflow-hidden">
                                @if($follow->store->logo)
                                    <img src="{{ asset('storage/' . $follow->store->logo) }}" 
                                         alt="{{ $follow->store->name }}"
                                         class="w-full h-full object-cover">
                                @else
                                    🏪
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <a href="{{ route('stores.show', $follow->store) }}" 
                                   class="font-semibold text-gray-800 hover:text-orange-600 truncate block">
                                    {{ $follow->store->name }}
                                </a>
                                <div class="text-xs text-gray-500">
                                    {{ $follow->store->total_products ?? 0 }} sản phẩm
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                            <div class="text-xs text-gray-500">
                                ⭐ {{ number_format($follow->store->rating_avg ?? 0, 1) }}
                            </div>
                            <form action="{{ route('stores.unfollow', $follow->store) }}" method="POST"
                                  onsubmit="return confirm('Bỏ theo dõi cửa hàng này?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-500 hover:text-red-700 font-medium">
                                    Bỏ theo dõi
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
        
        <div class="mt-6">{{ $follows->links() }}</div>
    @endif
</div>
@endsection