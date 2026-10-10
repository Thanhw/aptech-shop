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
        'video_url',       // ← CHỈ 1 LẦN
        'weight',          // ← CHỈ 1 LẦN
        'dimensions',      // ← CHỈ 1 LẦN
        'warranty_info',   // ← CHỈ 1 LẦN
        'moderator_id',
        'moderated_at',
        'moderation_note',
    ];

    protected $casts = [
        'price' => 'float',
        'original_price' => 'float',
        'weight' => 'float',           // ← CHỈ 1 LẦN, dùng float
        'is_boosted' => 'boolean',
        'boosted_until' => 'datetime',
        'published_at' => 'datetime',
        'expires_at' => 'datetime',
        'moderated_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->title) . '-' . time();
            }
        });
    }

    // ==================== SCOPES ====================

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeBoosted($query)
    {
        return $query->where('is_boosted', true)
            ->where('boosted_until', '>', now());
    }

    public function scopeInProvince($query, $province)
    {
        if ($province) {
            return $query->where('location_province', $province);
        }
        return $query;
    }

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

    public function scopeVipFirst($query)
    {
        return $query->orderByRaw("CASE WHEN EXISTS (
            SELECT 1 FROM user_vips 
            WHERE user_vips.user_id = products.seller_id 
            AND user_vips.status = 'active' 
            AND user_vips.end_date > NOW()
        ) THEN 0 ELSE 1 END");
    }

    // ==================== ACCESSORS ====================

    public function getFormattedPriceAttribute()
    {
        return number_format($this->price, 0, ',', '.') . 'đ';
    }

    public function getFormattedOriginalPriceAttribute()
    {
        if ($this->original_price) {
            return number_format($this->original_price, 0, ',', '.') . 'đ';
        }
        return null;
    }

    public function getIsCurrentlyBoostedAttribute()
    {
        return $this->is_boosted && $this->boosted_until && $this->boosted_until->isFuture();
    }

    public function getPrimaryImageAttribute()
    {
        return $this->images()
            ->orderByDesc('is_primary')
            ->orderBy('sort_order')
            ->first();
    }

    public function getDisplayLocationAttribute()
    {
        return $this->location_district
            ?? $this->location_province
            ?? ($this->category->name ?? 'Chưa phân loại');
    }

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

    // ==================== RELATIONSHIPS ====================

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function moderator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'moderator_id');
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

        // ==================== REVIEW METHODS ====================

    /**
     * Kiểm tra user đã mua sản phẩm chưa (để cho phép đánh giá)
     */
    public function canBeReviewedBy($userId): bool
    {
        if (!$userId) {
            return false;
        }

        // Không cho seller tự đánh giá sản phẩm của mình
        if ($this->seller_id === $userId) {
            return false;
        }

        // Kiểm tra có order item nào đã hoàn thành và chưa đánh giá
        return \App\Models\OrderItem::whereHas('sellerOrder.order', function ($q) use ($userId) {
            $q->where('buyer_id', $userId)
                ->where('status', 'completed');
        })
            ->where('product_id', $this->id)
            ->whereDoesntHave('review')
            ->exists();
    }

    /**
     * Lấy order item có thể đánh giá (chưa được đánh giá)
     */
    public function getReviewableOrderItem($userId)
    {
        return \App\Models\OrderItem::whereHas('sellerOrder.order', function ($q) use ($userId) {
            $q->where('buyer_id', $userId)
                ->where('status', 'completed');
        })
            ->where('product_id', $this->id)
            ->whereDoesntHave('review')
            ->first();
    }

    /**
     * Lấy đánh giá đã publish
     */
    public function publishedReviews()
    {
        return $this->reviews()->where('status', 'published');
    }

    /**
     * Đếm số đánh giá đã publish
     */
    public function getPublishedReviewsCountAttribute()
    {
        return $this->publishedReviews()->count();
    }

    /**
     * Điểm đánh giá trung bình (đã publish)
     */
    public function getAverageRatingAttribute()
    {
        return round($this->publishedReviews()->avg('rating') ?? 0, 1);
    }

    // ==================== BADGE ACCESSORS ====================

    /**
     * Badge ưu tiên (bên phải) - theo thứ tự: Promotion > VIP > HOT
     */
    public function getPriorityBadgeAttribute()
    {
        // 1. Kiểm tra Promotion active
        $promotion = $this->promotions()
            ->where('status', 'active')
            ->where('start_at', '<=', now())
            ->where('end_at', '>=', now())
            ->first();

        if ($promotion) {
            return match ($promotion->promotion_type) {
                'highlight' => ['label' => 'ĐẶC BIỆT', 'color' => 'bg-red-500'],
                'featured' => ['label' => 'NỔI BẬT', 'color' => 'bg-yellow-500'],
                'boost' => ['label' => 'ƯU TIÊN', 'color' => 'bg-orange-500'],
                default => null,
            };
        }

        // 2. Kiểm tra Seller có VIP active
        if ($this->seller && $this->seller->hasActiveVip()) {
            return ['label' => 'VIP', 'color' => 'bg-purple-500'];
        }

        // 3. Sản phẩm HOT (views >= 100)
        if ($this->views >= 100) {
            return ['label' => 'HOT', 'color' => 'bg-red-500'];
        }

        return null;
    }

    /**
     * Badge tình trạng (bên trái)
     */
    public function getConditionBadgeAttribute()
    {
        return match ($this->condition_type) {
            'new' => ['label' => 'MỚI', 'color' => 'bg-green-600'],
            'like_new' => ['label' => 'NHƯ MỚI', 'color' => 'bg-blue-600'],
            'used_good' => ['label' => 'TỐT', 'color' => 'bg-yellow-600'],
            'used_fair' => ['label' => 'KHÁ', 'color' => 'bg-orange-600'],
            default => null,
        };
    }
}
