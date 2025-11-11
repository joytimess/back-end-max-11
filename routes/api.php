<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\WorkController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

    Route::apiResource('/works',WorkController::class);
    Route::get('/work/{slug}', [WorkController::class, 'detail']);

    Route::apiResource('/messages', MessageController::class);
    Route::post('/message', [MessageController::class,'createMessage']);
