<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with(['sellerProfile', 'wallet', 'store'])
            ->withCount(['products', 'orders']);

        // Tìm kiếm
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Lọc theo role
        if ($request->has('role') && $request->role) {
            $query->where('role', $request->role);
        }

        // Lọc theo status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $users = $query->latest()->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:100|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:30',
            'role' => 'required|in:user,admin,moderator',
            'status' => 'required|in:active,suspended,banned,pending',
        ]);

        User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'role' => $request->role,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Tạo người dùng thành công!');
    }

    public function show(User $user)
    {
        $user->load([
            'addresses',
            'sellerProfile',
            'bankAccounts',
            'wallet',
            'store',
            'products' => function ($query) {
                $query->latest()->take(10);
            },
            'orders' => function ($query) {
                $query->latest()->take(10);
            },
            'sellerOrders' => function ($query) {
                $query->latest()->take(10);
            },
            'reviewsWritten' => function ($query) {
                $query->latest()->take(10);
            },
            'reviewsReceived' => function ($query) {
                $query->latest()->take(10);
            },
            'reportsFiled' => function ($query) {
                $query->latest()->take(10);
            },
            'vipSubscriptions' => function ($query) {
                $query->latest()->take(5);
            },
        ]);

        return view('admin.users.show', compact('user'));
    }
    
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'username' => 'required|string|max:100|unique:users,username,' . $user->id,
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:30',
            'role' => 'required|in:user,admin,moderator',
            'status' => 'required|in:active,suspended,banned,pending',
        ]);

        $user->update($request->only(['username', 'email', 'phone', 'role', 'status']));

        return redirect()->route('admin.users.index')
            ->with('success', 'Cập nhật người dùng thành công!');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Xóa người dùng thành công!');
    }

    public function suspend(User $user)
    {
        $user->update(['status' => 'suspended']);

        return back()->with('success', 'Đã tạm khóa tài khoản!');
    }

    public function activate(User $user)
    {
        $user->update(['status' => 'active']);

        return back()->with('success', 'Đã kích hoạt tài khoản!');
    }

    public function ban(User $user)
    {
        $user->update(['status' => 'banned']);

        return back()->with('success', 'Đã khóa tài khoản!');
    }
}
