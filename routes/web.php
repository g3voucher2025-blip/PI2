<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\AgendamentoController;
use App\Http\Controllers\InternacaoController;
use App\Http\Controllers\PrescricaoController;
use App\Http\Controllers\ExameController;
use App\Http\Controllers\FaturaController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuditoriaController;
use App\Http\Controllers\PermissaoController;
use App\Http\Controllers\TriagemController;
use App\Http\Controllers\AtendimentoController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Pacientes
    Route::resource('pacientes', PacienteController::class);

    // Agendamentos
    Route::resource('agendamentos', AgendamentoController::class);
    Route::post('/agendamentos/{agendamento}/status', [AgendamentoController::class, 'updateStatus'])->name('agendamentos.status');

    // Internações
    Route::resource('internacoes', InternacaoController::class);
    Route::post('/internacoes/{internacao}/alta', [InternacaoController::class, 'darAlta'])->name('internacoes.alta');

    // Prescrições
    Route::resource('prescricoes', PrescricaoController::class);

    // Exames
    Route::resource('exames', ExameController::class);
    Route::post('/exames/{exame}/resultado', [ExameController::class, 'atualizarResultado'])->name('exames.resultado');

    // Faturas
    Route::resource('faturas', FaturaController::class);

    // Triagem e Fila de Atendimento
    Route::get('triagens/fila', [TriagemController::class, 'fila'])->name('triagens.fila');
    Route::post('triagens/{triagem}/iniciar-atendimento', [TriagemController::class, 'iniciarAtendimento'])->name('triagens.iniciar-atendimento');
    Route::resource('triagens', TriagemController::class);

    // Atendimentos
    Route::get('atendimentos/fila', [AtendimentoController::class, 'fila'])->name('atendimentos.fila');
    Route::post('atendimentos/{atendimento}/concluir', [AtendimentoController::class, 'concluir'])->name('atendimentos.concluir');
    Route::resource('atendimentos', AtendimentoController::class);

    // Gestão de Usuários (apenas admin)
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);
        Route::get('permissoes', [PermissaoController::class, 'index'])->name('permissoes.index');
        Route::post('permissoes/roles', [PermissaoController::class, 'storeRole'])->name('permissoes.roles.store');
        Route::put('permissoes/roles/{role}/permissions', [PermissaoController::class, 'updateRolePermissions'])->name('permissoes.roles.permissions');
        Route::delete('permissoes/roles/{role}', [PermissaoController::class, 'destroyRole'])->name('permissoes.roles.destroy');
        Route::get('auditoria', [AuditoriaController::class, 'index'])->name('auditoria.index');
        Route::get('auditoria/{auditoriaLog}', [AuditoriaController::class, 'show'])->name('auditoria.show');
        Route::get('auditoria/exportar/csv', [AuditoriaController::class, 'exportar'])->name('auditoria.exportar');
    });
});

