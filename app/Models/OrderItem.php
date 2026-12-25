<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 'product_id', 'product_name_snapshot', 'price_snapshot',
        'license_type', 'quantity', 'download_access', 'downloads_total', 'downloads_remaining',
    ];

    protected $casts = [
        'download_access' => 'boolean',
    ];

    public function order(): BelongsTo { return $this->belongsTo(Order::class); }
    public function product(): BelongsTo { return $this->belongsTo(Product::class); }
    public function downloadTokens(): HasMany { return $this->hasMany(DownloadToken::class); }
}
