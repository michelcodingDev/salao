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
     * Converter prices para string JSON para exibição no admin,
     * desfazendo eventuais codificações duplas antigas.
     */
    public function getPricesAttribute($value): string
    {
        if (is_array($value)) {
            return json_encode($value);
        }

        $decoded = json_decode((string) $value, true);

        for ($depth = 0; $depth < 3 && is_string($decoded); $depth++) {
            $decoded = json_decode($decoded, true);
        }

        return is_array($decoded) ? json_encode($decoded) : (string) $value;
    }

    /**
     * Normalizar prices recebido do admin (string JSON ou array) antes de gravar,
     * evitando JSON duplamente codificado (barras) no banco.
     */
    public function setPricesAttribute($value): void
    {
        if (is_string($value)) {
            $decoded = json_decode($value, true);

            for ($depth = 0; $depth < 3 && is_string($decoded); $depth++) {
                $decoded = json_decode($decoded, true);
            }

            $value = is_array($decoded) ? $decoded : [];
        }

        $this->attributes['prices'] = json_encode(is_array($value) ? $value : []);
    }

    /**
     * Preços como array associativo (para a API).
     *
     * @return array<int|string, int>
     */
    public function pricesArray(): array
    {
        $decoded = json_decode($this->prices, true);

        return is_array($decoded) ? $decoded : [];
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
