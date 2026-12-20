<?php

use App\Http\Controllers\Admin\ResourceReorderController;
use App\Http\Controllers\Admin\SiteSettingsController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\Admin\VideoCoverController;
use App\Models\Video;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test-simple', function () {
    return 'Hello World';
});

Route::get('/test-video', function () {
    $video = Video::first();
    if ($video) {
        return 'Video: '.$video->title.' - '.$video->src;
    }

    return 'No videos found';
});

Route::post('dashboard/resources/{resource}/reorder', ResourceReorderController::class)
    ->middleware('auth')
    ->name('admin.resources.reorder');

// Capa do vídeo: recebe o frame capturado no navegador (canvas) do upload,
// grava em uploads/ e devolve o caminho para o campo Capa (T152).
Route::post('admin/videos/cover', [VideoCoverController::class, 'store'])
    ->middleware('auth')
    ->name('admin.videos.cover');

// Configurações do Site — página única (Hero + Contato); o link da sidebar
// no Tyro aponta para cá em vez do CRUD de tabela do recurso site_settings.
Route::prefix('admin/site-settings')->name('admin.site-settings.')->middleware('auth')->group(function () {
    Route::get('/', [SiteSettingsController::class, 'index'])->name('index');
    Route::put('/', [SiteSettingsController::class, 'update'])->name('update');
});

Route::prefix('admin/videos')->name('admin.videos.')->middleware('auth')->group(function () {
    Route::get('/', [VideoController::class, 'index'])->name('index');
    Route::get('/create', [VideoController::class, 'create'])->name('create');
    Route::post('/', [VideoController::class, 'store'])->name('store');
    Route::get('/{video}', [VideoController::class, 'show'])->name('show');
    Route::get('/{video}/edit', [VideoController::class, 'edit'])->name('edit');
    Route::put('/{video}', [VideoController::class, 'update'])->name('update');
    Route::delete('/{video}', [VideoController::class, 'destroy'])->name('destroy');
});
