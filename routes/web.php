<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaginaController;
use App\Http\Controllers\ProductoController;//nuevo 

/* RUTAS DEL PROYECTO FINAL SIS-500 Todas las rutas están conectadas al PaginaController siguiendo el patrón MVC de Laravel.*/

/* RUTA 1 — INICIO */
Route::get('/', [PaginaController::class, 'inicio'])->name('inicio');


/* RUTA 2 — SOBRE MÍ */
Route::get('/sobre-mi', [PaginaController::class, 'sobreMi'])->name('sobre-mi');


/* RUTA 3 — MATERIAS */
Route::get('/materias', [PaginaController::class, 'materias'])->name('materias');


/* RUTA 4 — CONTACTO (FORMULARIO) */
Route::get('/contacto', [PaginaController::class, 'contacto'])->name('contacto');


/* RUTA 5 — CONTACTO (PROCESAR FORMULARIO - POST) */
Route::post('/contacto', [PaginaController::class, 'procesarContacto'])->name('contacto.procesar');

/* RUTA 6 — CPRODUCTO */
Route::get('/productos', [ProductoController::class, 'index'])
    ->name('productos.index');