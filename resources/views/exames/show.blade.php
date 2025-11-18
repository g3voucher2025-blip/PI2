@extends('layouts.app')

@section('title', 'Exame')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-clipboard-pulse"></i> Exame - {{ $exame->nome_exame }}</h1>
    <a href="{{ route('exames.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Voltar
    </a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-info-circle"></i> Dados do Exame</h5>
            </div>
            <div class="card-body">
                <p><strong>Paciente:</strong> {{ $exame->paciente->nome_completo }}</p>
                <p><strong>Tipo:</strong> {{ $exame->tipo }}</p>
                <p><strong>Nome do Exame:</strong> {{ $exame->nome_exame }}</p>
                <p><strong>Data Solicitação:</strong> {{ $exame->data_solicitacao->format('d/m/Y H:i') }}</p>
                <p><strong>Solicitado por:</strong> {{ $exame->solicitadoPor->name }}</p>
                <p><strong>Status:</strong> 
                    <span class="badge bg-{{ $exame->status === 'Finalizado' ? 'success' : 'primary' }}">
                        {{ $exame->status }}
                    </span>
                </p>
                @if($exame->observacoes_solicitacao)
                    <p><strong>Observações:</strong> {{ $exame->observacoes_solicitacao }}</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-file-text"></i> Resultado</h5>
            </div>
            <div class="card-body">
                @if($exame->resultado)
                    <p>{{ $exame->resultado }}</p>
                    @if($exame->data_resultado)
                        <p class="text-muted small">Resultado em: {{ $exame->data_resultado->format('d/m/Y H:i') }}</p>
                    @endif
                @else
                    <form method="POST" action="{{ route('exames.resultado', $exame) }}">
                        @csrf
                        <div class="mb-3">
                            <label for="resultado" class="form-label">Resultado *</label>
                            <textarea class="form-control" id="resultado" name="resultado" rows="5" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="status" class="form-label">Status *</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="Em Coleta">Em Coleta</option>
                                <option value="Em Análise">Em Análise</option>
                                <option value="Finalizado">Finalizado</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Salvar Resultado
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

