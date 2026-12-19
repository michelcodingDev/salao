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

            if (method_exists($model, 'syncFeaturesFromRequest')) {
                $model->syncFeaturesFromRequest();
            }
        });

        static::deleted(function ($model) {
            $model->invalidateCache();
        });
    }

    protected function invalidateCache(): void
    {
        // Override in each model to specify which cache keys to invalidate
    }
}
