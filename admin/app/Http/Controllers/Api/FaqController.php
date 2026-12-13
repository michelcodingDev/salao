<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FaqResource;
use App\Models\Faq;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class FaqController extends Controller
{
    public function index(): JsonResponse
    {
        $faqs = Cache::remember('api.faqs', 3600, function () {
            return Faq::where('is_active', true)
                ->orderBy('sort_order')
                ->get()
                ->map(fn($faq) => FaqResource::make($faq)->resolve())
                ->toArray();
        });

        return response()->json($faqs);
    }
}