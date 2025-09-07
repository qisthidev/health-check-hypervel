<?php

declare(strict_types=1);

use Hypervel\Support\Facades\Route;
use App\Http\Controllers\HealthUpController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/up', HealthUpController::class);
