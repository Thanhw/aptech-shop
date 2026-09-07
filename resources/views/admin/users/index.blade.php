@extends('layouts.admin')
@section('title', 'Quản lý người dùng')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
        <h1 class="text-xl font-bold text-gray-800">Người dùng</h1>
        <a href="{{ route('admin.users.create') }}"
           class="inline-flex items-center gap-1.5 bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm px-4 py-2.5 rounded-full transition-colors w-fit">
            <span>+</span> Thêm người dùng
        </a>
    </div>

    <form method="GET" class="mb-4 flex gap-3">
        <input type="text" name="keyword" placeholder="Tìm theo username/email..." value="{{ request('keyword') }}"
               class="w-full max-w-xs border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-orange-500">
        <select name="role" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-orange-500">
            <option value="">Tất cả vai trò</option>
            <option value="user" @selected(request('role') === 'user')>User</option>
            <option value="moderator" @selected(request('role') === 'moderator')>Moderator</option>
            <option value="admin" @selected(request('role') === 'admin')>Admin</option>
        </select>
        <select name="status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-orange-500">
            <option value="">Tất cả trạng thái</option>
            <option value="active" @selected(request('status') === 'active')>Hoạt động</option>
            <option value="pending" @selected(request('status') === 'pending')>Chờ duyệt</option>
            <option value="suspended" @selected(request('status') === 'suspended')>Tạm khóa</option>
            <option value="banned" @selected(request('status') === 'banned')>Khóa</option>
        </select>
        <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm px-5 py-2 rounded-lg transition-colors">
            Lọc
        </button>
    </form>

    <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-gray-400 text-xs bg-gray-50">
                    <th class="px-5 py-3 font-medium">Username</th>
                    <th class="px-5 py-3 font-medium">Email</th>
                    <th class="px-5 py-3 font-medium">Vai trò</th>
                    <th class="px-5 py-3 font-medium">SĐT</th>
                    <th class="px-5 py-3 font-medium">Trạng thái</th>
                    <th class="px-5 py-3 font-medium"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                    <tr class="border-t border-gray-50 hover:bg-gray-50">
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center font-bold text-sm">
                                    {{ strtoupper(substr($u->username ?? 'U', 0, 1)) }}
                                </div>
                                <span class="text-gray-800 font-medium">{{ $u->username }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-3 text-gray-600">{{ $u->email }}</td>
                        <td class="px-5 py-3">
                            @php
                                $roleClasses = [
                                    'admin' => 'bg-purple-50 text-purple-700',
                                    'moderator' => 'bg-yellow-50 text-yellow-700',
                                    'user' => 'bg-blue-50 text-blue-700',
                                ];
                                $roleLabels = [
                                    'admin' => 'Admin',
                                    'moderator' => 'Moderator',
                                    'user' => 'User',
                                ];
                            @endphp
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $roleClasses[$u->role] ?? 'bg-gray-50 text-gray-700' }}">
                                {{ $roleLabels[$u->role] ?? $u->role }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-gray-600">{{ $u->phone ?? '—' }}</td>
                        <td class="px-5 py-3">
                            @php
                                $statusClasses = [
                                    'active' => 'bg-green-50 text-green-700',
                                    'pending' => 'bg-amber-50 text-amber-700',
                                    'suspended' => 'bg-orange-50 text-orange-700',
                                    'banned' => 'bg-red-50 text-red-600',
                                ];
                                $statusLabels = [
                                    'active' => 'Hoạt động',
                                    'pending' => 'Chờ duyệt',
                                    'suspended' => 'Tạm khóa',
                                    'banned' => 'Đã khóa',
                                ];
                            @endphp
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $statusClasses[$u->status] ?? 'bg-gray-50 text-gray-700' }}">
                                {{ $statusLabels[$u->status] ?? $u->status }}
                            </span>
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.users.edit', $u->id) }}"
                                   class="text-sm font-medium text-gray-600 hover:text-orange-600 px-3 py-1.5 rounded-lg border border-gray-200 hover:border-orange-300">
                                    Sửa
                                </a>
                                @if($u->status === 'active')
                                    <form action="{{ route('admin.users.suspend', $u->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="text-sm font-medium text-orange-600 hover:text-orange-800 px-3 py-1.5 rounded-lg border border-orange-100 hover:border-orange-300">
                                            Khóa
                                        </button>
                                    </form>
                                @elseif(in_array($u->status, ['suspended', 'banned']))
                                    <form action="{{ route('admin.users.activate', $u->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="text-sm font-medium text-green-600 hover:text-green-800 px-3 py-1.5 rounded-lg border border-green-100 hover:border-green-300">
                                            Mở khóa
                                        </button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Xóa người dùng này?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-sm font-medium text-red-500 hover:text-red-700 px-3 py-1.5 rounded-lg border border-red-100 hover:border-red-300">
                                        Xóa
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-16 text-center text-gray-500">
                            Không có người dùng nào.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $users->links() }}</div>
@endsection