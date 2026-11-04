<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\RegistrationController;

// Event list
Route::get('/', [EventController::class, 'index'])
    ->name('events.index');

// Event details
Route::get('/events/{event}', [EventController::class, 'show'])
    ->whereNumber('event')
    ->name('events.show');

// Event registration
Route::post('/registrations', [RegistrationController::class, 'store'])
    ->name('registrations.store');