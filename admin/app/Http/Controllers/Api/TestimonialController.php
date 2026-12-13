<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TestimonialResource;
use App\Models\Testimonial;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class TestimonialController extends Controller
{
    public function index(): JsonResponse
    {
        $testimonials = Cache::remember('api.testimonials', 3600, function () {
            return Testimonial::where('is_active', true)
                ->orderBy('sort_order')
                ->get()
                ->map(fn($testimonial) => TestimonialResource::make($testimonial)->resolve())
                ->toArray();
        });

        return response()->json($testimonials);
    }
}