<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('presentacion');
});

Route::get('/presentacion', function () {
    return view('presentacion');
});

Route::get('/administrarPedidos', function () {
    return view('administrarPedidos');
});

Route::get('/ordenarProductos', function () {
    return view('ordenarProductos');
});

