@extends('layouts.app')
@section('title', 'Thanh toán')

@section('content')
    @php
        $currentUser = Auth::user();
        $addresses = $currentUser->addresses ?? collect();
    @endphp

    <h1 class="text-xl font-bold text-gray-800 mb-5">Thanh toán</h1>

    @if($cartItems->isEmpty())
        <div class="bg-white rounded-xl border border-gray-100 py-16 text-center text-gray-500">
            Giỏ hàng trống. <a href="{{ route('products.index') }}" class="text-orange-500">Mua sắm ngay</a>
        </div>
    @else
        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- BỌC TOÀN BỘ TRONG 1 FORM --}}
        <form action="{{ route('checkout.process') }}" method="POST" id="checkout-form">
            @csrf
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 space-y-6">
                    {{-- Địa chỉ nhận hàng --}}
                    <div class="bg-white rounded-xl border border-gray-100 p-6">
                        <h2 class="text-lg font-bold text-gray-800 mb-4">Địa chỉ nhận hàng</h2>
                        @if($addresses->isEmpty())
                            <div class="text-center py-8">
                                <p class="text-gray-500 mb-3">Bạn chưa có địa chỉ nào</p>
                                <a href="{{ route('addresses.create') }}" class="bg-orange-500 text-white px-4 py-2 rounded-lg text-sm">+ Thêm địa chỉ</a>
                            </div>
                        @else
                            <div class="space-y-3">
                                @foreach($addresses as $address)
                                    <label class="flex items-start gap-3 p-4 border rounded-lg cursor-pointer hover:border-orange-400 {{ $address->is_default ? 'border-orange-300 bg-orange-50' : 'border-gray-200' }}">
                                        <input type="radio" name="shipping_address_id" value="{{ $address->id }}" 
                                               {{ $address->is_default ? 'checked' : '' }}
                                               class="mt-1 accent-orange-500"
                                               @if(!$address->is_default) required @endif>
                                        <div>
                                            <div class="font-medium">{{ $address->receiver_name }} - {{ $address->phone }}</div>
                                            <div class="text-sm text-gray-500">
                                                {{ $address->address_detail }}, {{ $address->ward }}, {{ $address->district }}, {{ $address->province }}
                                            </div>
                                            @if($address->is_default)
                                                <span class="text-xs text-orange-500">Mặc định</span>
                                            @endif
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- Sản phẩm --}}
                    <div class="bg-white rounded-xl border border-gray-100 p-6">
                        <h2 class="text-lg font-bold text-gray-800 mb-4">Sản phẩm ({{ $cartItems->count() }})</h2>
                        <div class="space-y-3">
                            @foreach($cartItems as $item)
                                <div class="flex items-center gap-3">
                                    @if($item->product->images->first())
                                        <img src="{{ asset('storage/' . $item->product->images->first()->path) }}" 
                                             class="w-14 h-14 object-cover rounded-lg">
                                    @else
                                        <div class="w-14 h-14 bg-gray-100 rounded-lg flex items-center justify-center">📦</div>
                                    @endif
                                    <div class="flex-1">
                                        <div class="text-sm font-medium">{{ $item->product->title }}</div>
                                        <div class="text-xs text-gray-400">Số lượng: {{ $item->quantity }}</div>
                                    </div>
                                    <div class="text-sm font-bold">
                                        {{ number_format(($item->variant ? $item->variant->price : $item->product->price) * $item->quantity, 0, ',', '.') }}đ
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Tổng đơn --}}
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl border border-gray-100 p-6 sticky top-20">
                        <h2 class="text-lg font-bold text-gray-800 mb-4">Tổng đơn hàng</h2>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span>Tạm tính</span>
                                <span>{{ number_format($totalAmount, 0, ',', '.') }}đ</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Phí vận chuyển</span>
                                <span class="text-green-600">Miễn phí</span>
                            </div>
                            <hr>
                            <div class="flex justify-between font-bold text-lg">
                                <span>Tổng cộng</span>
                                <span class="text-red-600">{{ number_format($totalAmount, 0, ',', '.') }}đ</span>
                            </div>
                        </div>

                        <div class="mt-4 space-y-3">
                            <div>
                                <label class="block text-sm font-medium mb-2">Phương thức thanh toán</label>
                                <select name="payment_method" class="w-full border rounded-lg px-3 py-2">
                                    <option value="cod">Thanh toán khi nhận hàng (COD)</option>
                                    <option value="wallet">Ví Aptech Shop</option>
                                    <option value="bank_transfer">Chuyển khoản ngân hàng</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-2">Ghi chú</label>
                                <textarea name="buyer_note" rows="3" class="w-full border rounded-lg px-3 py-2" placeholder="Ghi chú cho người bán..."></textarea>
                            </div>
                            <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 rounded-lg transition-colors">
                                ✅ Xác nhận đặt hàng
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    @endif
@endsection