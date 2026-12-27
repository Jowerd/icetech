<?php

namespace App\Models;

use App\Jobs\RegenerateSitemap;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Spatie\Sitemap\Contracts\Sitemapable;
use Spatie\Sitemap\Tags\Url;

// ✅ დამატებული ინტერფეისი: implements Sitemapable
class Product extends Model implements Sitemapable
{
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'features_text',
        'price',
        'image',
        'supplier_country',
        'condition',
        'in_stock',
        'is_visible',
        'variants',
        'video_link',
        'slug',
        'sub_type',
    ];

    protected $casts = [
        'in_stock' => 'boolean',
        'is_visible' => 'boolean',
        'variants' => 'array',
    ];

    public function variantGroups(): array
    {
        // Original color options predate group names.
        return collect($this->variants)
            ->groupBy(fn ($item) => $item['group'] ?? 'ფერი')
            ->map(fn ($items, $name) => [
                'name' => (string) $name,
                'swatches' => !empty($items->first()['hex']),
                'options' => $items->all(),
            ])->values()->all();
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_visible', true)->whereNotNull('slug')->where('slug', '!=', '');
    }

    public static function catalogCacheKey(string $key): string
    {
        $revision = Cache::rememberForever('catalog_revision', fn () => (string) Str::uuid());
        return "catalog:{$revision}:{$key}";
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($product) {
            if ($product->isDirty('name')) {
                $product->slug = Str::slug($product->name);
            }
            if ($product->isDirty('sub_type') && $product->sub_type) {
                $product->sub_type_slug = Str::slug($product->sub_type);
            }
        });

        $refreshCatalog = function () {
            Cache::forget('catalog_revision');
            RegenerateSitemap::dispatch();
        };
        static::saved($refreshCatalog);
        static::deleted($refreshCatalog);
    }

    public function getVideoEmbedUrlAttribute()
    {
        if ($this->video_link && strpos($this->video_link, 'youtube.com/watch') !== false) {
            parse_str(parse_url($this->video_link, PHP_URL_QUERY), $query);
            if (isset($query['v'])) {
                return 'https://www.youtube.com/embed/' . $query['v'];
            }
        }
        return $this->video_link;
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class)->where('is_approved', true)->orderByDesc('created_at');
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    // ✅ დამატებული ფუნქცია საიტის რუკისთვის
    public function toSitemapTag(): Url | string | array
    {
        return Url::create(route('products.show', $this->slug))
            ->setLastModificationDate($this->updated_at)
            ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
            ->setPriority(0.9);
    }
}
