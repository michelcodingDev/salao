<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MenuItemResource;
use App\Models\MenuItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class MenuItemController extends Controller
{
    public function index(): JsonResponse
    {
        $items = Cache::remember('api.menu_items', 3600, function () {
            return MenuItem::where('is_active', true)
                ->orderBy('sort_order')
                ->get()
                ->map(fn($item) => MenuItemResource::make($item)->resolve())
                ->toArray();
        });

        return response()->json($items);
    }
}