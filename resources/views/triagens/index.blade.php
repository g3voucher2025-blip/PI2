@extends('layouts.app')

@section('title', 'Triagens')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-clipboard-heart"></i> Triagens</h1>
    <div>
        <a href="{{ route('triagens.fila') }}" class="btn btn-warning">
            <i class="bi bi-list-ul"></i> Fila de Atendimento
        </a>
        <a href="{{ route('triagens.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nova Triagem
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        <h5><i class="bi bi-funnel"></i> Filtros</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('triagens.index') }}">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label for="classificacao_risco" class="form-label">Classificação de Risco</label>
                    <select class="form-select" id="classificacao_risco" name="classificacao_risco">
                        <option value="">Todas</option>
                        @foreach(['Vermelho', 'Laranja', 'Amarelo', 'Verde', 'Azul'] as $classificacao)
                            <option value="{{ $classificacao }}" {{ request('classificacao_risco') == $classificacao ? 'selected' : '' }}>
                                {{ $classificacao }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="paciente_id" class="form-label">Paciente</label>
                    <select class="form-select" id="paciente_id" name="paciente_id">
                        <option value="">Todos</option>
                        @foreach($pacientes as $paciente)
                            <option value="{{ $paciente->id }}" {{ request('paciente_id') == $paciente->id ? 'selected' : '' }}>
                                {{ $paciente->nome_completo }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="data_inicio" class="form-label">Data Início</label>
                    <input type="date" class="form-control" id="data_inicio" name="data_inicio" value="{{ request('data_inicio') }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="data_fim" class="form-label">Data Fim</label>
                    <input type="date" class="form-control" id="data_fim" name="data_fim" value="{{ request('data_fim') }}">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-search"></i> Filtrar
            </button>
            <a href="{{ route('triagens.index') }}" class="btn btn-secondary">
                <i class="bi bi-x-circle"></i> Limpar
            </a>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Data/Hora</th>
                        <th>Paciente</th>
                        <th>Classificação</th>
                        <th>Queixa Principal</th>
                        <th>Enfermeiro</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($triagens as $triagem)
                        <tr>
                            <td>{{ $triagem->data_triagem->format('d/m/Y H:i') }}</td>
                            <td>{{ $triagem->paciente->nome_completo ?? 'N/A' }}</td>
                            <td>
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
                            </td>
                            <td>{{ Str::limit($triagem->queixa_principal, 50) }}</td>
                            <td>{{ $triagem->enfermeiro->name ?? 'N/A' }}</td>
                            <td>
                                @if($triagem->atendimento_id)
                                    <span class="badge bg-success">Em Atendimento</span>
                                @else
                                    <span class="badge bg-warning">Aguardando</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('triagens.show', $triagem) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if(!$triagem->atendimento_id)
                                    <form action="{{ route('triagens.iniciar-atendimento', $triagem) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Iniciar atendimento para este paciente?')">
                                            <i class="bi bi-play-circle"></i> Iniciar
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Nenhuma triagem encontrada.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $triagens->links() }}
    </div>
</div>
@endsection

