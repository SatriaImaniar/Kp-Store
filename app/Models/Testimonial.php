<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Testimonial extends Model
{
    // is_verified dihapus dari fillable — computed dari order_id.payment_status
    protected $fillable = ['order_id', 'buyer_name', 'server_name', 'role', 'content', 'rating', 'is_published'];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Testimoni "terverifikasi" hanya jika terhubung ke order yang sudah paid.
     */
    public function getIsVerifiedAttribute(): bool
    {
        return $this->order_id !== null
            && $this->order !== null
            && $this->order->payment_status === 'paid';
    }
}
