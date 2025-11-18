@extends('layouts.app')

@section('title', 'Fila de Atendimento')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-list-ul"></i> Fila de Atendimento - Triagem</h1>
    <div>
        <a href="{{ route('triagens.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Voltar
        </a>
        <a href="{{ route('triagens.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nova Triagem
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-warning text-dark">
                <h5><i class="bi bi-hourglass-split"></i> Aguardando Atendimento ({{ $triagens->count() }})</h5>
            </div>
            <div class="card-body">
                @forelse($triagens as $triagem)
                    <div class="card mb-3 border-{{ $triagem->classificacao_risco === 'Vermelho' ? 'danger' : ($triagem->classificacao_risco === 'Laranja' ? 'warning' : 'primary') }}">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6>{{ $triagem->paciente->nome_completo ?? 'N/A' }}</h6>
                                    <p class="mb-1"><strong>Queixa:</strong> {{ Str::limit($triagem->queixa_principal, 100) }}</p>
                                    <p class="mb-1"><small class="text-muted">Triagem: {{ $triagem->data_triagem->format('d/m/Y H:i') }} por {{ $triagem->enfermeiro->name ?? 'N/A' }}</small></p>
                                    @if($triagem->sinais_vitais)
                                        <p class="mb-0">
                                            <small>
                                                @if(isset($triagem->sinais_vitais['temperatura']))
                                                    Temp: {{ $triagem->sinais_vitais['temperatura'] }}°C |
                                                @endif
                                                @if(isset($triagem->sinais_vitais['pressao_arterial']))
                                                    PA: {{ $triagem->sinais_vitais['pressao_arterial'] }} |
                                                @endif
                                                @if(isset($triagem->sinais_vitais['frequencia_cardiaca']))
                                                    FC: {{ $triagem->sinais_vitais['frequencia_cardiaca'] }} bpm
                                                @endif
                                            </small>
                                        </p>
                                    @endif
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-{{ $triagem->classificacao_risco === 'Vermelho' ? 'danger' : ($triagem->classificacao_risco === 'Laranja' ? 'warning' : 'primary') }} fs-6 mb-2">
                                        {{ $triagem->classificacao_risco }}
                                    </span>
                                    <br>
                                    <form action="{{ route('triagens.iniciar-atendimento', $triagem) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="bi bi-play-circle"></i> Iniciar Atendimento
                                        </button>
                                    </form>
                                    <a href="{{ route('triagens.show', $triagem) }}" class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-muted">Nenhuma triagem aguardando atendimento.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5><i class="bi bi-activity"></i> Em Atendimento ({{ $atendimentosEmAndamento->count() }})</h5>
            </div>
            <div class="card-body">
                @forelse($atendimentosEmAndamento as $atendimento)
                    <div class="card mb-2">
                        <div class="card-body p-2">
                            <h6 class="mb-1">{{ $atendimento->paciente->nome_completo ?? 'N/A' }}</h6>
                            <p class="mb-1 small">{{ $atendimento->profissional->name ?? 'N/A' }}</p>
                            <p class="mb-0 small text-muted">{{ $atendimento->data_atendimento->format('H:i') }}</p>
                            <a href="{{ route('atendimentos.show', $atendimento) }}" class="btn btn-sm btn-primary mt-1 w-100">
                                <i class="bi bi-eye"></i> Ver
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-muted small">Nenhum atendimento em andamento.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

