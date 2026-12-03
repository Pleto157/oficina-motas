<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PaginaPublicaController;
use App\Http\Controllers\TipoServicoController;
use App\Http\Controllers\ServicoController;
use App\Http\Controllers\MarcacaoController;
use Illuminate\Support\Facades\Route;

// Área Pública (Guest)
Route::get('/', [PaginaPublicaController::class, 'index'])->name('home');
Route::get('/categorias', [PaginaPublicaController::class, 'tipos'])->name('publico.tipos');
Route::get('/categorias/{tipoServico}', [PaginaPublicaController::class, 'detalheTipo'])->name('publico.tipo.detalhe');
Route::get('/servicos/{servico}', [PaginaPublicaController::class, 'detalheServico'])->name('publico.servico.detalhe');
Route::get('/contactos', [PaginaPublicaController::class, 'contactos'])->name('publico.contactos');
Route::post('/contactos', [PaginaPublicaController::class, 'enviarContacto'])->name('publico.contactos.enviar');

// Redirecionamento do dashboard padrão do Breeze para a home ou marcações
Route::get('/dashboard', function () {
    return redirect()->route('home');
})->middleware(['auth'])->name('dashboard');

// Área Autenticada (Clientes e Admin)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/marcacoes', [MarcacaoController::class, 'index'])->name('marcacoes.index');
    Route::post('/servicos/{servico}/marcar', [MarcacaoController::class, 'store'])->name('marcacoes.store');
});

// Área Reservada Exclusiva a Administradores
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('tipos', TipoServicoController::class)->except(['show']);
    Route::resource('servicos', ServicoController::class)->except(['show']);
    Route::patch('/marcacoes/{marcacao}/estado', [MarcacaoController::class, 'atualizarEstado'])->name('marcacoes.estado');
});

require __DIR__.'/auth.php';