<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['staff_id', 'name', 'icon', 'description', 'image', 'status'];

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    public function types(): HasMany
    {
        return $this->hasMany(Type::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
