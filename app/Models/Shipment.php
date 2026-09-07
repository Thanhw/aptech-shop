<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Shipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_order_id',
        'carrier',
        'tracking_number',
        'shipping_fee',
        'status',
        'shipped_at',
        'delivered_at',
    ];

    protected $casts = [
        'shipping_fee' => 'float',    // ← FIX
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function sellerOrder(): BelongsTo
    {
        return $this->belongsTo(SellerOrder::class);
    }

    /**
     * Get formatted shipping fee
     */
    public function getFormattedShippingFeeAttribute()
    {
        return number_format($this->shipping_fee ?? 0, 0, ',', '.') . 'đ';
    }

    /**
     * Get status label
     */
    public function getStatusLabelAttribute()
    {
        $labels = [
            'pending' => 'Chờ lấy hàng',
            'shipping' => 'Đang giao',
            'delivered' => 'Đã giao',
            'cancelled' => 'Đã hủy',
        ];
        
        return $labels[$this->status] ?? $this->status;
    }
}