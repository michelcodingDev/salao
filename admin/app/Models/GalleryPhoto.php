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

    protected function invalidateCache(): void
    {
        Cache::forget('api.gallery_photos');
    }
}
