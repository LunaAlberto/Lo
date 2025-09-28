<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $fechaHora = now()->format('d/m/Y H:i:s');
    return view('bienvenido', compact('fechaHora'));
});
