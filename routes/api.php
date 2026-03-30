<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/test',function () {
    return "heloo";
});
Route::post('/student/login',     [\App\Http\Controllers\ApiController::class, 'login']);
Route::post('/student/get-table', [\App\Http\Controllers\ApiController::class, 'getTable']);
