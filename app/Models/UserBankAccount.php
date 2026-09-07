<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserBankAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'bank_name',
        'account_holder',
        'account_number',
        'branch_name',
        'is_default',
        'status',
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get masked account number
     */
    public function getMaskedAccountNumberAttribute()
    {
        $number = $this->account_number;
        if (strlen($number) > 4) {
            return str_repeat('*', strlen($number) - 4) . substr($number, -4);
        }
        return $number;
    }
}