<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VipPackage extends Model
{
    protected $fillable = [
        'user_id', 'name', 'price', 'duration_days',
        'started_at', 'expires_at', 'status',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'started_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active' && $this->expires_at->isFuture();
    }
}
