<?php

use App\Http\Controllers\ConferenceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ConferenceController::class, 'index'])
    ->name('conferences.index');

if (app()->environment('local')) {
    Route::get('/conferences/create', [ConferenceController::class, 'create'])
        ->name('conferences.create');

    Route::post('/conferences', [ConferenceController::class, 'store'])
        ->name('conferences.store');
}

Route::get('/conferences/{conference}', [ConferenceController::class, 'show'])
    ->whereNumber('conference')
    ->name('conferences.show');