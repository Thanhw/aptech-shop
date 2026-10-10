<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'username',
        'full_name',           // ← THÊM
        'email',
        'password',
        'phone',
        'gender',              // ← THÊM
        'date_of_birth',       // ← THÊM
        'avatar',
        'cover_image',
        'address',             // ← THÊM
        'role',
        'status',
        'email_verified_at',
        'phone_verified_at',
        'last_login_at',
        'remember_token',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'phone_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'date_of_birth' => 'date',  // ← ĐÃ CÓ
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // ==================== RELATIONSHIPS ====================

    public function addresses(): HasMany
    {
        return $this->hasMany(UserAddress::class);
    }

    public function sellerProfile(): HasOne
    {
        return $this->hasOne(SellerProfile::class);
    }

    public function bankAccounts(): HasMany
    {
        return $this->hasMany(UserBankAccount::class);
    }

    public function store(): HasOne
    {
        return $this->hasOne(Store::class);
    }

    public function wallet(): HasOne
    {
        return $this->hasOne(Wallet::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'seller_id');
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'buyer_id');
    }

    public function sellerOrders(): HasMany
    {
        return $this->hasMany(SellerOrder::class, 'seller_id');
    }

    public function reviewsWritten(): HasMany
    {
        return $this->hasMany(Review::class, 'user_id');
    }

    public function reviewsReceived(): HasMany
    {
        return $this->hasMany(Review::class, 'seller_id');
    }

    public function conversationsAsBuyer(): HasMany
    {
        return $this->hasMany(Conversation::class, 'buyer_id');
    }

    public function conversationsAsSeller(): HasMany
    {
        return $this->hasMany(Conversation::class, 'seller_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function reportsFiled(): HasMany
    {
        return $this->hasMany(Report::class, 'reporter_id');
    }

    public function reportsAgainst(): HasMany
    {
        return $this->hasMany(Report::class, 'reported_user_id');
    }

    public function reportsHandled(): HasMany
    {
        return $this->hasMany(Report::class, 'handled_by');
    }

    public function vipSubscriptions(): HasMany
    {
        return $this->hasMany(UserVip::class);
    }

    public function productPromotions(): HasMany
    {
        return $this->hasMany(ProductPromotion::class);
    }

    public function promotionUsages(): HasMany
    {
        return $this->hasMany(PromotionUsage::class);
    }

    public function orderStatusChanges(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class, 'changed_by');
    }

    // ==================== NEW RELATIONSHIPS (từ migrations mới) ====================

    public function storeFollows(): HasMany
    {
        return $this->hasMany(StoreFollow::class);
    }

    public function followedStores(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Store::class, 'store_follows')->withTimestamps();
    }

    public function couponUsages(): HasMany
    {
        return $this->hasMany(CouponUsage::class);
    }

    public function searchHistories(): HasMany
    {
        return $this->hasMany(SearchHistory::class);
    }

    public function notificationSetting(): HasOne
    {
        return $this->hasOne(NotificationSetting::class);
    }

    public function refundsHandled(): HasMany
    {
        return $this->hasMany(Refund::class, 'handled_by');
    }

    public function refundsRequested(): HasMany
    {
        return $this->hasMany(Refund::class, 'user_id');
    }

    public function disputesReported(): HasMany
    {
        return $this->hasMany(Dispute::class, 'reporter_id');
    }

    public function disputesResolved(): HasMany
    {
        return $this->hasMany(Dispute::class, 'resolved_by');
    }

    // ==================== HELPER METHODS ====================

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isModerator(): bool
    {
        return $this->role === 'moderator';
    }

    public function isSeller(): bool
    {
        return $this->sellerProfile && $this->sellerProfile->seller_status === 'active';
    }

    public function hasActiveVip(): bool
    {
        return $this->vipSubscriptions()
            ->where('status', 'active')
            ->where('end_date', '>', now())
            ->exists();
    }

    // ==================== ACCESSORS ====================

    /**
     * Get display name
     */
    public function getDisplayNameAttribute()
    {
        return $this->full_name ?? $this->username ?? $this->email;
    }

    /**
     * Get avatar URL
     */
    public function getAvatarUrlAttribute()
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }

        return 'https://ui-avatars.com/api/?name=' . urlencode($this->display_name) . '&background=random';
    }

    /**
     * Get cover image URL — fallback về gradient nếu không có
     */
    public function getCoverImageUrlAttribute(): ?string
    {
        if ($this->cover_image) {
            return asset('storage/' . $this->cover_image);
        }
        return null;   // Blade sẽ tự dùng gradient
    }

    /**
     * Get gender label
     */
    public function getGenderLabelAttribute()
    {
        return [
            'male' => 'Nam',
            'female' => 'Nữ',
            'other' => 'Khác',
        ][$this->gender] ?? null;
    }

    public function getRoleLabelAttribute()
    {
        return [
            'admin' => 'Quản trị viên',
            'moderator' => 'Kiểm duyệt viên',
            'user' => 'Người dùng',
        ][$this->role] ?? $this->role;
    }

    // ==================== JWT METHODS ====================

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [
            'role' => $this->role,
            'username' => $this->username,
        ];
    }
}
