<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'short_description', 'description',
        'price', 'compare_at_price', 'version', 'compatibility', 'file_size',
        'thumbnail_path', 'download_file_path', 'features', 'requirements',
        'changelog', 'is_featured', 'is_active', 'downloads_count', 'sales_count',
        'min_fivem_build', 'supported_frameworks', 'performance_impact',
    ];

    protected $casts = [
        'features'             => 'array',
        'requirements'         => 'array',
        'changelog'            => 'array',
        'supported_frameworks' => 'array',
        'is_featured'          => 'boolean',
        'is_active'            => 'boolean',
    ];

    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function images(): HasMany { return $this->hasMany(ProductImage::class)->orderBy('sort_order'); }
    public function getRouteKeyName(): string { return 'slug'; }
}