<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EquipamentoController;
use App\Http\Controllers\EmprestimoController;

// Redireciona a raiz (/) para /login
Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth.session')->group(function () {
    Route::get('/painel', [EquipamentoController::class, 'index'])->name('painel');
    Route::get('/equipamento/criar', [EquipamentoController::class, 'create'])->name('equipamento.create');
    Route::post('/equipamento', [EquipamentoController::class, 'store'])->name('equipamento.store');
    Route::get('/equipamento/{equipamento}/editar', [EquipamentoController::class, 'edit'])->name('equipamento.edit');
    Route::put('/equipamento/{equipamento}', [EquipamentoController::class, 'update'])->name('equipamento.update');
    Route::delete('/equipamento/{equipamento}', [EquipamentoController::class, 'destroy'])->name('equipamento.destroy');
    
    Route::get('/equipamento/{equipamento}/emprestar', [EmprestimoController::class, 'criar'])->name('emprestimo.criar');
    Route::post('/equipamento/{equipamento}/emprestar', [EmprestimoController::class, 'emprestar'])->name('emprestimo.emprestar');
    Route::post('/equipamento/{equipamento}/devolver', [EmprestimoController::class, 'devolver'])->name('emprestimo.devolver');
});