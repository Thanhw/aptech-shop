<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'category_id', 'title', 'slug', 'description',
        'price', 'rent_price_per_day', 'listing_type', 'condition',
        'status', 'views', 'is_boosted', 'boosted_until',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'rent_price_per_day' => 'decimal:2',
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

    // Đang được ưu tiên hiển thị lên đầu (nhờ seller có VIP boost tin này)
    public function isCurrentlyBoosted(): bool
    {
        return $this->is_boosted && $this->boosted_until && $this->boosted_until->isFuture();
    }

    // Scope dùng khi query danh sách: tin boost lên trước, rồi mới tới tin mới nhất
    public function scopeOrderedForListing($query)
    {
        return $query->orderByDesc('is_boosted')->orderByDesc('created_at');
    }
}
