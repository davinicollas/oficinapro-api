<?php

use App\Http\Controllers\OficinaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Exibe o formulário de login.
Route::get('/login', function () {
    return view('login');
});

// Exibe o formulário de cadastro de usuário.
Route::get('/cadastro', function () {
    return view('cadastro');
});

// Exibe o formulário de cadastro de oficina.
Route::get('/cadastrarOficina', function () {
    return view('cadastrarOficina');
});

// Exibe o formulario de edicao da oficina do usuario autenticado.
Route::get('/editarOficina', function () {
    return view('editarOficina');
});

// Telas do painel renderizadas pelo controlador da oficina.
Route::get('/', [OficinaController::class, 'dashboard'])->name('dashboard');
Route::get('/dashboard', [OficinaController::class, 'dashboard'])->name('dashboard.inicio');
Route::get('/dashboard/ordens', [OficinaController::class, 'ordens'])->name('dashboard.ordens');
Route::get('/dashboard/ordens/detalhe', [OficinaController::class, 'detalheOrdem'])->name('dashboard.ordens.detalhe');
Route::get('/dashboard/clientes', [OficinaController::class, 'clientes'])->name('dashboard.clientes');
Route::get('/dashboard/veiculos', [OficinaController::class, 'veiculos'])->name('dashboard.veiculos');
Route::get('/dashboard/oficina', [OficinaController::class, 'oficina'])->name('dashboard.oficina');

