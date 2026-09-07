<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SellerWalletController extends Controller
{
    /**
     * Xử lý các giao dịch đã hết thời gian chờ
     */
    private function processPendingTransactions()
    {
        $pendingTransactions = session('wallet_pending_transactions', []);

        if (empty($pendingTransactions)) {
            return;
        }

        $now = now()->timestamp;

        $available = session('wallet_available', 12450000);
        $withdrawn = session('wallet_withdrawn', 68000000);

        $remaining = [];

        foreach ($pendingTransactions as $transaction) {

            /*
            |--------------------------------------------------------------------------
            | Chưa đủ thời gian -> tiếp tục chờ
            |--------------------------------------------------------------------------
            */

            if ($now < $transaction['complete_at']) {
                $remaining[] = $transaction;
                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | ĐÃ ĐỦ THỜI GIAN -> HOÀN TẤT
            |--------------------------------------------------------------------------
            */

            if ($transaction['type'] === 'deposit') {

                // Nạp tiền -> cộng vào số dư
                $available += $transaction['amount'];
            }

            if ($transaction['type'] === 'withdraw') {

                // Rút tiền -> cộng vào tổng tiền đã rút
                $withdrawn += $transaction['amount'];
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Lưu lại
        |--------------------------------------------------------------------------
        */

        session([
            'wallet_pending_transactions' => $remaining,
            'wallet_available' => $available,
            'wallet_withdrawn' => $withdrawn,
        ]);
    }


    /**
     * Trang Ví thanh toán
     */
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | Kiểm tra giao dịch nào đã đủ 1 phút
        |--------------------------------------------------------------------------
        */

        $this->processPendingTransactions();


        /*
        |--------------------------------------------------------------------------
        | Số dư ví
        |--------------------------------------------------------------------------
        */

        $available = session('wallet_available', 12450000);

        $withdrawn = session('wallet_withdrawn', 68000000);


        /*
        |--------------------------------------------------------------------------
        | Lấy giao dịch đang chờ
        |--------------------------------------------------------------------------
        */

        $pendingTransactions = session(
            'wallet_pending_transactions',
            []
        );


        /*
        |--------------------------------------------------------------------------
        | Tính tổng tiền đang chờ
        |--------------------------------------------------------------------------
        */

        $pending = 3200000;

        foreach ($pendingTransactions as $transaction) {
            $pending += $transaction['amount'];
        }


        $wallet = [
            'available' => $available,
            'pending' => $pending,
            'withdrawn' => $withdrawn,
        ];


        /*
        |--------------------------------------------------------------------------
        | Lịch sử giao dịch
        |--------------------------------------------------------------------------
        */

        $transactions = session(
            'wallet_transactions',
            [
                [
                    'type' => 'income',
                    'label' => 'Thu tiền bán "iPhone 13 Pro Max 256GB"',
                    'amount' => 15500000,
                    'date' => '24/08/2026',
                    'status' => 'completed',
                ],

                [
                    'type' => 'fee',
                    'label' => 'Phí nền tảng (5%)',
                    'amount' => -775000,
                    'date' => '24/08/2026',
                    'status' => 'completed',
                ],

                [
                    'type' => 'withdraw',
                    'label' => 'Rút tiền về Vietcombank •••• 4821',
                    'amount' => -5000000,
                    'date' => '22/08/2026',
                    'status' => 'completed',
                ],
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | Đưa giao dịch đang chờ lên đầu
        |--------------------------------------------------------------------------
        */

        foreach (array_reverse($pendingTransactions) as $transaction) {

            if ($transaction['type'] === 'deposit') {

                array_unshift($transactions, [
                    'type' => 'deposit',
                    'label' => 'Nạp tiền vào ví',
                    'amount' => $transaction['amount'],
                    'date' => $transaction['date'],
                    'status' => 'pending',
                ]);
            }


            if ($transaction['type'] === 'withdraw') {

                array_unshift($transactions, [
                    'type' => 'withdraw',
                    'label' => 'Rút tiền về Vietcombank •••• 4821',
                    'amount' => -$transaction['amount'],
                    'date' => $transaction['date'],
                    'status' => 'pending',
                ]);
            }
        }


        /*
        |--------------------------------------------------------------------------
        | Nếu có giao dịch vừa hoàn tất
        |--------------------------------------------------------------------------
        |
        | Xử lý trong lịch sử để chuyển pending -> completed
        |
        */

        $completedTransactions = session(
            'wallet_completed_transactions',
            []
        );

        foreach ($completedTransactions as $transaction) {

            array_unshift($transactions, [
                'type' => $transaction['type'],
                'label' => $transaction['label'],
                'amount' => $transaction['amount'],
                'date' => $transaction['date'],
                'status' => 'completed',
            ]);
        }

        // Xóa danh sách vừa xử lý
        session()->forget('wallet_completed_transactions');


        /*
        |--------------------------------------------------------------------------
        | Lưu lịch sử
        |--------------------------------------------------------------------------
        */

        session([
            'wallet_transactions' => $transactions
        ]);


        return view(
            'seller.wallet',
            compact(
                'wallet',
                'transactions'
            )
        );
    }


    /**
     * Nạp tiền
     */
    public function deposit(Request $request)
    {
        $data = $request->validate([
            'amount' => [
                'required',
                'numeric',
                'min:10000',
            ],
        ], [
            'amount.required' => 'Vui lòng nhập số tiền cần nạp.',
            'amount.numeric' => 'Số tiền không hợp lệ.',
            'amount.min' => 'Số tiền nạp tối thiểu là 10.000đ.',
        ]);


        $amount = (float) $data['amount'];


        /*
        |--------------------------------------------------------------------------
        | Lấy danh sách giao dịch đang chờ
        |--------------------------------------------------------------------------
        */

        $pendingTransactions = session(
            'wallet_pending_transactions',
            []
        );


        /*
        |--------------------------------------------------------------------------
        | Tạo giao dịch mới
        |--------------------------------------------------------------------------
        |
        | Demo: tự động hoàn tất sau 1 phút
        |
        */

        $pendingTransactions[] = [
            'id' => uniqid(),
            'type' => 'deposit',
            'amount' => $amount,
            'date' => now()->format('d/m/Y'),

            // 60 giây sau sẽ hoàn tất
            'complete_at' => now()->addMinute()->timestamp,
        ];


        session([
            'wallet_pending_transactions' => $pendingTransactions,
        ]);


        return redirect()
            ->route('seller.wallet')
            ->with(
                'wallet_success',
                'Yêu cầu nạp tiền đã được gửi và đang chờ xử lý.'
            );
    }


    /**
     * Rút tiền
     */
    public function withdraw(Request $request)
    {
        $data = $request->validate([
            'amount' => [
                'required',
                'numeric',
                'min:10000',
            ],
        ], [
            'amount.required' => 'Vui lòng nhập số tiền cần rút.',
            'amount.numeric' => 'Số tiền không hợp lệ.',
            'amount.min' => 'Số tiền rút tối thiểu là 10.000đ.',
        ]);


        $amount = (float) $data['amount'];


        /*
        |--------------------------------------------------------------------------
        | Lấy số dư hiện tại
        |--------------------------------------------------------------------------
        */

        $available = session(
            'wallet_available',
            12450000
        );


        if ($amount > $available) {

            return redirect()
                ->route('seller.wallet')
                ->with(
                    'wallet_error',
                    'Số dư khả dụng không đủ để rút.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Lấy giao dịch đang chờ
        |--------------------------------------------------------------------------
        */

        $pendingTransactions = session(
            'wallet_pending_transactions',
            []
        );


        /*
        |--------------------------------------------------------------------------
        | Tạo giao dịch rút tiền
        |--------------------------------------------------------------------------
        */

        $pendingTransactions[] = [
            'id' => uniqid(),
            'type' => 'withdraw',
            'amount' => $amount,
            'date' => now()->format('d/m/Y'),

            // 60 giây sau hoàn tất
            'complete_at' => now()->addMinute()->timestamp,
        ];


        session([
            'wallet_pending_transactions' => $pendingTransactions,
        ]);


        return redirect()
            ->route('seller.wallet')
            ->with(
                'wallet_success',
                'Yêu cầu rút tiền đã được gửi và đang chờ xử lý.'
            );
    }


    /**
     * Kiểm tra giao dịch tự động
     *
     * JavaScript trong wallet.blade.php
     * sẽ gọi hàm này mỗi 5 giây.
     */
    public function checkPending()
    {
        $before = session(
            'wallet_pending_transactions',
            []
        );


        /*
        |--------------------------------------------------------------------------
        | Xử lý giao dịch hết hạn
        |--------------------------------------------------------------------------
        */

        $this->processPendingTransactions();


        $after = session(
            'wallet_pending_transactions',
            []
        );


        /*
        |--------------------------------------------------------------------------
        | Nếu số giao dịch thay đổi
        |--------------------------------------------------------------------------
        */

        $changed = count($before) !== count($after);


        return response()->json([
            'success' => true,
            'changed' => $changed,
            'pending' => count($after),
        ]);
    }
}