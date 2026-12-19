<?php

namespace App\Models;

use App\Models\Traits\InvalidatesApiCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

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
        return $this->hasMany(PackageFeature::class);
    }

    protected function invalidateCache(): void
    {
        Cache::flush(); // Invalidate all package caches since they vary by guests parameter
    }
}
