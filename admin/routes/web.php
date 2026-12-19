<?php

use App\Http\Controllers\Admin\ResourceReorderController;
use App\Http\Controllers\Admin\VideoController;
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

Route::prefix('admin/videos')->name('admin.videos.')->middleware('auth')->group(function () {
    Route::get('/', [VideoController::class, 'index'])->name('index');
    Route::get('/create', [VideoController::class, 'create'])->name('create');
    Route::post('/', [VideoController::class, 'store'])->name('store');
    Route::get('/{video}', [VideoController::class, 'show'])->name('show');
    Route::get('/{video}/edit', [VideoController::class, 'edit'])->name('edit');
    Route::put('/{video}', [VideoController::class, 'update'])->name('update');
    Route::delete('/{video}', [VideoController::class, 'destroy'])->name('destroy');
});
