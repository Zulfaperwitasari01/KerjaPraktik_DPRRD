<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\PageController;

Route::get('/', [PageController::class,'login']);

Route::get('/dashboard',
    [PageController::class,'dashboard']);

Route::get('/archives',
    [PageController::class,'archives']);

Route::get('/archives/create',
    [PageController::class,'archiveCreate']);

Route::get('/categories',
    [PageController::class,'categories']);

Route::get('/users',
    [PageController::class,'users']);

Route::get('/dispositions',
    [PageController::class,'dispositions']);

Route::get('/letters',
    [PageController::class,'letters']);

Route::get('/letters/create',
    [PageController::class,'letterCreate']);

Route::get('/letters/{id}',
    [PageController::class,'letterShow']);

Route::get('/letters/{id}/print',
    [PageController::class,'letterPrint']);
