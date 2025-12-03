<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Contact\ContactController;


Route::get('/', function () {
    return view('welcome');
});

Route::post('/contacto', [ContactController::class, 'store'])
    ->name('contacto.store');
