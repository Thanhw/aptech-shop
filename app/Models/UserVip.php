<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserVip extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'vip_package_id',
        'start_date',
        'end_date',
        'status',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(VipPackage::class, 'vip_package_id');
    }

    /**
     * Check if VIP is active
     */
    public function getIsActiveAttribute()
    {
        return $this->status === 'active' 
            && $this->end_date 
            && $this->end_date->isFuture();
    }
}