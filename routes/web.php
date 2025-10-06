<?php

use App\Http\Controllers\CentroController;
use App\Http\Controllers\DepartamentoController;

Route::resource('departamentos', DepartamentoController::class);
Route::resource('empleados', CentroController::class);
