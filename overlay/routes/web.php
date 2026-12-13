<?php

use App\Http\Controllers\AnexoController;
use App\Http\Controllers\OmController;
use App\Http\Controllers\PessoaController;
use App\Http\Controllers\SindicanciaController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/sindicancias');

Route::get('/sindicancias', [SindicanciaController::class, 'index'])->name('sindicancias.index');
Route::get('/sindicancias/nova', [SindicanciaController::class, 'create'])->name('sindicancias.create');
Route::post('/sindicancias/modelo', [SindicanciaController::class, 'modelo'])->name('sindicancias.modelo');
Route::post('/sindicancias', [SindicanciaController::class, 'store'])->name('sindicancias.store');
Route::get('/sindicancias/{sindicancia}', [SindicanciaController::class, 'show'])->name('sindicancias.show');
Route::get('/sindicancias/{sindicancia}/editar', [SindicanciaController::class, 'edit'])->name('sindicancias.edit');
Route::put('/sindicancias/{sindicancia}', [SindicanciaController::class, 'update'])->name('sindicancias.update');
Route::delete('/sindicancias/{sindicancia}', [SindicanciaController::class, 'destroy'])->name('sindicancias.destroy');
Route::post('/sindicancias/{sindicancia}/abertura', [SindicanciaController::class, 'abertura'])->name('sindicancias.abertura');

Route::post('/sindicancias/{sindicancia}/anexos', [AnexoController::class, 'store'])->name('anexos.store');
Route::get('/anexos/{anexo}/arquivo', [AnexoController::class, 'arquivo'])->name('anexos.arquivo');
Route::put('/anexos/{anexo}', [AnexoController::class, 'update'])->name('anexos.update');
Route::post('/anexos/{anexo}/mover', [AnexoController::class, 'mover'])->name('anexos.mover');
Route::delete('/anexos/{anexo}', [AnexoController::class, 'destroy'])->name('anexos.destroy');

Route::get('/pessoas', [PessoaController::class, 'index'])->name('pessoas.index');
Route::get('/pessoas/nova', [PessoaController::class, 'create'])->name('pessoas.create');
Route::post('/pessoas', [PessoaController::class, 'store'])->name('pessoas.store');
Route::get('/pessoas/{pessoa}/editar', [PessoaController::class, 'edit'])->name('pessoas.edit');
Route::put('/pessoas/{pessoa}', [PessoaController::class, 'update'])->name('pessoas.update');
Route::delete('/pessoas/{pessoa}', [PessoaController::class, 'destroy'])->name('pessoas.destroy');

Route::get('/oms', [OmController::class, 'index'])->name('oms.index');
Route::get('/oms/nova', [OmController::class, 'create'])->name('oms.create');
Route::post('/oms', [OmController::class, 'store'])->name('oms.store');
Route::get('/oms/{om}/editar', [OmController::class, 'edit'])->name('oms.edit');
Route::put('/oms/{om}', [OmController::class, 'update'])->name('oms.update');
Route::delete('/oms/{om}', [OmController::class, 'destroy'])->name('oms.destroy');
