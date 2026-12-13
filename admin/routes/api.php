<?php

use App\Http\Controllers\Api\AttractionController;
use App\Http\Controllers\Api\FaqController;
use App\Http\Controllers\Api\GalleryPhotoController;
use App\Http\Controllers\Api\MenuItemController;
use App\Http\Controllers\Api\PackageController;
use App\Http\Controllers\Api\SiteController;
use App\Http\Controllers\Api\SiteSettingController;
use App\Http\Controllers\Api\TestimonialController;
use App\Http\Controllers\Api\VideoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

/*
|--------------------------------------------------------------------------
| API v1 — Conteúdo público para o site
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {
    Route::get('/site', [SiteController::class, 'index'])->name('api.site.index');
    Route::get('/attractions', [AttractionController::class, 'index'])->name('api.attractions.index');
    Route::get('/menu', [MenuItemController::class, 'index'])->name('api.menu.index');
    Route::get('/gallery', [GalleryPhotoController::class, 'index'])->name('api.gallery.index');
    Route::get('/packages', [PackageController::class, 'index'])->name('api.packages.index');
    Route::get('/testimonials', [TestimonialController::class, 'index'])->name('api.testimonials.index');
    Route::get('/faqs', [FaqController::class, 'index'])->name('api.faqs.index');
    Route::get('/site-settings', [SiteSettingController::class, 'index'])->name('api.site-settings.index');
    Route::get('/videos', [VideoController::class, 'index'])->name('api.videos.index');
});
