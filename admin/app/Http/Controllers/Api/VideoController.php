<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\VideoResource;
use App\Models\Video;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class VideoController extends Controller
{
    public function index(): JsonResponse
    {
        $videos = Cache::remember('api.videos', 3600, function () {
            return Video::where('is_active', true)
                ->orderBy('sort_order')
                ->get()
                ->map(fn($video) => VideoResource::make($video)->resolve())
                ->toArray();
        });

        return response()->json($videos);
    }
}