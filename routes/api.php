<?php

use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\v1\Api1AuthController;
use App\Http\Controllers\Api\v1\Api1LaporanController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// http://127.0.0.1:8000/api/v1/laporan
Route::prefix('v1')->group(function () {
    Route::post('/login', [Api1AuthController::class,'login']);
    Route::get('/laporan', [Api1LaporanController::class,'index'])->middleware('auth:sanctum');
});

