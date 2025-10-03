<?php

use Illuminate\Support\Facades\Route;


// Rota inicial -> chama a view "welcome"
Route::get('/', function () {
    return view('welcome');
});

// Rota para a página inicial/index
Route::get('/index', function () {
    return view('index');
});

// Rota para o formulário
Route::get('/formulario', function () {
    return view('formulario');
});

// Rota para a tabela
Route::get('/tabela', function () {
    return view('tabela');
});

Route::get('/', function () {
    return view('welcome');
});
