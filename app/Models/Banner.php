<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = [
        'title', 'subtitle', 'image', 'button_text', 'button_link', 'sort_order', 'status',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
