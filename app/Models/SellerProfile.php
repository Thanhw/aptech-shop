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
        'response_rate',           // ← THÊM
        'response_time_minutes',   // ← THÊM
        'shipping_time_days',      // ← THÊM
    ];

    protected $casts = [
        'rating_avg' => 'float',           // ← Đổi từ decimal:2 thành float
        'rating_count' => 'integer',
        'total_sales' => 'integer',
        'verified_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'response_rate' => 'float',           // ← THÊM
        'response_time_minutes' => 'integer',  // ← THÊM
        'shipping_time_days' => 'integer',     // ← THÊM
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

    /**
     * Get seller status label
     */
    public function getSellerStatusLabelAttribute()
    {
        return [
            'pending' => 'Chờ duyệt',
            'active' => 'Đang hoạt động',
            'suspended' => 'Tạm khóa',
            'rejected' => 'Đã từ chối',
        ][$this->seller_status] ?? $this->seller_status;
    }

    /**
     * Get seller status color
     */
    public function getSellerStatusColorAttribute()
    {
        return [
            'pending' => 'bg-amber-100 text-amber-700',
            'active' => 'bg-green-100 text-green-700',
            'suspended' => 'bg-red-100 text-red-600',
            'rejected' => 'bg-gray-100 text-gray-500',
        ][$this->seller_status] ?? 'bg-gray-100 text-gray-500';
    }
}
