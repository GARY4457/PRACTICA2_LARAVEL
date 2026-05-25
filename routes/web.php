<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmpleadoController;

Route::get('/', [EmpleadoController::class, 'index']);

Route::post('/guardar', [EmpleadoController::class, 'guardar']);

Route::put('/actualizar/{id}', [EmpleadoController::class, 'actualizar']);

Route::delete('/eliminar/{id}', [EmpleadoController::class, 'eliminar']);