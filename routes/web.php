<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\RegistrationController;


Route::redirect('/', '/events');

Route::resource('events', EventController::class);


Route::post('/registrations', [RegistrationController::class, 'store'])
    ->name('registrations.store');