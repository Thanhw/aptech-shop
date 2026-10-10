<div class="space-y-5">

    {{-- Username --}}
    <div>
        <label for="username" class="block text-sm font-semibold text-gray-700 mb-1.5">
            Tên đăng nhập <span class="text-red-500">*</span>
        </label>
        <div class="relative">
            <div class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <input type="text" id="username" name="username" required
                   value="{{ old('username', $user->username ?? '') }}"
                   placeholder="Nhập tên đăng nhập..."
                   class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100 transition-all @error('username') border-red-500 @enderror">
        </div>
        @error('username')
            <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                {{ $message }}
            </p>
        @enderror
    </div>

    {{-- Email --}}
    <div>
        <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">
            Email <span class="text-red-500">*</span>
        </label>
        <div class="relative">
            <div class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <input type="email" id="email" name="email" required
                   value="{{ old('email', $user->email ?? '') }}"
                   placeholder="example@email.com"
                   class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100 transition-all @error('email') border-red-500 @enderror">
        </div>
        @error('email')
            <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                {{ $message }}
            </p>
        @enderror
    </div>

    {{-- Phone --}}
    <div>
        <label for="phone" class="block text-sm font-semibold text-gray-700 mb-1.5">
            Số điện thoại
        </label>
        <div class="relative">
            <div class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
            </div>
            <input type="text" id="phone" name="phone"
                   value="{{ old('phone', $user->phone ?? '') }}"
                   placeholder="Nhập số điện thoại..."
                   class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100 transition-all @error('phone') border-red-500 @enderror">
        </div>
        @error('phone')
            <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
        @enderror
    </div>

    {{-- Password --}}
    <div>
        <label for="password" class="block text-sm font-semibold text-gray-700 mb-1.5">
            Mật khẩu
            @if(isset($user) && $user->exists)
                <span class="text-gray-400 font-normal text-xs">(để trống nếu không đổi)</span>
            @else
                <span class="text-red-500">*</span>
            @endif
        </label>
        <div class="relative">
            <div class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>
            <input type="password" id="password" name="password"
                   {{ isset($user) && $user->exists ? '' : 'required' }}
                   placeholder="Nhập mật khẩu..."
                   class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100 transition-all @error('password') border-red-500 @enderror">
        </div>
        @error('password')
            <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
        @enderror
    </div>

    {{-- Password confirmation (chỉ hiện khi tạo mới) --}}
    @if(!isset($user) || !$user->exists)
        <div>
            <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-1.5">
                Xác nhận mật khẩu <span class="text-red-500">*</span>
            </label>
            <div class="relative">
                <div class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <input type="password" id="password_confirmation" name="password_confirmation" required
                       placeholder="Nhập lại mật khẩu..."
                       class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100 transition-all">
            </div>
        </div>
    @endif

    {{-- Role + Status --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="role" class="block text-sm font-semibold text-gray-700 mb-1.5">
                Vai trò <span class="text-red-500">*</span>
            </label>
            <select id="role" name="role" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100 bg-white @error('role') border-red-500 @enderror">
                <option value="user"      {{ old('role', $user->role ?? 'user') === 'user'      ? 'selected' : '' }}>Người dùng</option>
                <option value="moderator" {{ old('role', $user->role ?? '') === 'moderator' ? 'selected' : '' }}>Kiểm duyệt viên</option>
                <option value="admin"     {{ old('role', $user->role ?? '') === 'admin'     ? 'selected' : '' }}>Quản trị viên</option>
            </select>
            @error('role')
                <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="status" class="block text-sm font-semibold text-gray-700 mb-1.5">
                Trạng thái <span class="text-red-500">*</span>
            </label>
            <select id="status" name="status" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100 bg-white @error('status') border-red-500 @enderror">
                <option value="active"    {{ old('status', $user->status ?? 'active') === 'active'    ? 'selected' : '' }}>Hoạt động</option>
                <option value="pending"   {{ old('status', $user->status ?? '') === 'pending'   ? 'selected' : '' }}>Chờ duyệt</option>
                <option value="suspended" {{ old('status', $user->status ?? '') === 'suspended' ? 'selected' : '' }}>Tạm khóa</option>
                <option value="banned"    {{ old('status', $user->status ?? '') === 'banned'    ? 'selected' : '' }}>Khóa vĩnh viễn</option>
            </select>
            @error('status')
                <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
            @enderror
        </div>
    </div>

</div>