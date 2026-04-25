<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DocenteController;
use App\Http\Controllers\DisciplinaController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('cadastrar',[DocenteController::class, 'cadastrarDocente'])->name('cadastrarDocente');

