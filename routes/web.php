<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KitController;

Route::get('/', function () {
    return 'Hello, World!';
});

Route::get('/kit', [KitController::class, 'index' ]);


Route::get('/homePage', [KitController::class, 'home' ]);

