@extends('layouts.admin')
@section('title', 'Chi tiết hoàn tiền')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.refunds.index') }}" class="text-gray-400 hover:text-gray-600">← Quay lại</a>
        <h1 class="text-2xl font-bold text-gray-800">Chi tiết yêu cầu hoàn tiền</h1>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 mb-4">
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <div class="text-xs text-gray-400">Mã đơn hàng</div>
                <div class="font-bold">{{ $refund->order->order_code ?? '—' }}</div>
            </div>
            <div>
                <div class="text-xs text-gray-400">Người mua</div>
                <div class="font-bold">{{ $refund->order->buyer->username ?? '—' }}</div>
            </div>
            <div>
                <div class="text-xs text-gray-400">Số tiền hoàn</div>
                <div class="font-bold text-red-600 text-lg">{{ number_format($refund->amount, 0, ',', '.') }}đ</div>
            </div>
            <div>
                <div class="text-xs text-gray-400">Trạng thái</div>
                <div class="font-bold">{{ $refund->status }}</div>
            </div>
        </div>

        <div class="border-t border-gray-100 pt-4">
            <div class="text-xs text-gray-400 mb-2">Lý do hoàn tiền</div>
            <div class="text-sm text-gray-700 whitespace-pre-line">{{ $refund->reason }}</div>
        </div>
    </div>

    @if($refund->status === 'pending')
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 space-y-4">
            <h3 class="font-semibold text-gray-800">Xử lý yêu cầu</h3>
            
            <form action="{{ route('admin.refunds.approve', $refund) }}" method="POST" 
                  onsubmit="return confirm('Duyệt hoàn tiền cho đơn hàng này?');">
                @csrf
                @method('PATCH')
                <button type="submit" class="w-full bg-green-500 hover:bg-green-600 text-white font-semibold py-3 rounded-xl transition-colors">
                    ✅ Duyệt và hoàn tiền
                </button>
            </form>

            <form action="{{ route('admin.refunds.reject', $refund) }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Lý do từ chối</label>
                    <textarea name="admin_note" rows="3" required
                              placeholder="Nhập lý do từ chối..."
                              class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm"></textarea>
                </div>
                <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white font-semibold py-3 rounded-xl transition-colors"
                        onclick="return confirm('Từ chối yêu cầu hoàn tiền này?');">
                    ❌ Từ chối
                </button>
            </form>
        </div>
    @endif
</div>
@endsection