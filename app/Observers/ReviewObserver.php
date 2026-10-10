<?php

namespace App\Observers;

use App\Models\Review;
use App\Services\NotificationService;

class ReviewObserver
{
    public function created(Review $review): void
    {
        // Chỉ notify khi review đã published
        if ($review->status !== 'published') {
            return;
        }

        $product  = $review->product;
        $reviewer = $review->user;

        if (! $product || ! $reviewer) {
            return;
        }

        $rating = $review->rating;
        $stars  = str_repeat('⭐', $rating);

        NotificationService::send(
            userId: $review->seller_id,
            type: 'order',
            title: "Sản phẩm của bạn có đánh giá mới",
            content: "{$reviewer->username} đã đánh giá {$rating} sao cho \"{$product->title}\"",
            data: [
                'url'        => "/products/{$product->id}#reviews",
                'product_id' => $product->id,
                'review_id'  => $review->id,
                'rating'     => $rating,
            ]
        );
    }

    /**
     * Khi review được publish (từ pending → published)
     */
    public function updated(Review $review): void
    {
        if (! $review->wasChanged('status')) {
            return;
        }

        if ($review->status === 'published' && $review->getOriginal('status') !== 'published') {
            $this->created($review);
        }
    }
}