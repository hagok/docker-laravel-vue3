<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//Route::get('/user', function (Request $request) {
//    return 'test';
//})->middleware('auth:sanctum');


Route::get('/test', function (Request $request) {
    return response()->json([
        'message' => 'API worked!',
        'status' => 'success',
        'timestamp' => now()
    ]);
});

