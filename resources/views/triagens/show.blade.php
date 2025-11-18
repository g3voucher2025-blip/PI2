@extends('layouts.app')

@section('title', 'Detalhes da Triagem')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-clipboard-heart"></i> Detalhes da Triagem</h1>
    <div>
        @if(!$triagem->atendimento_id)
            <form action="{{ route('triagens.iniciar-atendimento', $triagem) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-success" onclick="return confirm('Iniciar atendimento para este paciente?')">
                    <i class="bi bi-play-circle"></i> Iniciar Atendimento
                </button>
            </form>
        @endif
        <a href="{{ route('triagens.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Voltar
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">
                <h5><i class="bi bi-info-circle"></i> Dados da Triagem</h5>
            </div>
            <div class="card-body">
                <p><strong>Data/Hora:</strong> {{ $triagem->data_triagem->format('d/m/Y H:i:s') }}</p>
                <p><strong>Paciente:</strong> {{ $triagem->paciente->nome_completo ?? 'N/A' }}</p>
                <p><strong>Enfermeiro:</strong> {{ $triagem->enfermeiro->name ?? 'N/A' }}</p>
                <p><strong>Classificação de Risco:</strong> 
                    @php
                        $cores = [
                            'Vermelho' => 'danger',
                            'Laranja' => 'warning',
                            'Amarelo' => 'info',
                            'Verde' => 'success',
                            'Azul' => 'primary'
                        ];
                        $cor = $cores[$triagem->classificacao_risco] ?? 'secondary';
                    @endphp
                    <span class="badge bg-{{ $cor }}">{{ $triagem->classificacao_risco }}</span>
                </p>
                <p><strong>Queixa Principal:</strong><br>{{ $triagem->queixa_principal }}</p>
                @if($triagem->observacoes)
                    <p><strong>Observações:</strong><br>{{ $triagem->observacoes }}</p>
                @endif
                <p><strong>Status:</strong> 
                    @if($triagem->atendimento_id)
                        <span class="badge bg-success">Em Atendimento</span>
                    @else
                        <span class="badge bg-warning">Aguardando</span>
                    @endif
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">
                <h5><i class="bi bi-heart-pulse"></i> Sinais Vitais</h5>
            </div>
            <div class="card-body">
                @if($triagem->sinais_vitais)
                    <div class="row">
                        @if(isset($triagem->sinais_vitais['pressao_arterial']))
                            <div class="col-md-6 mb-3">
                                <strong>Pressão Arterial:</strong><br>
                                {{ $triagem->sinais_vitais['pressao_arterial'] }}
                            </div>
                        @endif
                        @if(isset($triagem->sinais_vitais['temperatura']))
                            <div class="col-md-6 mb-3">
                                <strong>Temperatura:</strong><br>
                                {{ $triagem->sinais_vitais['temperatura'] }}°C
                            </div>
                        @endif
                        @if(isset($triagem->sinais_vitais['frequencia_cardiaca']))
                            <div class="col-md-6 mb-3">
                                <strong>Frequência Cardíaca:</strong><br>
                                {{ $triagem->sinais_vitais['frequencia_cardiaca'] }} bpm
                            </div>
                        @endif
                        @if(isset($triagem->sinais_vitais['frequencia_respiratoria']))
                            <div class="col-md-6 mb-3">
                                <strong>Frequência Respiratória:</strong><br>
                                {{ $triagem->sinais_vitais['frequencia_respiratoria'] }} rpm
                            </div>
                        @endif
                        @if(isset($triagem->sinais_vitais['saturacao_oxigenio']))
                            <div class="col-md-6 mb-3">
                                <strong>Saturação de Oxigênio:</strong><br>
                                {{ $triagem->sinais_vitais['saturacao_oxigenio'] }}%
                            </div>
                        @endif
                        @if(isset($triagem->sinais_vitais['glicemia']))
                            <div class="col-md-6 mb-3">
                                <strong>Glicemia:</strong><br>
                                {{ $triagem->sinais_vitais['glicemia'] }} mg/dL
                            </div>
                        @endif
                    </div>
                @else
                    <p class="text-muted">Nenhum sinal vital registrado.</p>
                @endif
            </div>
        </div>

        @if($triagem->atendimento)
            <div class="card">
                <div class="card-header">
                    <h5><i class="bi bi-person-check"></i> Atendimento Associado</h5>
                </div>
                <div class="card-body">
                    <p><strong>Profissional:</strong> {{ $triagem->atendimento->profissional->name ?? 'N/A' }}</p>
                    <p><strong>Data:</strong> {{ $triagem->atendimento->data_atendimento->format('d/m/Y H:i') }}</p>
                    <p><strong>Status:</strong> 
                        <span class="badge bg-{{ $triagem->atendimento->status === 'Concluído' ? 'success' : ($triagem->atendimento->status === 'Em Andamento' ? 'warning' : 'danger') }}">
                            {{ $triagem->atendimento->status }}
                        </span>
                    </p>
                    <a href="{{ route('atendimentos.show', $triagem->atendimento) }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-eye"></i> Ver Atendimento
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

