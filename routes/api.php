<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\TestApiController;
use App\Http\Controllers\API\StudentApiController;
/*
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum'); */

Route::get("/test", action:[TestApiController::class, 'test'])->name(name:'test-api');
//Route::post('/student', [StudentApiController::class, 'store']);
Route::apiResource('/student', StudentApiController::class);
//Route::put('/student/{id}', [StudentApiController::class, 'update']);
