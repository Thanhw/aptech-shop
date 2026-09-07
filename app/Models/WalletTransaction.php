<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WalletTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'wallet_id',
        'type',
        'amount',
        'balance_before',
        'balance_after',
        'reference_type',
        'reference_id',
        'description',
        'status',
    ];

    protected $casts = [
        'amount' => 'float',           // ← FIX
        'balance_before' => 'float',   // ← FIX
        'balance_after' => 'float',    // ← FIX
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }

    /**
     * Get formatted amount
     */
    public function getFormattedAmountAttribute()
    {
        $prefix = in_array($this->type, ['deposit', 'refund', 'commission']) ? '+' : '-';
        return $prefix . number_format(abs($this->amount ?? 0), 0, ',', '.') . 'đ';
    }

    /**
     * Check if transaction is credit
     */
    public function getIsCreditAttribute()
    {
        return in_array($this->type, ['deposit', 'refund', 'commission']);
    }
}