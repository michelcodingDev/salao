<?php

namespace App\Models\Traits;

use Illuminate\Support\Facades\Cache;

trait InvalidatesApiCache
{
    protected static function booted(): void
    {
        static::saving(function ($model) {
            if (! empty($model->video_file) && empty($model->src)) {
                $model->src = $model->video_file;
            }
        });

        static::saved(function ($model) {
            $model->invalidateCache();

            // A landing consome o payload agregado /api/v1/site (chave
            // `api.site`, TTL de 1h). Sem isto, vídeo/plano/foto novos só
            // apareceriam no site quando o cache expirasse (T155).
            Cache::forget('api.site');

            if (method_exists($model, 'syncFeaturesFromRequest')) {
                $model->syncFeaturesFromRequest();
            }
        });

        static::deleted(function ($model) {
            $model->invalidateCache();

            Cache::forget('api.site');
        });
    }

    protected function invalidateCache(): void
    {
        // Override in each model to specify which cache keys to invalidate
    }
}
