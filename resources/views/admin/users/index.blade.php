@extends('layouts.admin')
@section('title', 'Quản lý người dùng')

@section('admin-content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
        <h1 class="text-xl font-bold text-gray-800">Người dùng</h1>
        <a href="{{ route('admin.users.create') }}"
           class="inline-flex items-center gap-1.5 bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm px-4 py-2.5 rounded-full transition-colors w-fit">
            <span>+</span> Thêm người dùng
        </a>
    </div>

    <form method="GET" class="mb-4">
        <input type="text" name="keyword" placeholder="Tìm theo tên/email..." value="{{ request('keyword') }}"
               class="w-full max-w-xs !border !border-gray-300 rounded-lg px-3 py-2 text-sm">
    </form>

    <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-gray-400 text-xs bg-gray-50">
                    <th class="px-5 py-3 font-medium">Tên</th>
                    <th class="px-5 py-3 font-medium">Email</th>
                    <th class="px-5 py-3 font-medium">Vai trò</th>
                    <th class="px-5 py-3 font-medium">SĐT</th>
                    <th class="px-5 py-3 font-medium">VIP</th>
                    <th class="px-5 py-3 font-medium"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                    <tr class="border-t border-gray-50">
                        <td class="px-5 py-3 text-gray-800 font-medium">{{ $u->name }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ $u->email }}</td>
                        <td class="px-5 py-3">
                            <span @class([
                                'text-xs font-semibold px-2.5 py-1 rounded-full',
                                'bg-purple-50 text-purple-700' => $u->role === 'admin',
                                'bg-orange-50 text-orange-700' => $u->role === 'seller',
                                'bg-blue-50 text-blue-700' => !in_array($u->role, ['admin', 'seller']),
                            ])>
                                {{ ['admin' => 'Admin', 'seller' => 'Seller'][$u->role] ?? 'Buyer' }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-gray-600">{{ $u->phone ?? '—' }}</td>
                        <td class="px-5 py-3">{{ $u->is_vip ? '⭐' : '—' }}</td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.users.edit', $u->id) }}"
                                   class="text-sm font-medium text-gray-600 hover:text-orange-600 px-3 py-1.5 rounded-lg border border-gray-200 hover:border-orange-300">
                                    Sửa
                                </a>
                                <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Xóa người dùng này?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-sm font-medium text-red-500 hover:text-red-700 px-3 py-1.5 rounded-lg border border-red-100 hover:border-red-300">
                                        Xóa
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $users->links() }}</div>
@endsection