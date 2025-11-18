@extends('layouts.app')

@section('title', 'Fila de Atendimento')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-list-ul"></i> Fila de Atendimento</h1>
    <div>
        <a href="{{ route('atendimentos.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Voltar
        </a>
        <a href="{{ route('triagens.fila') }}" class="btn btn-warning">
            <i class="bi bi-clipboard-heart"></i> Fila de Triagem
        </a>
        <a href="{{ route('atendimentos.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Novo Atendimento
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-warning text-dark">
                <h5><i class="bi bi-hourglass-split"></i> Atendimentos em Andamento ({{ $atendimentosEmAndamento->count() }})</h5>
            </div>
            <div class="card-body">
                @forelse($atendimentosEmAndamento as $atendimento)
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6>{{ $atendimento->paciente->nome_completo ?? 'N/A' }}</h6>
                                    <p class="mb-1"><strong>Profissional:</strong> {{ $atendimento->profissional->name ?? 'N/A' }}</p>
                                    @if($atendimento->queixa_principal)
                                        <p class="mb-1"><strong>Queixa:</strong> {{ Str::limit($atendimento->queixa_principal, 100) }}</p>
                                    @endif
                                    @if($atendimento->triagem)
                                        <p class="mb-1">
                                            <span class="badge bg-{{ $atendimento->triagem->classificacao_risco === 'Vermelho' ? 'danger' : ($atendimento->triagem->classificacao_risco === 'Laranja' ? 'warning' : 'primary') }}">
                                                {{ $atendimento->triagem->classificacao_risco }}
                                            </span>
                                        </p>
                                    @endif
                                    <p class="mb-0"><small class="text-muted">Início: {{ $atendimento->data_atendimento->format('d/m/Y H:i') }}</small></p>
                                </div>
                                <div class="text-end">
                                    <a href="{{ route('atendimentos.show', $atendimento) }}" class="btn btn-sm btn-primary mb-1">
                                        <i class="bi bi-eye"></i> Ver Detalhes
                                    </a>
                                    <br>
                                    <form action="{{ route('atendimentos.concluir', $atendimento) }}" method="POST" class="d-inline" onsubmit="return confirm('Concluir este atendimento?')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="bi bi-check-circle"></i> Concluir
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-muted">Nenhum atendimento em andamento.</p>
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-info text-white">
                <h5><i class="bi bi-clock-history"></i> Triagens Aguardando Atendimento ({{ $triagens->count() }})</h5>
            </div>
            <div class="card-body">
                @forelse($triagens as $triagem)
                    <div class="card mb-2 border-{{ $triagem->classificacao_risco === 'Vermelho' ? 'danger' : ($triagem->classificacao_risco === 'Laranja' ? 'warning' : 'primary') }}">
                        <div class="card-body p-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $triagem->paciente->nome_completo ?? 'N/A' }}</strong>
                                    <span class="badge bg-{{ $triagem->classificacao_risco === 'Vermelho' ? 'danger' : ($triagem->classificacao_risco === 'Laranja' ? 'warning' : 'primary') }} ms-2">
                                        {{ $triagem->classificacao_risco }}
                                    </span>
                                    <br>
                                    <small>{{ Str::limit($triagem->queixa_principal, 80) }}</small>
                                </div>
                                <a href="{{ route('atendimentos.create', ['triagem_id' => $triagem->id]) }}" class="btn btn-sm btn-success">
                                    <i class="bi bi-play-circle"></i> Iniciar Atendimento
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-muted small">Nenhuma triagem aguardando atendimento.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5><i class="bi bi-info-circle"></i> Informações</h5>
            </div>
            <div class="card-body">
                <p class="small mb-2"><strong>Total em Andamento:</strong> {{ $atendimentosEmAndamento->count() }}</p>
                <p class="small mb-2"><strong>Triagens Aguardando:</strong> {{ $triagens->count() }}</p>
                <hr>
                <p class="small mb-0">
                    <strong>Classificação de Risco:</strong><br>
                    <span class="badge bg-danger">Vermelho</span> - Emergência<br>
                    <span class="badge bg-warning">Laranja</span> - Muito Urgente<br>
                    <span class="badge bg-info">Amarelo</span> - Urgente<br>
                    <span class="badge bg-success">Verde</span> - Pouco Urgente<br>
                    <span class="badge bg-primary">Azul</span> - Não Urgente
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

