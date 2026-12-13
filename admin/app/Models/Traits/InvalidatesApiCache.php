<?php

namespace App\Models\Traits;

use Illuminate\Support\Facades\Cache;

trait InvalidatesApiCache
{
    protected static function booted(): void
    {
        static::saved(function ($model) {
            $model->invalidateCache();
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