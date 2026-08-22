@extends('layouts.app')

@section('content')
    <div style="display:flex; gap:20px;">
        <aside style="width:200px; flex-shrink:0;">
            <div class="card">
                <div style="font-weight:700; margin-bottom:10px;">⚙️ Quản trị</div>
                <div style="display:flex; flex-direction:column; gap:8px;">
                    <a href="{{ route('admin.users.index') }}">👤 Người dùng</a>
                    <a href="{{ route('admin.products.index') }}">📦 Sản phẩm</a>
                </div>
            </div>
        </aside>
        <div style="flex:1;">
            @yield('admin-content')
        </div>
    </div>
@endsection