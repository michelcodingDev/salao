<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PackageFeatureResource;
use App\Http\Resources\PackageResource;
use App\Models\Package;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PackageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $guests = max(1, (int) $request->query('guests', 30));

        $packages = Cache::remember("api.packages.{$guests}", 3600, function () use ($guests) {
            return Package::where('is_active', true)
                ->orderBy('sort_order')
                ->get()
                ->map(function (Package $package) use ($guests) {
                    return $this->format($package, $guests);
                })
                ->toArray();
        });

        return response()->json($packages);
    }

    /**
     * @return array<string, mixed>
     */
    private function format(Package $package, int $guests): array
    {
        return [
            'id' => $package->id,
            'name' => $package->name,
            'slug' => $package->slug,
            'tagline' => $package->tagline,
            'accent' => $package->accent,
            'bg' => $package->bg,
            'featured' => $package->featured,
            'prices' => $package->prices,
            'price' => $package->prices[$guests] ?? null,
            'sort_order' => $package->sort_order,
            'is_active' => $package->is_active,
            'features' => PackageFeatureResource::collection($package->features)->resolve(),
        ];
    }
}