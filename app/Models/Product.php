<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'seller_id',
        'store_id',
        'category_id',
        'title',
        'slug',
        'description',
        'price',
        'original_price',
        'condition_type',
        'listing_type',
        'quantity',
        'location_province',
        'location_district',
        'location_ward',
        'status',
        'views',
        'is_boosted',
        'boosted_until',
        'published_at',
        'expires_at',
    ];

    protected $casts = [
        'price' => 'float',           // ← Đổi từ decimal:2 thành float
        'original_price' => 'float',  // ← Đổi từ decimal:2 thành float
        'is_boosted' => 'boolean',
        'boosted_until' => 'datetime',
        'published_at' => 'datetime',
        'expires_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        // Tự động tạo slug khi tạo mới
        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->title) . '-' . time();
            }
        });
    }

    /**
     * Scope: Chỉ lấy sản phẩm đang active
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope: Sản phẩm đang boost
     */
    public function scopeBoosted($query)
    {
        return $query->where('is_boosted', true)
            ->where('boosted_until', '>', now());
    }

    /**
     * Scope: Lọc theo tỉnh/thành
     */
    public function scopeInProvince($query, $province)
    {
        if ($province) {
            return $query->where('location_province', $province);
        }
        return $query;
    }

    /**
     * Scope: Tìm kiếm theo keyword
     */

    public function scopeBoostedFirst($query)
    {
        return $query->orderByRaw('CASE WHEN is_boosted = 1 AND boosted_until > NOW() THEN 0 ELSE 1 END')
            ->orderByDesc('is_boosted')
            ->orderByDesc('boosted_until');
    }

    public function scopeSearch($query, $keyword)
    {
        if ($keyword) {
            return $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', '%' . $keyword . '%')
                    ->orWhere('description', 'like', '%' . $keyword . '%');
            });
        }
        return $query;
    }

    /**
     * Get formatted price
     */
    public function getFormattedPriceAttribute()
    {
        return number_format($this->price, 0, ',', '.') . 'đ';
    }

    /**
     * Get formatted original price
     */
    public function getFormattedOriginalPriceAttribute()
    {
        if ($this->original_price) {
            return number_format($this->original_price, 0, ',', '.') . 'đ';
        }
        return null;
    }

    /**
     * Check if product is currently boosted
     */
    public function getIsCurrentlyBoostedAttribute()
    {
        return $this->is_boosted && $this->boosted_until && $this->boosted_until->isFuture();
    }

    /**
     * Get primary image
     */
    public function getPrimaryImageAttribute()
    {
        return $this->images()
            ->orderByDesc('is_primary')
            ->orderBy('sort_order')
            ->first();
    }

    /**
     * Get display location
     */
    public function getDisplayLocationAttribute()
    {
        return $this->location_district
            ?? $this->location_province
            ?? ($this->category->name ?? 'Chưa phân loại');
    }

    /**
     * Relationships
     */
    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'product_tags');
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function promotions(): HasMany
    {
        return $this->hasMany(ProductPromotion::class);
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    /**
     * Get condition label
     */
    public function getConditionLabelAttribute()
    {
        $labels = [
            'new' => 'Mới',
            'like_new' => 'Như mới',
            'used_good' => 'Đã dùng - Tốt',
            'used_fair' => 'Đã dùng - Khá',
        ];

        return $labels[$this->condition_type] ?? $this->condition_type;
    }

    public function scopeVipFirst($query)
    {
        return $query->orderByRaw('CASE WHEN EXISTS (
        SELECT 1 FROM user_vips 
        WHERE user_vips.user_id = products.seller_id 
        AND user_vips.status = "active" 
        AND user_vips.end_date > NOW()
    ) THEN 0 ELSE 1 END');
    }
}
