<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'buyer_id', 'seller_id', 'product_id', 'type',
        'status', 'total_amount', 'commission_fee',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'commission_fee' => 'decimal:2',
        ];
    }

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function rental()
    {
        return $this->hasOne(Rental::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function isRentOrder(): bool
    {
        return $this->type === 'rent';
    }

    public function getStatusLabelAttribute(): string
    {
        return [
            'pending'   => 'Chờ xử lý',
            'paid'      => 'Đã thanh toán',
            'shipping'  => 'Đang giao',
            'completed' => 'Hoàn tất',
            'cancelled' => 'Đã hủy',
        ][$this->status] ?? $this->status;
    }
}