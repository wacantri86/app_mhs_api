<?php
use Illuminate\Http\Request;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\KlpkmhsController;
use App\Http\Controllers\ChatController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('mahasiswa', [MahasiswaController::class, 'index']);
    Route::get('mahasiswa/{id}', [MahasiswaController::class, 'show']);
    Route::post('mahasiswa', [MahasiswaController::class, 'store']);
    Route::post('mahasiswa/{id}/update', [MahasiswaController::class, 'update']);
    Route::post('mahasiswa/{id}/delete', [MahasiswaController::class, 'destroy']);
});


// semua user bisa lihat
Route::get('/kelompok', [KlpkmhsController::class, 'index']);

Route::get('chat', [ChatController::class, 'index']);
Route::post('chat', [ChatController::class, 'store']);


Route::middleware('auth:sanctum')->group(function () {
    Route::post('/kelompok', [KlpkmhsController::class, 'store']);
    Route::post('/kelompok/random', [KlpkmhsController::class, 'random']);
});
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::delete('kelompok/{id}', [KlpkmhsController::class, 'destroy']);

