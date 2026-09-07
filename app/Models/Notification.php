<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'content',
        'data',
        'read_at',
    ];

    protected $casts = [
        'data' => 'array',
        'read_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if notification is read
     */
    public function getIsReadAttribute()
    {
        return $this->read_at !== null;
    }

    /**
     * Get notification icon
     */
    public function getIconAttribute()
    {
        $icons = [
            'order' => '📦',
            'payment' => '💰',
            'message' => '💬',
            'system' => '🔔',
            'promotion' => '🎉',
            'warning' => '⚠️',
        ];
        
        return $icons[$this->type] ?? '🔔';
    }
}