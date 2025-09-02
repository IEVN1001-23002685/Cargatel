<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CotizacionController;
use App\Http\Controllers\FlotaController;
use App\Http\Controllers\ServiciosController;
use App\Http\Controllers\NosotrosController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/cotizacion', [CotizacionController::class, 'index'])->name('cotizacion');
Route::get('/flota', [FlotaController::class, 'index'])->name('flota');
Route::get('/servicios', [ServiciosController::class, 'index'])->name('servicios');
Route::get('/nosotros', [NosotrosController::class, 'index'])->name('nosotros');
Route::post('/cotizacion', [CotizacionController::class, 'store'])->name('cotizacion.store');
Route::post('/contact/send', [NosotrosController::class, 'send'])->name('contact.send');

