<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    public function index()
    {
        $wallet = Wallet::with('transactions')
            ->where('user_id', Auth::id())
            ->first();

        if (!$wallet) {
            $wallet = Wallet::create([
                'user_id' => Auth::id(),
                'balance' => 0.00,
                'status' => 'active',
            ]);
        }

        $transactions = WalletTransaction::where('wallet_id', $wallet->id)
            ->latest()
            ->paginate(20);

        return view('wallet.index', compact('wallet', 'transactions'));
    }

    public function deposit(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:10000',
        ]);

        $wallet = Wallet::where('user_id', Auth::id())->firstOrFail();

        $balanceBefore = $wallet->balance;
        $balanceAfter = $balanceBefore + $request->amount;

        $wallet->update(['balance' => $balanceAfter]);

        WalletTransaction::create([
            'wallet_id' => $wallet->id,
            'type' => 'deposit',
            'amount' => $request->amount,
            'balance_before' => $balanceBefore,
            'balance_after' => $balanceAfter,
            'description' => 'Nạp tiền vào ví',
            'status' => 'completed',
        ]);

        return back()->with('success', 'Nạp tiền thành công!');
    }

    public function withdraw(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:10000',
            'bank_account_id' => 'required|exists:user_bank_accounts,id',
        ]);

        $wallet = Wallet::where('user_id', Auth::id())->firstOrFail();

        if ($wallet->balance < $request->amount) {
            return back()->with('error', 'Số dư ví không đủ!');
        }

        $balanceBefore = $wallet->balance;
        $balanceAfter = $balanceBefore - $request->amount;

        $wallet->update(['balance' => $balanceAfter]);

        WalletTransaction::create([
            'wallet_id' => $wallet->id,
            'type' => 'withdrawal',
            'amount' => $request->amount,
            'balance_before' => $balanceBefore,
            'balance_after' => $balanceAfter,
            'reference_type' => 'bank_account',
            'reference_id' => $request->bank_account_id,
            'description' => 'Rút tiền từ ví',
            'status' => 'completed',
        ]);

        return back()->with('success', 'Rút tiền thành công!');
    }
    
    public function showDeposit()
    {
        return view('wallet.deposit');
    }
}
