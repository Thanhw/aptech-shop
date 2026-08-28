<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
        'avatar',
        'is_vip',
        'vip_expires_at',
        'vip_trial_used_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_vip'            => 'boolean',
            'vip_expires_at'    => 'datetime',
            'vip_trial_used_at' => 'datetime',
        ];
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function purchases()
    {
        return $this->hasMany(Order::class, 'buyer_id');
    }

    public function sales()
    {
        return $this->hasMany(Order::class, 'seller_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function vipPackages()
    {
        return $this->hasMany(VipPackage::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isSeller(): bool
    {
        return $this->role === 'seller';
    }

    /**
     * Kiểm tra VIP còn hiệu lực hay không
     */
    public function hasActiveVip(): bool
    {
        if (
            !$this->is_vip ||
            !$this->vip_expires_at ||
            $this->vip_expires_at->isPast()
        ) {
            // VIP đã hết hạn
            if (
                $this->is_vip &&
                $this->vip_expires_at &&
                $this->vip_expires_at->isPast()
            ) {
                $this->is_vip = false;
                $this->save();
            }

            return false;
        }

        return true;
    }

    // ===== JWT required methods =====

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [
            'role' => $this->role,
        ];
    }
}