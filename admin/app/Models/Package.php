<?php

namespace App\Models;

use App\Models\Traits\InvalidatesApiCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class Package extends Model
{
    use InvalidatesApiCache;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'slug',
        'tagline',
        'accent',
        'bg',
        'featured',
        'prices',
        'sort_order',
        'is_active',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'featured' => 'boolean',
        'prices' => 'array',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Converter prices (array) para string para exibição na tabela.
     */
    public function getPricesAttribute($value): string
    {
        if (is_array($value)) {
            return implode(', ', $value);
        }

        return (string) $value;
    }

    /**
     * The features included in this package.
     *
     * @return HasMany<int, string>
     */
    public function features(): HasMany
    {
        return $this->hasMany(PackageFeature::class)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    /**
     * Sync the plan features sent by the repeater field (features[]).
     * Runs from the InvalidatesApiCache saved hook when the request
     * actually carries a features payload (Tyro create/update forms).
     */
    public function syncFeaturesFromRequest(): void
    {
        $features = request('features');

        if (! is_array($features)) {
            return;
        }

        $texts = collect($features)
            ->map(fn ($text) => trim((string) $text))
            ->filter()
            ->values();

        $this->features()->delete();

        $texts->each(fn ($text, $index) => $this->features()->create([
            'text' => Str::limit($text, 255),
            'sort_order' => $index + 1,
        ]));
    }

    protected function invalidateCache(): void
    {
        Cache::flush(); // Invalidate all package caches since they vary by guests parameter
    }
}
