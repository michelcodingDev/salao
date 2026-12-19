<?php

namespace App\Models;

use App\Models\Traits\InvalidatesApiCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class MenuItem extends Model
{
    use InvalidatesApiCache;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'short_name',
        'category',
        'description',
        'tags',
        'icon',
        'accent',
        'image',
        'packages',
        'sort_order',
        'is_active',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'tags' => 'array',
        'packages' => 'array',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Converter tags (array) para string para exibição na tabela.
     */
    public function getTagsAttribute($value): string
    {
        if (is_array($value)) {
            return implode(', ', $value);
        }

        return (string) $value;
    }

    /**
     * Converter packages (array) para string para exibição na tabela.
     */
    public function getPackagesAttribute($value): string
    {
        if (is_array($value)) {
            return implode(', ', $value);
        }

        return (string) $value;
    }

    protected function invalidateCache(): void
    {
        Cache::forget('api.menu_items');
    }
}
