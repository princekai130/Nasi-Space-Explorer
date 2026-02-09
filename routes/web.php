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
use App\Http\Controllers\SolarSystemApiController;
use App\Http\Controllers\AdminApodController;
use App\Http\Controllers\AdminAsteroidController;
use App\Http\Controllers\AdminPlanetController;
use App\Http\Controllers\ApodFavoriteController;
use Illuminate\Support\Facades\Storage;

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
    Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // NASA APOD
    Route::get('/apod', [ApodController::class, 'index']);

    // NASA Planet 
    Route::get('/planets', [PlanetController::class, 'userIndex']);
    Route::get('/planets/{planet}', [PlanetController::class, 'show']);

    // Articles (User)
    Route::get('/articles', [ArticleController::class, 'userIndex']);
    Route::get('/articles/{id}', [ArticleController::class, 'show']);

    // Favorites APOD
    Route::get('/favorites', [FavoriteController::class, 'index']);
    Route::post('/favorites', [FavoriteController::class, 'store']);
    // Route::delete('/favorites/{id}', [FavoriteController::class, 'destroy']);
    Route::delete('/favorites/{index}', [FavoriteController::class, 'destroy']);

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

    // Favorite APOD via JSON Storage
    Route::post('/favorites/json', [ApodFavoriteController::class, 'store']);

});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'isAdmin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index']);

    // PLANET ADMIN
    Route::get('/admin/planets', [AdminPlanetController::class, 'index']);
    Route::post('/admin/planets/fetch', [AdminPlanetController::class, 'fetch']);

    Route::patch('/admin/planets/{planet}/toggle', function (\App\Models\Planet $planet) {
    $planet->update([
        'published' => ! $planet->published
    ]);

    return back();
});

    // APOD ADMIN
    Route::get('/admin/apod', [AdminApodController::class, 'index']);
    Route::post('/admin/apod/fetch', [AdminApodController::class, 'fetch']);

    // ASTEROID ADMIN
    Route::get('/admin/asteroids', [AdminAsteroidController::class, 'index']);
    Route::post('/admin/asteroids/fetch', [AdminAsteroidController::class, 'fetch']);

    // Articles
    Route::resource('/admin/articles', ArticleController::class);
});

require __DIR__.'/auth.php';