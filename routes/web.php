<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::prefix('panel')->group(function () {
    Route::get('/login', fn () => Inertia::render('Login'))->name('login');
    Route::post('/login', [App\Http\Controllers\Panel\AuthController::class, 'login'])
        ->middleware('web')
        ->name('login.post');

    Route::middleware(['web', 'auth:company'])->group(function () {
        Route::get('/dashboard', fn () => Inertia::render('Dashboard'))->name('dashboard');
        Route::get('/integrations', fn () => Inertia::render('Integrations'))->name('integrations');
        Route::get('/settings', fn () => Inertia::render('Settings'))->name('settings');
        Route::post('/logout', [App\Http\Controllers\Panel\AuthController::class, 'logout'])->name('logout');
    });
});

// Proxy para assets em dev mode
Route::get('/build/{path}', function ($path) {
    $file = public_path("build/{$path}");
    if (file_exists($file)) {
        return response()->file($file);
    }
    abort(404);
})->where('path', '.*');