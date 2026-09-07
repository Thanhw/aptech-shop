<?php

namespace App\Jobs;

use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;

class CompleteWalletTransaction implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int $transactionId
    ) {
    }

    public function handle(): void
    {
        DB::transaction(function () {

            $transaction = WalletTransaction::lockForUpdate()
                ->find($this->transactionId);

            if (!$transaction) {
                return;
            }

            // Đã xử lý rồi thì không làm lại
            if ($transaction->status !== 'pending') {
                return;
            }

            $user = User::lockForUpdate()
                ->find($transaction->user_id);

            if (!$user) {
                return;
            }

            if ($transaction->type === 'deposit') {

                // Nạp tiền -> cộng vào ví
                $user->wallet_balance += $transaction->amount;

            } elseif ($transaction->type === 'withdraw') {

                // Rút tiền -> cộng vào tổng tiền đã rút
                $user->total_withdrawn += $transaction->amount;
            }

            $user->save();

            $transaction->update([
                'status' => 'completed',
                'completed_at' => now(),
            ]);
        });
    }
}