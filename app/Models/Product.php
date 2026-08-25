<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'category_id', 'title', 'slug', 'description',
        'price', 'discount_percent', 'rent_price_per_day', 'listing_type', 'condition', 'city',
        'status', 'views', 'is_boosted', 'boosted_until',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'rent_price_per_day' => 'decimal:2',
            'discount_percent' => 'integer',
            'is_boosted' => 'boolean',
            'boosted_until' => 'datetime',
        ];
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function canBeSold(): bool
    {
        return in_array($this->listing_type, ['sale', 'both']);
    }

    public function canBeRented(): bool
    {
        return in_array($this->listing_type, ['rent', 'both']);
    }

    public function isCurrentlyBoosted(): bool
    {
        return $this->is_boosted && $this->boosted_until && $this->boosted_until->isFuture();
    }

    public function hasDiscount(): bool
    {
        return $this->listing_type === 'sale' && $this->discount_percent && $this->discount_percent > 0;
    }

    public function getFinalPriceAttribute(): ?float
    {
        if (!$this->price) {
            return null;
        }
        if ($this->hasDiscount()) {
            return round((float) $this->price * (100 - $this->discount_percent) / 100);
        }
        return (float) $this->price;
    }

    public function getConditionLabelAttribute(): string
    {
        $map = [
            'new'        => 'Mới',
            'like_new'   => 'Như mới',
            'used_good'  => 'Đã dùng - còn tốt',
            'used_fair'  => 'Đã dùng - bình thường',
            'used_worn'  => 'Đã dùng - cũ nhiều',
        ];

        $raw = $this->condition;
        if (!$raw) {
            return '—';
        }

        return $map[$raw] ?? ucfirst(str_replace('_', ' ', $raw));
    }

    public function getStatusLabelAttribute(): string
    {
        return [
            'active'  => 'Đang hiển thị',
            'pending' => 'Chờ duyệt',
            'sold'    => 'Đã bán',
            'hidden'  => 'Đã ẩn',
        ][$this->status] ?? $this->status;
    }

    /**
     * Màu gradient placeholder khi sản phẩm chưa có ảnh thật (demo).
     * Cố định theo id, không đổi mỗi lần load lại trang.
     */
    public function getPlaceholderGradientAttribute(): string
    {
        $gradients = [
            'from-blue-400 to-indigo-500',
            'from-pink-400 to-rose-500',
            'from-emerald-400 to-teal-500',
            'from-amber-400 to-orange-500',
            'from-purple-400 to-fuchsia-500',
            'from-cyan-400 to-blue-500',
            'from-lime-400 to-green-500',
            'from-red-400 to-pink-500',
        ];

        return $gradients[$this->id % count($gradients)];
    }

    public function scopeOrderedForListing($query)
    {
        return $query->orderByDesc('is_boosted')->orderByDesc('created_at');
    }
}