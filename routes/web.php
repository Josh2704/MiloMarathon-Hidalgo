<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistrationController;

Route::get('/', function () {
    return redirect('/register');
});

Route::get('/register', [RegistrationController::class, 'create']);

Route::post('/register', [RegistrationController::class, 'store']);

Route::get('/registrations', [RegistrationController::class, 'index']);

Route::get('/registrations/search', [RegistrationController::class, 'search']);
