<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SellerProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'shop_name',
        'bio',
        'avatar',
        'rating_avg',
        'rating_count',
        'total_sales',
        'seller_status',
        'verified_at',
    ];

    protected $casts = [
        'rating_avg' => 'float',           // ← Đổi từ decimal:2 thành float
        'rating_count' => 'integer',
        'total_sales' => 'integer',
        'verified_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'seller_id', 'user_id');
    }

    public function sellerOrders(): HasMany
    {
        return $this->hasMany(SellerOrder::class, 'seller_id', 'user_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'seller_id', 'user_id');
    }

    /**
     * Check if seller is active
     */
    public function getIsActiveAttribute()
    {
        return $this->seller_status === 'active';
    }

    /**
     * Get formatted rating
     */
    public function getFormattedRatingAttribute()
    {
        return number_format($this->rating_avg ?? 0, 1);
    }
}