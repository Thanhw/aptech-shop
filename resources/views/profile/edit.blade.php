@extends('layouts.app')
@section('title', 'Chỉnh sửa hồ sơ')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Chỉnh sửa hồ sơ</h1>


    @if(session('info'))
        <div class="bg-blue-50 border border-blue-200 text-blue-700 px-4 py-3 rounded-xl mb-4 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('info') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-4">
            <div class="flex items-center gap-2 font-semibold mb-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                Có lỗi xảy ra:
            </div>
            <ul class="list-disc list-inside space-y-0.5 text-sm pl-6">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ========== FORM THÔNG TIN CÁ NHÂN ========== --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm">

        <div class="p-6 border-b border-gray-100 flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-orange-50 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <div>
                <h2 class="text-lg font-semibold text-gray-800">Thông tin cá nhân</h2>
                <p class="text-sm text-gray-500 mt-0.5">Cập nhật thông tin hồ sơ của bạn</p>
            </div>
        </div>

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="p-6" id="profile-form">
            @csrf
            @method('PUT')

            {{-- ========== ẢNH BÌA ========== --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Ảnh bìa hồ sơ
                </label>

                <div id="cover-preview-wrapper"
                     class="relative w-full h-36 rounded-xl overflow-hidden border-2 border-gray-200 shadow-sm transition-all
                            {{ $user->cover_image ? '' : 'bg-gradient-to-r from-orange-500 via-orange-400 to-amber-400' }}">

                    @if($user->cover_image)
                        <img id="cover-preview"
                             src="{{ asset('storage/' . $user->cover_image) }}"
                             alt="Cover"
                             class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-b from-black/5 via-transparent to-black/20 pointer-events-none"></div>
                    @else
                        <div class="pointer-events-none absolute -left-4 top-2 w-24 h-24 rounded-full bg-white/10 blur-xl"></div>
                        <div class="pointer-events-none absolute right-8 -bottom-4 w-32 h-32 rounded-full bg-white/10 blur-xl"></div>
                        <div id="cover-preview-placeholder"
                             class="absolute inset-0 flex flex-col items-center justify-center text-white/90 gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span class="text-xs font-medium">Chưa có ảnh bìa — sẽ dùng gradient mặc định</span>
                        </div>
                    @endif
                </div>

                <div class="flex items-center gap-3 mt-3">
                    <input type="file"
                           id="cover_image"
                           name="cover_image"
                           accept="image/jpeg,image/png,image/jpg,image/webp"
                           class="flex-1 border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('cover_image') border-red-500 @enderror">
                    @if($user->cover_image)
                        <button type="button"
                                onclick="removeCover()"
                                class="text-sm text-red-600 hover:text-red-700 font-medium whitespace-nowrap px-3 py-2 rounded-lg hover:bg-red-50 transition-colors">
                            Xóa ảnh bìa
                        </button>
                    @endif
                </div>

                <p class="text-xs text-gray-500 mt-2 flex items-center gap-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Khuyến nghị <strong>1200×300px</strong>, tối đa <strong>10MB</strong>. Định dạng: JPG, PNG, WEBP.
                </p>
                @error('cover_image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                {{-- Username --}}
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-1">
                        Tên người dùng <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="username" name="username"
                           value="{{ old('username', $user->username) }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('username') border-red-500 @enderror">
                    @error('username')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input type="email" id="email" name="email"
                           value="{{ old('email', $user->email) }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Phone --}}
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">
                        Số điện thoại
                    </label>
                    <input type="text" id="phone" name="phone"
                           value="{{ old('phone', $user->phone) }}"
                           placeholder="0901234567"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('phone') border-red-500 @enderror">
                    @error('phone')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Full name --}}
                <div>
                    <label for="full_name" class="block text-sm font-medium text-gray-700 mb-1">
                        Họ và tên
                    </label>
                    <input type="text" id="full_name" name="full_name"
                           value="{{ old('full_name', $user->full_name) }}"
                           placeholder="Nguyễn Văn A"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('full_name') border-red-500 @enderror">
                    @error('full_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Gender --}}
                <div>
                    <label for="gender" class="block text-sm font-medium text-gray-700 mb-1">
                        Giới tính
                    </label>
                    <select id="gender" name="gender"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('gender') border-red-500 @enderror">
                        <option value="">-- Chọn giới tính --</option>
                        <option value="male"   {{ old('gender', $user->gender) === 'male'   ? 'selected' : '' }}>Nam</option>
                        <option value="female" {{ old('gender', $user->gender) === 'female' ? 'selected' : '' }}>Nữ</option>
                        <option value="other"  {{ old('gender', $user->gender) === 'other'  ? 'selected' : '' }}>Khác</option>
                    </select>
                    @error('gender')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Date of birth --}}
                <div>
                    <label for="date_of_birth" class="block text-sm font-medium text-gray-700 mb-1">
                        Ngày sinh
                    </label>
                    <input type="date" id="date_of_birth" name="date_of_birth"
                           value="{{ old('date_of_birth', $user->date_of_birth ? $user->date_of_birth->format('Y-m-d') : '') }}"
                           max="{{ date('Y-m-d') }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('date_of_birth') border-red-500 @enderror">
                    @error('date_of_birth')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Address --}}
                <div class="md:col-span-2">
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-1">
                        Địa chỉ
                    </label>
                    <input type="text" id="address" name="address"
                           value="{{ old('address', $user->address) }}"
                           placeholder="Số nhà, đường, phường, quận, tỉnh/thành"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('address') border-red-500 @enderror">
                    @error('address')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Avatar --}}
                <div class="md:col-span-2">
                    <label for="avatar" class="block text-sm font-medium text-gray-700 mb-2">
                        Ảnh đại diện
                    </label>

                    <div class="flex items-center gap-5">
                        <div class="shrink-0 relative">
                            <img id="avatar-preview"
                                 src="{{ $user->avatar
                                     ? asset('storage/' . $user->avatar)
                                     : 'https://ui-avatars.com/api/?name=' . urlencode($user->username) . '&background=f97316&color=fff&size=128' }}"
                                 alt="Avatar"
                                 class="w-20 h-20 rounded-full object-cover border-2 border-gray-200 shadow-sm">
                        </div>

                        <div class="flex-1">
                            <input type="file"
                                   id="avatar"
                                   name="avatar"
                                   accept="image/jpeg,image/png,image/jpg,image/webp"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('avatar') border-red-500 @enderror">
                            <p class="text-xs text-gray-500 mt-1">
                                Chấp nhận: JPG, PNG, WEBP. Tối đa <strong>5MB</strong>.
                            </p>
                            @error('avatar')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex gap-3 mt-6 pt-6 border-t border-gray-100">
                <button type="submit"
                        class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white font-semibold px-6 py-2.5 rounded-full transition-colors shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    Lưu thay đổi
                </button>
                <a href="{{ route('profile.show') }}"
                   class="border border-gray-300 text-gray-700 font-semibold px-6 py-2.5 rounded-full hover:bg-gray-50 transition-colors">
                    Hủy
                </a>
            </div>
        </form>
    </div>

    {{-- ========== FORM ĐỔI MẬT KHẨU ========== --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm mt-6">
        <div class="p-6 border-b border-gray-100 flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>
            <div>
                <h2 class="text-lg font-semibold text-gray-800">Đổi mật khẩu</h2>
                <p class="text-sm text-gray-500 mt-0.5">Mật khẩu mới cần ít nhất 8 ký tự</p>
            </div>
        </div>

        <form action="{{ route('profile.change-password') }}" method="POST" class="p-6">
            @csrf

            <div class="space-y-4">
                <div>
                    <label for="current_password" class="block text-sm font-medium text-gray-700 mb-1">
                        Mật khẩu hiện tại <span class="text-red-500">*</span>
                    </label>
                    <input type="password" id="current_password" name="current_password"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('current_password') border-red-500 @enderror">
                    @error('current_password')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="new_password" class="block text-sm font-medium text-gray-700 mb-1">
                        Mật khẩu mới <span class="text-red-500">*</span>
                    </label>
                    <input type="password" id="new_password" name="new_password"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('new_password') border-red-500 @enderror">
                    @error('new_password')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="new_password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">
                        Xác nhận mật khẩu mới <span class="text-red-500">*</span>
                    </label>
                    <input type="password" id="new_password_confirmation" name="new_password_confirmation"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                </div>
            </div>

            <div class="mt-6 pt-6 border-t border-gray-100">
                <button type="submit"
                        class="inline-flex items-center gap-2 bg-gray-800 hover:bg-gray-900 text-white font-semibold px-6 py-2.5 rounded-full transition-colors shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                    </svg>
                    Đổi mật khẩu
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ========== JAVASCRIPT ========== --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    /* ============================================
       AVATAR PREVIEW
       ============================================ */
    const avatarInput = document.getElementById('avatar');
    const avatarPreview = document.getElementById('avatar-preview');

    if (avatarInput && avatarPreview) {
        avatarInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (!file) return;

            if (file.size > 5 * 1024 * 1024) {
                alert('Ảnh đại diện không được vượt quá 5MB.\nẢnh của bạn: '
                    + (file.size / 1024 / 1024).toFixed(2) + 'MB');
                avatarInput.value = '';
                return;
            }

            const allowed = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
            if (!allowed.includes(file.type)) {
                alert('Chỉ chấp nhận ảnh JPG, PNG, WEBP.');
                avatarInput.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = function (ev) { avatarPreview.src = ev.target.result; };
            reader.readAsDataURL(file);
        });
    }

    /* ============================================
       COVER IMAGE PREVIEW
       ============================================ */
    const coverInput = document.getElementById('cover_image');

    if (coverInput) {
        coverInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (!file) return;

            if (file.size > 10 * 1024 * 1024) {
                alert('Ảnh bìa không được vượt quá 10MB.\nẢnh của bạn: '
                    + (file.size / 1024 / 1024).toFixed(2) + 'MB');
                coverInput.value = '';
                return;
            }

            const allowed = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
            if (!allowed.includes(file.type)) {
                alert('Chỉ chấp nhận ảnh JPG, PNG, WEBP.');
                coverInput.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = function (ev) {
                const wrapper = document.getElementById('cover-preview-wrapper');
                const placeholder = document.getElementById('cover-preview-placeholder');

                let img = document.getElementById('cover-preview');

                if (!img) {
                    if (placeholder) placeholder.remove();
                    wrapper.classList.remove(
                        'bg-gradient-to-r',
                        'from-orange-500',
                        'via-orange-400',
                        'to-amber-400'
                    );

                    img = document.createElement('img');
                    img.id = 'cover-preview';
                    img.className = 'w-full h-full object-cover';
                    wrapper.appendChild(img);
                }

                img.src = ev.target.result;
            };
            reader.readAsDataURL(file);
        });
    }

    /* ============================================
       LOADING STATE KHI SUBMIT
       ============================================ */
    const form = document.getElementById('profile-form');
    if (form) {
        form.addEventListener('submit', function () {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = `
                    <span class="flex items-center justify-center gap-2">
                        <svg class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Đang lưu...
                    </span>
                `;
            }
        });
    }
});

/* ============================================
   XÓA ẢNH BÌA
   ============================================ */
function removeCover() {
    if (!confirm('Bạn có chắc muốn xóa ảnh bìa hiện tại?')) return;

    const form = document.getElementById('profile-form');
    let input = document.getElementById('remove_cover_input');

    if (!input) {
        input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'remove_cover';
        input.value = '1';
        input.id = 'remove_cover_input';
        form.appendChild(input);
    }

    form.submit();
}
</script>
@endsection