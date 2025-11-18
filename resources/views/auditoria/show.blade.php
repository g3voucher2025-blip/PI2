@extends('layouts.app')

@section('title', 'Detalhes do Log de Auditoria')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-file-text"></i> Detalhes do Log de Auditoria</h1>
    <a href="{{ route('auditoria.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Voltar
    </a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-info-circle"></i> Informações Gerais</h5>
            </div>
            <div class="card-body">
                <p><strong>Data/Hora:</strong> {{ $auditoriaLog->created_at->format('d/m/Y H:i:s') }}</p>
                <p><strong>Usuário:</strong> {{ $auditoriaLog->usuario->name ?? 'N/A' }}</p>
                <p><strong>Ação:</strong> 
                    <span class="badge bg-{{ $auditoriaLog->acao === 'DELETE' ? 'danger' : ($auditoriaLog->acao === 'CREATE' ? 'success' : 'warning') }}">
                        {{ $auditoriaLog->acao }}
                    </span>
                </p>
                <p><strong>Modelo:</strong> {{ $auditoriaLog->modelo }}</p>
                <p><strong>ID do Registro:</strong> {{ $auditoriaLog->modelo_id }}</p>
                <p><strong>IP:</strong> {{ $auditoriaLog->ip_address }}</p>
                <p><strong>User Agent:</strong> {{ $auditoriaLog->user_agent }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-code-square"></i> Dados Alterados</h5>
            </div>
            <div class="card-body">
                @if($auditoriaLog->dados_anteriores)
                    <h6>Dados Anteriores:</h6>
                    <pre class="bg-light p-3 rounded">{{ json_encode(json_decode($auditoriaLog->dados_anteriores), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                @endif
                @if($auditoriaLog->dados_novos)
                    <h6 class="mt-3">Dados Novos:</h6>
                    <pre class="bg-light p-3 rounded">{{ json_encode(json_decode($auditoriaLog->dados_novos), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                @endif
                @if(!$auditoriaLog->dados_anteriores && !$auditoriaLog->dados_novos)
                    <p class="text-muted">Nenhum dado registrado (visualização ou ação sem alteração de dados).</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

