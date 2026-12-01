<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Rankbeam\Seo\Contracts\Sitemapable;
use Spatie\Sitemap\Tags\Url;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Support\Str;

class Product extends Model implements Sitemapable
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'short_description',
        'description',
        'material',
        'treatment',
        'retention',
        'retention_unit',
        'has_custom_sizes',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'retention' => 'decimal:4',
            'has_custom_sizes' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    protected static function booted(): void
    {
        static::creating(function (Product $product) {
            if (blank($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
        });
    }

    public function gallery(): MorphOne
    {
        return $this->morphOne(Gallery::class, 'model');
    }

    /**
     * Solo los registros activos aparecen en el sitemap.
     */
    public function scopeSitemapable(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function shouldIncludeInSitemap(): bool
    {
        return (bool) $this->is_active && filled($this->slug);
    }

    public function toSitemapTag(): Url
    {
        return Url::create(route('products.show', $this->slug))
            ->setLastModificationDate($this->updated_at ?? now())
            ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
            ->setPriority(0.8);
    }
}
