<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VipPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'duration_days',
        'boost_products_limit',
        'featured_products_limit',
        'status',
    ];

    protected $casts = [
        'price' => 'float',                    // ← FIX
        'duration_days' => 'integer',
        'boost_products_limit' => 'integer',
        'featured_products_limit' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function userVips(): HasMany
    {
        return $this->hasMany(UserVip::class);
    }

    /**
     * Get formatted price
     */
    public function getFormattedPriceAttribute()
    {
        return number_format($this->price ?? 0, 0, ',', '.') . 'đ';
    }

    /**
     * Check if package is active
     */
    public function getIsActiveAttribute()
    {
        return $this->status === 'active';
    }
}