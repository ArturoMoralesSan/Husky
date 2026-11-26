<?php

namespace App\Models;

use App\Traits\StoresGalleryImages;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Rankbeam\Seo\Contracts\Sitemapable;
use Spatie\Sitemap\Tags\Url;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Project extends Model implements Sitemapable
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'category',
        'description',
        'location',
        'year',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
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
        return Url::create(route('projects.show', $this->slug))
            ->setLastModificationDate($this->updated_at ?? now())
            ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
            ->setPriority(0.6);
    }
}
