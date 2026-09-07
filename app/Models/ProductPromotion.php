<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductPromotion extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'user_id',
        'promotion_type',
        'price',
        'start_at',
        'end_at',
        'status',
    ];

    protected $casts = [
        'price' => 'float',           // ← FIX: decimal:2 → float
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function usages(): HasMany
    {
        return $this->hasMany(PromotionUsage::class, 'promotion_id');
    }

    /**
     * Check if promotion is active
     */
    public function getIsActiveAttribute()
    {
        return $this->status === 'active' 
            && $this->start_at->isPast() 
            && $this->end_at->isFuture();
    }
}