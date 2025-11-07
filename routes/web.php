<?php

use Illuminate\Support\Facades\Route;

// Página principal
Route::get('/', function () {
    return view('index');
})->name('index');

// Página de productos
Route::get('/productos', function () {
    return view('productos');
})->name('productos');

// Página de razas
Route::get('/razas', function () {
    return view('razas');
})->name('razas');

// Página sobre mi gato
Route::get('/sobre-mi-gato', function () {
    return view('sobre-mi-gato');
})->name('sobre-mi-gato');
