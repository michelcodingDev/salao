<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\GalleryPhotoResource;
use App\Models\GalleryPhoto;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class GalleryPhotoController extends Controller
{
    public function index(): JsonResponse
    {
        $photos = Cache::remember('api.gallery_photos', 3600, function () {
            return GalleryPhoto::where('is_active', true)
                ->orderBy('sort_order')
                ->get()
                ->map(fn($photo) => GalleryPhotoResource::make($photo)->resolve())
                ->toArray();
        });

        return response()->json($photos);
    }
}