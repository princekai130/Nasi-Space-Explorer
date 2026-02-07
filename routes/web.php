<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ApodController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\PlanetController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AsteroidController;
use App\Http\Controllers\AsteroidFavoriteController;
use App\Http\Controllers\ExoplanetController;
use App\Http\Controllers\SolarSystemApiController;

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});


/*
|--------------------------------------------------------------------------
| Authenticated User Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Dashboard & Profile
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // NASA APOD
    Route::get('/apod', [ApodController::class, 'index']);

    // NASA Exoplanet (PLANETS VIA API – FINAL)
    Route::get('/planets', [ExoplanetController::class, 'index']);

    // Articles (User)
    Route::get('/articles', [ArticleController::class, 'userIndex']);
    Route::get('/articles/{id}', [ArticleController::class, 'show']);

    // Favorites APOD
    Route::get('/favorites', [FavoriteController::class, 'index']);
    Route::post('/favorites', [FavoriteController::class, 'store']);
    Route::delete('/favorites/{id}', [FavoriteController::class, 'destroy']);

    // Asteroids
    Route::get('/asteroids', [AsteroidController::class, 'index']);

    // Favorite Asteroids
    Route::get('/asteroid-favorites', [AsteroidFavoriteController::class, 'index']);
    Route::post('/asteroid-favorites', [AsteroidFavoriteController::class, 'store']);
    Route::delete('/asteroid-favorites/{id}', [AsteroidFavoriteController::class, 'destroy']);

    Route::get('/solar-system', function () {
    return view('solar-system.index');});

    // Solar System API - Planet Details
    Route::get('/api/planet/{name}', [SolarSystemApiController::class, 'planet'])
    ->middleware('auth');

});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'isAdmin'])->group(function () {
     Route::resource('/admin/articles', ArticleController::class);

    Route::get('/admin/dashboard', [DashboardController::class, 'index']);

    // CRUD Lokal (Admin)
    Route::resource('/admin/planets', PlanetController::class);
});

require __DIR__.'/auth.php';
