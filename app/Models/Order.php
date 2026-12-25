<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    /**
     * Status yang valid: pending, paid, cancelled, expired, refunded
     */
    protected $fillable = [
        'order_code', 'buyer_name', 'buyer_email', 'discord_tag', 'server_name',
        'payment_method', 'payment_status', 'total_amount', 'notes',
        'paid_at', 'cancelled_at', 'expired_at', 'refunded_at',
    ];

    protected $casts = [
        'paid_at'       => 'datetime',
        'cancelled_at'  => 'datetime',
        'expired_at'    => 'datetime',
        'refunded_at'   => 'datetime',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
