<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\SalonController;
use App\Http\Controllers\ReservacionController;
use App\Http\Controllers\ReservacionSalonController;
use App\Http\Controllers\PromocionController;
use Illuminate\Support\Facades\Route;

Route::apiResource('/cliente', ClienteController::class);
Route::apiResource('/salon', SalonController::class);
Route::apiResource('/reservacion', ReservacionController::class);
Route::apiResource('/promocion', PromocionController::class);

// Detalle de salones de una reservación (tabla pivote)
Route::get('reservacion/{reservacion}/salones', [ReservacionSalonController::class, 'index']);
Route::post('reservacion/{reservacion}/salones', [ReservacionSalonController::class, 'store']);
Route::delete('reservacion/{reservacion}/salones/{salon}', [ReservacionSalonController::class, 'destroy']);
