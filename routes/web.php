<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DocenteController;
use App\Http\Controllers\DisciplinaController;

Route::get('/', function () {
    return view('cadastrarDocente');
});

Route::get('cadastrar',[DocenteController::class, 'cadastrarDocente'])->name('cadastrarDocente');
Route::post('salvar',[DocenteController::class, 'salvarDocente'])->name('salvarDocente');
Route::get('cadastrarDisciplina',[DisciplinaController::class, 'cadastrarDisciplina'])->name('cadastrarDisciplina');
Route::post('salvarDisciplina',[DisciplinaController::class, 'salvarDisciplina'])->name('salvarDisciplina');

