<?php

use App\Http\Controllers\AppController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AppController::class, 'index']);
Route::put('/api/estado', [AppController::class, 'salvar']);
Route::post('/api/anexos', [AppController::class, 'anexoStore']);
Route::get('/api/anexos/{arquivo}', [AppController::class, 'anexoArquivo']);
