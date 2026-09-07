<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\UserBankAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserBankAccountController extends Controller
{
    public function index()
    {
        $bankAccounts = UserBankAccount::where('user_id', Auth::id())
            ->orderBy('is_default', 'desc')
            ->get();

        return view('bank-accounts.index', compact('bankAccounts'));
    }

    public function create()
    {
        return view('bank-accounts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'bank_name' => 'required|string|max:255',
            'account_holder' => 'required|string|max:255',
            'account_number' => 'required|string|max:100',
            'branch_name' => 'nullable|string|max:255',
            'is_default' => 'boolean',
        ]);

        if ($request->is_default) {
            UserBankAccount::where('user_id', Auth::id())
                ->update(['is_default' => false]);
        }

        UserBankAccount::create([
            'user_id' => Auth::id(),
            'bank_name' => $request->bank_name,
            'account_holder' => $request->account_holder,
            'account_number' => $request->account_number,
            'branch_name' => $request->branch_name,
            'is_default' => $request->is_default ?? false,
            'status' => 'active',
        ]);

        return redirect()->route('bank-accounts.index')
            ->with('success', 'Thêm tài khoản ngân hàng thành công!');
    }

    public function edit(UserBankAccount $bankAccount)
    {
        $this->authorize('update', $bankAccount);
        return view('bank-accounts.edit', compact('bankAccount'));
    }

    public function update(Request $request, UserBankAccount $bankAccount)
    {
        $this->authorize('update', $bankAccount);

        $request->validate([
            'bank_name' => 'required|string|max:255',
            'account_holder' => 'required|string|max:255',
            'account_number' => 'required|string|max:100',
            'branch_name' => 'nullable|string|max:255',
            'is_default' => 'boolean',
            'status' => 'required|in:active,inactive',
        ]);

        if ($request->is_default) {
            UserBankAccount::where('user_id', Auth::id())
                ->update(['is_default' => false]);
        }

        $bankAccount->update([
            'bank_name' => $request->bank_name,
            'account_holder' => $request->account_holder,
            'account_number' => $request->account_number,
            'branch_name' => $request->branch_name,
            'is_default' => $request->is_default ?? false,
            'status' => $request->status,
        ]);

        return redirect()->route('bank-accounts.index')
            ->with('success', 'Cập nhật tài khoản ngân hàng thành công!');
    }

    public function destroy(UserBankAccount $bankAccount)
    {
        $this->authorize('delete', $bankAccount);
        $bankAccount->delete();

        return back()->with('success', 'Xóa tài khoản ngân hàng thành công!');
    }

    public function setDefault(UserBankAccount $bankAccount)
    {
        $this->authorize('update', $bankAccount);

        UserBankAccount::where('user_id', Auth::id())
            ->update(['is_default' => false]);

        $bankAccount->update(['is_default' => true]);

        return back()->with('success', 'Đã đặt làm tài khoản mặc định!');
    }
}