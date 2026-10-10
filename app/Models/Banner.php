<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'image',
        'link',
        'position',
        'sort_order',
        'status',
        'start_at',
        'end_at',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'start_at' => 'datetime',
        'end_at' => 'datetime',
    ];

    public function getIsActiveAttribute()
    {
        return $this->status === 'active'
            && (!$this->start_at || $this->start_at <= now())
            && (!$this->end_at || $this->end_at >= now());
    }
}