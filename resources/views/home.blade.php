@extends('layouts.app')

@section('title', 'Trang chủ')

@section('content')
    {{-- Banner cam đặc trưng --}}
    <div class="p-4 p-md-5 mb-4 rounded-3 text-white" style="background-color:#ff6600;">
        <h1 class="fw-bold mb-2">Mua bán & thuê đồ cũ dễ dàng</h1>
        <p class="mb-0">Hàng ngàn sản phẩm chất lượng, giá tốt từ cộng đồng ChợTốt.</p>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Tin đăng mới nhất</h5>
        <a href="{{ route('products.index') }}" class="small text-decoration-none" style="color:#ff6600;">
            Xem tất cả <i class="bi bi-chevron-right"></i>
        </a>
    </div>

    <div class="row g-3">
        @forelse ($products ?? [] as $product)
            <div class="col-6 col-md-3">
                <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none text-dark">
                    <div class="card h-100 border-0 shadow-sm" style="border-radius:10px;">
                        <img src="{{ $product->primaryImage?->url ?? 'https://via.placeholder.com/300x300?text=No+Image' }}"
                             class="card-img-top" style="height:180px;object-fit:cover;border-radius:10px 10px 0 0;">
                        <div class="card-body p-2">
                            <h6 class="card-title small text-truncate mb-1">{{ $product->title }}</h6>

                            @if($product->canBeSold())
                                <p class="fw-bold mb-0" style="color:#ff6600;">
                                    {{ number_format($product->price) }}đ
                                </p>
                            @endif

                            @if($product->canBeRented())
                                <span class="badge bg-light text-secondary small">
                                    Thuê {{ number_format($product->rent_price_per_day) }}đ/ngày
                                </span>
                            @endif
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <p class="text-muted">Chưa có sản phẩm nào. Chạy seeder để có dữ liệu mẫu.</p>
        @endforelse
    </div>
@endsection
