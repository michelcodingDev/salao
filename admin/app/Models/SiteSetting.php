<?php

namespace App\Models;

use App\Models\Traits\InvalidatesApiCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    use InvalidatesApiCache;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'key',
        'value',
    ];

    protected function invalidateCache(): void
    {
        Cache::forget('api.site_settings');
        // A landing consome o payload agregado /api/v1/site (que inclui
        // hero_title, hero_lead e hero_video); sem isto, texto/vídeo novo
        // só apareceria na página quando o cache de 1h expirasse.
        Cache::forget('api.site');
    }
}
