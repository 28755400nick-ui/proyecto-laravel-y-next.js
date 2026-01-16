<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/products', [ProductController::class, 'index']);         // listar todos
Route::get('/products/{id}', [ProductController::class, 'show']);     // ver uno
Route::post('/products', [ProductController::class, 'store']);        // crear
Route::put('/products/{id}', [ProductController::class, 'update']);   // editar
Route::delete('/products/{id}', [ProductController::class, 'destroy']); // eliminar