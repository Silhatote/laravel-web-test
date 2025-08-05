<?php

use App\Http\Controllers\FeriadosController;
use App\Http\Controllers\ProdutosController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get("/feriados", function () {
    return view("feriados.index");
});

Route::get("/produtos", [ProdutosController::class, 'index'])->name('produtos.index');
