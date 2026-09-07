<div class="space-y-6">
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            👤 Tên đăng nhập <span class="text-red-500">*</span>
        </label>
        <input type="text" name="username" required value="{{ old('username', $user->username ?? '') }}"
               placeholder="Nhập tên đăng nhập..."
               class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all">
        @error('username')
            <p class="text-red-500 text-sm mt-1">⚠️ {{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            📧 Email <span class="text-red-500">*</span>
        </label>
        <input type="email" name="email" required value="{{ old('email', $user->email ?? '') }}"
               placeholder="example@email.com"
               class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all">
        @error('email')
            <p class="text-red-500 text-sm mt-1">⚠️ {{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            🔒 Mật khẩu {{ isset($user) && $user->exists ? '<span class="text-gray-400 font-normal">(để trống nếu không đổi)</span>' : '<span class="text-red-500">*</span>' }}
        </label>
        <input type="password" name="password" {{ isset($user) && $user->exists ? '' : 'required' }}
               placeholder="Nhập mật khẩu..."
               class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all">
        @error('password')
            <p class="text-red-500 text-sm mt-1">⚠️ {{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">🎯 Vai trò</label>
        <select name="role" required
                class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all">
            <option value="user" @selected(old('role', $user->role ?? 'user') === 'user')>👤 User</option>
            <option value="moderator" @selected(old('role', $user->role ?? '') === 'moderator')>🛡️ Moderator</option>
            <option value="admin" @selected(old('role', $user->role ?? '') === 'admin')>👑 Admin</option>
        </select>
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">📊 Trạng thái</label>
        <select name="status" required
                class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all">
            <option value="active" @selected(old('status', $user->status ?? 'active') === 'active')>🟢 Hoạt động</option>
            <option value="pending" @selected(old('status', $user->status ?? '') === 'pending')>🟡 Chờ duyệt</option>
            <option value="suspended" @selected(old('status', $user->status ?? '') === 'suspended')>🟠 Tạm khóa</option>
            <option value="banned" @selected(old('status', $user->status ?? '') === 'banned')>🔴 Khóa vĩnh viễn</option>
        </select>
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">📱 Số điện thoại</label>
        <input type="text" name="phone" value="{{ old('phone', $user->phone ?? '') }}"
               placeholder="Nhập số điện thoại..."
               class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all">
    </div>
</div>