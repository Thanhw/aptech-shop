<header class="sticky-top">
    {{-- Thanh trên cùng: logo, tìm kiếm, đăng tin, tài khoản --}}
    <nav class="navbar navbar-expand-lg" style="background-color:#ff6600;">
        <div class="container">
            <a class="navbar-brand fw-bold text-white fs-3" href="{{ url('/') }}">
                Chợ<span style="color:#1c1c1c;"> Tốt</span>
            </a>

            <button class="navbar-toggler bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                {{-- Ô tìm kiếm kiểu Chợ Tốt: bo tròn, có icon kính lúp bên phải --}}
                <form class="d-flex mx-lg-4 my-2 my-lg-0 flex-grow-1" action="{{ route('products.index') }}" method="GET">
                    <div class="input-group">
                        <input type="search" name="q" class="form-control border-0" placeholder="Tìm kiếm sản phẩm, danh mục..."
                               value="{{ request('q') }}" style="border-radius: 20px 0 0 20px;">
                        <button class="btn btn-light border-0" type="submit" style="border-radius: 0 20px 20px 0;">
                            <i class="bi bi-search text-secondary"></i>
                        </button>
                    </div>
                </form>

                <ul class="navbar-nav align-items-lg-center ms-auto">
                    <li class="nav-item">
                        <a class="btn btn-light fw-semibold px-3 me-lg-2 mb-2 mb-lg-0"
                           style="border-radius:20px; color:#ff6600;"
                           href="{{ route('products.create') }}">
                            <i class="bi bi-plus-lg"></i> Đăng tin
                        </a>
                    </li>

                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown">
                                @if (Auth::user()->avatar)
                                    <img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="rounded-circle bg-white" width="28" height="28">
                                @else
                                    <i class="bi bi-person-circle fs-5"></i>
                                @endif
                                {{ Str::limit(Auth::user()->name, 12) }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person"></i> Hồ sơ của tôi</a></li>
                                <li><a class="dropdown-item" href="{{ route('orders.index') }}"><i class="bi bi-bag"></i> Đơn mua/thuê của tôi</a></li>
                                <li><a class="dropdown-item" href="{{ route('products.my') }}"><i class="bi bi-card-list"></i> Tin đã đăng</a></li>
                                @if (Auth::user()->isAdmin())
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Trang quản trị</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right"></i> Đăng xuất
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link text-white" href="{{ route('login') }}">Đăng nhập</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="{{ route('register') }}">Đăng ký</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    {{-- Thanh danh mục ngang, giống dải category của Chợ Tốt --}}
    <div class="bg-white border-bottom d-none d-lg-block">
        <div class="container">
            <ul class="nav">
                @foreach (($categories ?? []) as $category)
                    <li class="nav-item">
                        <a class="nav-link px-3 py-2 text-dark small fw-medium"
                           href="{{ route('products.index', ['category' => $category->slug]) }}">
                            {{ $category->name }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</header>
