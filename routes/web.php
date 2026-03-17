<?php

use App\Http\Controllers\ImportCSVUserController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/criar-usuario', [UserController::class, 'create'])->name('user.create');
Route::get('/index-usuario', [UserController::class, 'index'])->name('user.index');
Route::get('/visualizar-usuario/{user}', [UserController::class, 'show'])->name('user.show');

Route::get('/editar-usuario/{user}', [UserController::class, 'edit'])->name('user.edit');
Route::put('/update-usuario/{user}', [UserController::class, 'update'])->name('user.update');

Route::get('/editar-usuario-senha/{user}', [UserController::class, 'editSenha'])->name('user.edit-senha');
Route::put('/update-usuario-senha/{user}', [UserController::class, 'updateSenha'])->name('user.update-senha');

Route::post('/guardar-usuario', [UserController::class, 'store'])->name('user.store');

Route::delete('/del-usuario/{user}', [UserController::class, 'del'])->name('user.del');


Route::get('/gerar-pdf-usuario/{user}', [UserController::class, 'generatePDF'])->name('user.generate-pdf');
Route::get('/gerar-pdf-usuarios', [UserController::class, 'generatePDFUsers'])->name('user.generate-pdf-users');
Route::get('/gerar-csv-usuarios', [UserController::class, 'generateCSVUsers'])->name('user.generate-csv-users');

Route::post('/importar-csv-usuarios', [ImportCSVUserController::class, 'importCSVUsers'])->name('user.import-csv-users');
