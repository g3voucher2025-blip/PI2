@extends('layouts.app')

@section('title', 'Detalhes do Atendimento')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-hospital"></i> Detalhes do Atendimento</h1>
    <div>
        @if($atendimento->status === 'Em Andamento')
            <a href="{{ route('atendimentos.edit', $atendimento) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Editar
            </a>
            <form action="{{ route('atendimentos.concluir', $atendimento) }}" method="POST" class="d-inline" onsubmit="return confirm('Concluir este atendimento?')">
                @csrf
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-circle"></i> Concluir
                </button>
            </form>
        @endif
        <a href="{{ route('atendimentos.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Voltar
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">
                <h5><i class="bi bi-info-circle"></i> Dados do Atendimento</h5>
            </div>
            <div class="card-body">
                <p><strong>Data/Hora:</strong> {{ $atendimento->data_atendimento->format('d/m/Y H:i:s') }}</p>
                <p><strong>Paciente:</strong> {{ $atendimento->paciente->nome_completo ?? 'N/A' }}</p>
                <p><strong>Profissional:</strong> {{ $atendimento->profissional->name ?? 'N/A' }}</p>
                <p><strong>Tipo:</strong> {{ $atendimento->tipo }}</p>
                <p><strong>Status:</strong> 
                    <span class="badge bg-{{ $atendimento->status === 'Concluído' ? 'success' : ($atendimento->status === 'Em Andamento' ? 'warning' : 'danger') }}">
                        {{ $atendimento->status }}
                    </span>
                </p>
                @if($atendimento->convenio)
                    <p><strong>Convênio:</strong> {{ $atendimento->convenio->nome }}</p>
                @endif
                @if($atendimento->agendamento)
                    <p><strong>Agendamento:</strong> {{ $atendimento->agendamento->data_hora->format('d/m/Y H:i') }}</p>
                @endif
            </div>
        </div>
    </div>

    @if($atendimento->triagem)
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">
                <h5><i class="bi bi-clipboard-heart"></i> Triagem Associada</h5>
            </div>
            <div class="card-body">
                <p><strong>Classificação:</strong> 
                    <span class="badge bg-{{ $atendimento->triagem->classificacao_risco === 'Vermelho' ? 'danger' : ($atendimento->triagem->classificacao_risco === 'Laranja' ? 'warning' : 'primary') }}">
                        {{ $atendimento->triagem->classificacao_risco }}
                    </span>
                </p>
                <p><strong>Enfermeiro:</strong> {{ $atendimento->triagem->enfermeiro->name ?? 'N/A' }}</p>
                <p><strong>Data:</strong> {{ $atendimento->triagem->data_triagem->format('d/m/Y H:i') }}</p>
                <a href="{{ route('triagens.show', $atendimento->triagem) }}" class="btn btn-sm btn-info">
                    <i class="bi bi-eye"></i> Ver Triagem
                </a>
            </div>
        </div>
    </div>
    @endif
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <h5><i class="bi bi-file-text"></i> Registro Clínico</h5>
            </div>
            <div class="card-body">
                @if($atendimento->queixa_principal)
                    <h6>Queixa Principal:</h6>
                    <p>{{ $atendimento->queixa_principal }}</p>
                @endif

                @if($atendimento->anamnese)
                    <h6>Anamnese:</h6>
                    <p>{{ $atendimento->anamnese }}</p>
                @endif

                @if($atendimento->exame_fisico)
                    <h6>Exame Físico:</h6>
                    <p>{{ $atendimento->exame_fisico }}</p>
                @endif

                @if($atendimento->cid)
                    <h6>CID:</h6>
                    <p>{{ $atendimento->cid }}</p>
                @endif

                @if($atendimento->conduta)
                    <h6>Conduta:</h6>
                    <p>{{ $atendimento->conduta }}</p>
                @endif

                @if(!$atendimento->queixa_principal && !$atendimento->anamnese && !$atendimento->exame_fisico && !$atendimento->conduta)
                    <p class="text-muted">Nenhum registro clínico cadastrado ainda.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

