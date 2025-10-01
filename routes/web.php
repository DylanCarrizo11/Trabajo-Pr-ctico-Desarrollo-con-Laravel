<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LibroController;

// Cuando entres a "/", te redirige a la lista de libros
Route::get('/', function () {
    return redirect()->route('libros.index');
});

// CRUD completo de libros
Route::resource('libros', LibroController::class);
