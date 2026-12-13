<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SiteSettingResource;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class SiteSettingController extends Controller
{
    public function index(): JsonResponse
    {
        $settings = Cache::remember('api.site_settings', 3600, function () {
            return SiteSetting::whereIn('key', ['whatsapp_number', 'whatsapp_message', 'email'])
                ->orderBy('key')
                ->get()
                ->map(fn($setting) => SiteSettingResource::make($setting)->resolve())
                ->toArray();
        });

        return response()->json($settings);
    }
}