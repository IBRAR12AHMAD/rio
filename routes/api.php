<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');c

Route::post('/sap-verify', [ApiController::class, 'studentverify']);
Route::post('/login', [ApiController::class, 'login']);

// Route::post('/logout', [ApiController::class, 'logout']);