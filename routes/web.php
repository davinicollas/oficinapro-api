<?php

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

// Exibe a página inicial do site.
Route::get('/', function () {
    return view('welcome');
});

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

