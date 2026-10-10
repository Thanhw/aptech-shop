<?php

namespace App\Observers;

use App\Models\WalletTransaction;
use App\Services\NotificationService;

class WalletTransactionObserver
{
    public function created(WalletTransaction $transaction): void
    {
        // Chỉ notify khi transaction đã completed
        if ($transaction->status !== 'completed') {
            return;
        }

        $wallet = $transaction->wallet;
        if (! $wallet) {
            return;
        }

        $userId = $wallet->user_id;
        $amount = number_format($transaction->amount, 0, ',', '.');

        [$title, $content] = match ($transaction->type) {
            'deposit'    => [
                "Nạp tiền thành công",
                "Bạn đã nạp +{$amount}đ vào ví.",
            ],
            'withdrawal', 'withdraw' => [
                "Rút tiền thành công",
                "Bạn đã rút -{$amount}đ khỏi ví.",
            ],
            'payment'    => [
                "Thanh toán đơn hàng",
                "Bạn đã thanh toán -{$amount}đ.",
            ],
            'refund'     => [
                "Hoàn tiền thành công",
                "Bạn được hoàn +{$amount}đ vào ví.",
            ],
            'commission' => [
                "Nhận hoa hồng",
                "Bạn nhận +{$amount}đ tiền hoa hồng.",
            ],
            'bonus'      => [
                "Nhận tiền thưởng",
                "Bạn nhận +{$amount}đ tiền thưởng.",
            ],
            'adjustment' => [
                "Điều chỉnh số dư",
                "Ví của bạn được điều chỉnh {$amount}đ.",
            ],
            default      => [null, null],
        };

        if (! $title) {
            return;
        }

        NotificationService::send(
            userId: $userId,
            type: 'payment',
            title: $title,
            content: $content,
            data: [
                'url'            => "/wallet",
                'transaction_id' => $transaction->id,
                'amount'         => $transaction->amount,
            ]
        );
    }
}