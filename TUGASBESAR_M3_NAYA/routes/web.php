<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\PortalController;

Route::get('/portal', [PortalController::class, 'index']);