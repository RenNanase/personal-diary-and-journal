<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DailyPlannerController;
use App\Http\Controllers\MangaController;
use App\Http\Controllers\EntertainmentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    //Daily Planner
    Route::get('/daily-planner', [DailyPlannerController::class, 'index']) ->name('daily-planner.index');
    Route::get('/daily-planner/create', [DailyPlannerController::class, 'create']) ->name('daily-planner.create');
    Route::post('/daily-planner', [DailyPlannerController::class, 'store']) ->name('daily-planner.store');

    //Manga
    Route::get('/gallery/manga', [MangaController::class, 'index']) ->name('gallery.manga.index');
    Route::get('/gallery/manga/create', [MangaController::class, 'create']) ->name('gallery.manga.create');
    Route::post('/gallery/manga', [MangaController::class, 'store']) ->name('gallery.manga.store');

     //Entertainment
     Route::get('/gallery/entertainment', [EntertainmentController::class, 'index']) ->name('gallery.entertainment.index');
     Route::get('/gallery/entertainment/create', [EntertainmentController::class, 'create']) ->name('gallery.entertainment.create');
     Route::post('/gallery/entertainment', [EntertainmentController::class, 'store']) ->name('gallery.entertainment.store');

});

require __DIR__.'/auth.php';
