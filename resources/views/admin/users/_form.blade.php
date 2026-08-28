<label>Họ tên</label>
<input type="text" name="name" required value="{{ old('name', $user->name ?? '') }}">

<label>Email</label>
<input type="email" name="email" required value="{{ old('email', $user->email ?? '') }}">

<label>Mật khẩu {{ $user ? '(để trống nếu không đổi)' : '' }}</label>
<input type="password" name="password" {{ $user ? '' : 'required' }}>

<label>Vai trò</label>
<select name="role" required>
    <option value="user" @selected(old('role', $user->role ?? 'user') === 'user')>User</option>
    <option value="admin" @selected(old('role', $user->role ?? '') === 'admin')>Admin</option>
</select>

<label>Số điện thoại</label>
<input type="text" name="phone" value="{{ old('phone', $user->phone ?? '') }}">

<label>Địa chỉ</label>
<input type="text" name="address" value="{{ old('address', $user->address ?? '') }}">

@if($user)
    <label>
        <input type="checkbox" name="is_vip" value="1" style="width:auto;" @checked(old('is_vip', $user->is_vip ?? false))>
        Tài khoản VIP
    </label>
@endif