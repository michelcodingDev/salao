<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AttractionResource;
use App\Http\Resources\FaqResource;
use App\Http\Resources\GalleryPhotoResource;
use App\Http\Resources\MenuItemResource;
use App\Http\Resources\PackageFeatureResource;
use App\Http\Resources\SiteSettingResource;
use App\Http\Resources\TestimonialResource;
use App\Http\Resources\VideoResource;
use App\Models\Attraction;
use App\Models\Faq;
use App\Models\GalleryPhoto;
use App\Models\MenuItem;
use App\Models\Package;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\Video;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class SiteController extends Controller
{
    /**
     * Payload único consumido pela landing, evitando oito requisições
     * sequenciais ao servidor de desenvolvimento do PHP.
     */
    public function index(): JsonResponse
    {
        $site = Cache::remember('api.site', 3600, function (): array {
            return [
                'attractions' => Attraction::where('is_active', true)
                    ->orderBy('sort_order')
                    ->get()
                    ->map(fn ($item) => AttractionResource::make($item)->resolve())
                    ->toArray(),
                'gallery' => GalleryPhoto::where('is_active', true)
                    ->orderBy('sort_order')
                    ->get()
                    ->map(fn ($item) => GalleryPhotoResource::make($item)->resolve())
                    ->toArray(),
                'menu' => MenuItem::where('is_active', true)
                    ->orderBy('sort_order')
                    ->get()
                    ->map(fn ($item) => MenuItemResource::make($item)->resolve())
                    ->toArray(),
                'packages' => Package::where('is_active', true)
                    ->orderBy('sort_order')
                    ->get()
                    ->map(function (Package $package): array {
                        $prices = $package->pricesArray();

                        return [
                            'id' => $package->id,
                            'name' => $package->name,
                            'slug' => $package->slug,
                            'tagline' => $package->tagline,
                            'accent' => $package->accent,
                            'bg' => $package->bg,
                            'featured' => $package->featured,
                            'prices' => $prices,
                            'price' => $prices[30] ?? null,
                            'sort_order' => $package->sort_order,
                            'is_active' => $package->is_active,
                            'features' => PackageFeatureResource::collection($package->features)->resolve(),
                        ];
                    })
                    ->toArray(),
                'testimonials' => Testimonial::where('is_active', true)
                    ->orderBy('sort_order')
                    ->get()
                    ->map(fn ($item) => TestimonialResource::make($item)->resolve())
                    ->toArray(),
                'faqs' => Faq::where('is_active', true)
                    ->orderBy('sort_order')
                    ->get()
                    ->map(fn ($item) => FaqResource::make($item)->resolve())
                    ->toArray(),
                'site_settings' => SiteSetting::whereIn('key', [
                    'whatsapp_number',
                    'whatsapp_message',
                    'email',
                    'hero_title',
                    'hero_lead',
                    'hero_video',
                ])
                    ->orderBy('key')
                    ->get()
                    ->map(fn ($item) => SiteSettingResource::make($item)->resolve())
                    ->toArray(),
                'videos' => Video::where('is_active', true)
                    ->orderBy('sort_order')
                    ->get()
                    ->map(fn ($item) => VideoResource::make($item)->resolve())
                    ->toArray(),
            ];
        });

        return response()->json($site);
    }
}
