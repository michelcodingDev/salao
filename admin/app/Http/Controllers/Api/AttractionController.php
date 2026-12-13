<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AttractionResource;
use App\Models\Attraction;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class AttractionController extends Controller
{
    public function index(): JsonResponse
    {
        $attractions = Cache::remember('api.attractions', 3600, function () {
            return Attraction::where('is_active', true)
                ->orderBy('sort_order')
                ->get()
                ->map(fn($attraction) => AttractionResource::make($attraction)->resolve())
                ->toArray();
        });

        return response()->json($attractions);
    }
}