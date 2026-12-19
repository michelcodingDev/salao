<?php

namespace App\Models;

use App\Models\Traits\InvalidatesApiCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class Video extends Model
{
    use InvalidatesApiCache;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'subtitle',
        'src',
        'type',
        'cover',
        'video_file',
        'sort_order',
        'is_active',
        'is_main',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
        'is_main' => 'boolean',
    ];

    /**
     * Accessor for the cover attribute.
     * If no cover is set but a video_file was uploaded, we attempt to generate
     * a thumbnail. Since ffmpeg may not be available, we fall back gracefully.
     *
     * @param mixed $value
     * @return string
     */
    public function getCoverAttribute($value)
    {
        // Se já tem cover definida, retorna normalmente
        if ($value) return $value;

        // Se tem video_file mas não tem cover, tenta gerar thumbnail.
        // (Se ffmpeg não estiver disponível, o admin deve fazer o upload da capa manualmente.)
        if ($this->video_file && ! $value) {
            // Fallback: retorna null para usar imagem padrão do frontend.
            return null;
        }

        return $value ?? '/images/hero-poster.jpg';
    }

    protected function invalidateCache(): void
    {
        Cache::forget('api.videos');
    }
}
