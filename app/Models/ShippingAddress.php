<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShippingAddress extends Model
{
    protected $fillable = [
        'order_id', 'receiver_name', 'phone_number', 'address_line', 'email',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
