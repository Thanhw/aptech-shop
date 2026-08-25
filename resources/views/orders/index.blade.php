@extends('layouts.app')
@section('title', 'Đơn mua')

@section('content')
    <h1 class="text-xl font-bold text-gray-800 mb-5">📦 Đơn mua</h1>

    @if($orders->isEmpty())
        <div class="bg-white rounded-xl border border-gray-100 py-16 text-center text-gray-500">
            Bạn chưa có đơn mua nào.
        </div>
    @else
        <div class="space-y-3">
            @foreach($orders as $order)
                <div class="bg-white rounded-xl border border-gray-100 p-4 flex items-center gap-4">
                    <div class="w-16 h-16 rounded-lg shrink-0 overflow-hidden flex items-center justify-center">
                        @if($order->product)
                            @if($order->product->images->first())
                                <img src="{{ $order->product->images->first()->path }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gradient-to-br {{ $order->product->placeholder_gradient }} flex items-center justify-center text-2xl">
                                    {{ $order->product->category->icon ?? '📦' }}
                                </div>
                            @endif
                        @else
                            <div class="w-full h-full bg-gray-100 flex items-center justify-center text-gray-300 text-xl">📦</div>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-semibold text-gray-800 line-clamp-1">{{ $order->product->title ?? 'Sản phẩm đã bị xóa' }}</div>
                        <div class="text-xs text-gray-400 mt-1">Người bán: {{ $order->seller->name ?? '—' }} · {{ $order->created_at->diffForHumans() }}</div>

                        @if($order->status === 'pending')
                            <button type="button" title="Giao diện demo — chưa xử lý"
                                    class="mt-2 text-xs font-medium text-red-500 hover:text-red-700 px-3 py-1 rounded-lg border border-red-100 hover:border-red-300 w-fit">
                                Hủy đơn
                            </button>
                        @endif
                    </div>
                    <div class="text-right shrink-0">
                        <div class="text-red-600 font-bold text-sm">{{ number_format($order->total_amount) }}đ</div>
                        <span @class([
                            'text-xs font-semibold px-2.5 py-1 rounded-full mt-1 inline-block',
                            'bg-green-50 text-green-700' => $order->status === 'paid',
                            'bg-indigo-50 text-indigo-700' => $order->status === 'completed',
                            'bg-amber-50 text-amber-700' => $order->status === 'pending',
                            'bg-red-50 text-red-600' => $order->status === 'cancelled',
                        ])>
                            {{ $order->status_label }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-6">{{ $orders->links() }}</div>
    @endif
@endsection