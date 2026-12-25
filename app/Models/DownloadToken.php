<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DownloadToken extends Model
{
    protected $fillable = ['order_item_id', 'token_hash', 'expires_at', 'max_uses', 'used_count', 'last_used_at', 'last_ip'];
    protected $casts = ['expires_at' => 'datetime', 'last_used_at' => 'datetime'];
    public function orderItem(): BelongsTo { return $this->belongsTo(OrderItem::class); }
}