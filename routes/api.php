<?php

// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\Api\AuthController;
// use App\Http\Controllers\Api\SiswaController;
// use App\Http\Controllers\Api\GuruController;
// use App\Http\Controllers\Api\KelasController;

// Route::post('/register', [AuthController::class,'register']);
// Route::post('/login', [AuthController::class,'login']);

// Route::middleware('auth:sanctum')->group(function() {

//     Route::post('/logout', [AuthController::class,'logout']);

//     Route::post('/siswa/create', [SiswaController::class,'create']);
//     Route::get('/siswa/read', [SiswaController::class,'read']);
//     Route::put('/siswa/update', [SiswaController::class,'update']);
//     Route::delete('/siswa/delete', [SiswaController::class,'delete']);

//     Route::post('/guru/create', [GuruController::class,'create']);
//     Route::get('/guru/read', [GuruController::class,'read']);
//     Route::put('/guru/update', [GuruController::class,'update']);
//     Route::delete('/guru/delete', [GuruController::class,'delete']);

//     Route::post('/kelas/create', [KelasController::class,'create']);
//     Route::get('/kelas/read', [KelasController::class,'read']);
//     Route::put('/kelas/update', [KelasController::class,'update']);
//     Route::delete('/kelas/delete', [KelasController::class,'delete']);
//});
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SiswaController;
use App\Http\Controllers\Api\GuruController;
use App\Http\Controllers\Api\KelasController;

    Route::post('/login', [AuthController::class,'login']);

    Route::middleware('auth:sanctum')->group(function() {

        // Logout
        Route::post('/logout', [AuthController::class,'logout']);

        // Siswa
        Route::post('siswa/create', [SiswaController::class, 'create']);
        Route::get('siswa/read', [SiswaController::class, 'getAll']);
        Route::get('siswa/read/{id}', [SiswaController::class, 'getById']);
        Route::put('siswa/update/{id}', [SiswaController::class, 'update']);
        Route::delete('siswa/delete/{id}', [SiswaController::class, 'delete']);

        // Guru
        Route::post('guru/create', [GuruController::class, 'create']);
        Route::get('guru/read', [GuruController::class, 'getAll']);
        Route::get('guru/read/{id}', [GuruController::class, 'getById']);
        Route::put('guru/update/{id}', [GuruController::class, 'update']);
        Route::delete('guru/delete/{id}', [GuruController::class, 'delete']);

        // Kelas
        Route::post('kelas/create', [KelasController::class, 'create']);
        Route::get('kelas/read', [KelasController::class, 'getAll']);
        Route::get('kelas/read/{id}', [KelasController::class, 'getById']);
        Route::put('kelas/update/{id}', [KelasController::class, 'update']);
        Route::delete('kelas/delete/{id}', [KelasController::class, 'delete']);
});

