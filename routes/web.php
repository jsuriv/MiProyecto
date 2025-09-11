<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InicioController;

Route::get('/inicio', [InicioController::class, 'index']);
route::get('/nom', [InicioController::class, 'nombre']);
route::get('/apepat', [InicioController::class, 'apellidoPaterno']);
route::get('/apemat', [InicioController::class, 'apellidoMaterno']);
route::get('/apo', [InicioController::class, 'apodo']);
?>