<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConferenceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [ConferenceController::class, 'index'])
    ->name('conferences.index');

Route::post('/language/{locale}', function (Request $request, string $locale) {
    $request->session()->put('locale', $locale);

    return back();
})->whereIn('locale', ['lt', 'en'])->name('language.update');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/conferences/create', [ConferenceController::class, 'create'])
        ->name('conferences.create');

    Route::post('/conferences', [ConferenceController::class, 'store'])
        ->name('conferences.store');

    Route::get('/conferences/{conference}/edit', [ConferenceController::class, 'edit'])
    ->whereNumber('conference')
    ->name('conferences.edit');

    Route::put('/conferences/{conference}', [ConferenceController::class, 'update'])
        ->whereNumber('conference')
        ->name('conferences.update');

    Route::delete('/conferences/{conference}', [ConferenceController::class, 'destroy'])
        ->whereNumber('conference')
        ->name('conferences.destroy');

    Route::post('/logout', [AuthController::class, 'destroy'])
        ->name('logout');
});

Route::get('/conferences/{conference}', [ConferenceController::class, 'show'])
    ->whereNumber('conference')
    ->name('conferences.show');