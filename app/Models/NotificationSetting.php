<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_updates',
        'promotions',
        'messages',
        'newsletter',
    ];

    protected $casts = [
        'order_updates' => 'boolean',
        'promotions' => 'boolean',
        'messages' => 'boolean',
        'newsletter' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}