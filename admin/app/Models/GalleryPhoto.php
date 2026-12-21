<?php

namespace App\Models;

use App\Models\Traits\InvalidatesApiCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class GalleryPhoto extends Model
{
    use InvalidatesApiCache;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'image',
        'label',
        'position_x',
        'position_y',
        'depth_z',
        'rotation',
        'width',
        'mobile_x',
        'mobile_y',
        'color',
        'sort_order',
        'is_active',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'position_x' => 'float',
        'position_y' => 'float',
        'depth_z' => 'float',
        'rotation' => 'float',
        'width' => 'float',
        'mobile_x' => 'float',
        'mobile_y' => 'float',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function ($photo) {
            // Auto-preenche posições quando não informadas, distribuindo
            // em grade de 4 colunas para não sobrepor as fotos.
            $total = self::count();
            $coluna = $total % 4;
            $linha = (int) ($total / 4);

            $photo->position_x = $photo->position_x ?? match ($coluna) {
                0 => 5,
                1 => 45,
                2 => 75,
                default => 92,
            };
            $photo->position_y = $photo->position_y ?? match ($linha % 3) {
                0 => 10,
                1 => 50,
                default => 85,
            };
            $photo->depth_z = $photo->depth_z ?? -random_int(60, 420);
            $photo->rotation = $photo->rotation ?? random_int(-8, 8);
            $photo->width = $photo->width ?? 13;
            $photo->mobile_x = $photo->mobile_x ?? 0;
            $photo->mobile_y = $photo->mobile_y ?? 0;
            $photo->color = $photo->color ?? [
                'var(--green)', 'var(--cyan)', 'var(--orange)',
                'var(--purple)', 'var(--pink)', 'var(--yellow)',
            ][array_rand([
                'var(--green)', 'var(--cyan)', 'var(--orange)',
                'var(--purple)', 'var(--pink)', 'var(--yellow)',
            ])];
        });
    }

    protected function invalidateCache(): void
    {
        Cache::forget('api.gallery_photos');
    }
}
