<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CancionController;
use App\Http\Controllers\CantanteController;

Route::prefix('/cancion')->group(function (){
    Route::get('/', [CancionController::class, 'show']);
    Route::get('/{id}', [CancionController::class, 'showOne']);
    Route::get('/obtener-duracion-asc', [CancionController::class, 'showAsc']);
    Route::get('/obtener-duracion-desc', [CancionController::class, 'showDesc']);
    Route::post('/create', [CancionController::class, 'create']);
    Route::put('/update/{id}', [CancionController::class, 'update']);
    Route::delete('/delete/{id}', [CancionController::class, 'delete']);
});

Route::prefix('/cantante')->group(function (){
    Route::get('/', [CantanteController::class, 'show']);
    Route::get('/{id}', [CantanteController::class, 'showOne']);
    Route::post('/create', [CantanteController::class, 'create']);
    Route::put('/update/{id}', [CantanteController::class, 'update']);
    Route::delete('/delete/{id}', [CantanteController::class, 'delete']);
});