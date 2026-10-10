<?php

namespace App\Providers;

use App\Models\Message;
use App\Models\Order;
use App\Models\Review;
use App\Models\SellerOrder;
use App\Models\WalletTransaction;
use App\Observers\MessageObserver;
use App\Observers\OrderObserver;
use App\Observers\ReviewObserver;
use App\Observers\SellerOrderObserver;
use App\Observers\WalletTransactionObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // ==================== NOTIFICATION OBSERVERS ====================
        Order::observe(OrderObserver::class);
        SellerOrder::observe(SellerOrderObserver::class);
        WalletTransaction::observe(WalletTransactionObserver::class);
        Review::observe(ReviewObserver::class);
        Message::observe(MessageObserver::class);
    }
}