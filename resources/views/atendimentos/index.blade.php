@extends('layouts.app')

@section('title', 'Atendimentos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-hospital"></i> Atendimentos</h1>
    <div>
        <a href="{{ route('atendimentos.fila') }}" class="btn btn-warning">
            <i class="bi bi-list-ul"></i> Fila de Atendimento
        </a>
        <a href="{{ route('atendimentos.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Novo Atendimento
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        <h5><i class="bi bi-funnel"></i> Filtros</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('atendimentos.index') }}">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">Todos</option>
                        @foreach($status as $st)
                            <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>
                                {{ $st }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="tipo" class="form-label">Tipo</label>
                    <select class="form-select" id="tipo" name="tipo">
                        <option value="">Todos</option>
                        @foreach($tipos as $tipo)
                            <option value="{{ $tipo }}" {{ request('tipo') == $tipo ? 'selected' : '' }}>
                                {{ $tipo }}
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
                    <label for="profissional_id" class="form-label">Profissional</label>
                    <select class="form-select" id="profissional_id" name="profissional_id">
                        <option value="">Todos</option>
                        @foreach($profissionais as $profissional)
                            <option value="{{ $profissional->id }}" {{ request('profissional_id') == $profissional->id ? 'selected' : '' }}>
                                {{ $profissional->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label for="data_inicio" class="form-label">Data Início</label>
                    <input type="date" class="form-control" id="data_inicio" name="data_inicio" value="{{ request('data_inicio') }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="data_fim" class="form-label">Data Fim</label>
                    <input type="date" class="form-control" id="data_fim" name="data_fim" value="{{ request('data_fim') }}">
                </div>
                <div class="col-md-6 mb-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="bi bi-search"></i> Filtrar
                    </button>
                    <a href="{{ route('atendimentos.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Limpar
                    </a>
                </div>
            </div>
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
                        <th>Profissional</th>
                        <th>Tipo</th>
                        <th>Queixa Principal</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($atendimentos as $atendimento)
                        <tr>
                            <td>{{ $atendimento->data_atendimento->format('d/m/Y H:i') }}</td>
                            <td>{{ $atendimento->paciente->nome_completo ?? 'N/A' }}</td>
                            <td>{{ $atendimento->profissional->name ?? 'N/A' }}</td>
                            <td>{{ $atendimento->tipo }}</td>
                            <td>{{ Str::limit($atendimento->queixa_principal ?? 'N/A', 50) }}</td>
                            <td>
                                <span class="badge bg-{{ $atendimento->status === 'Concluído' ? 'success' : ($atendimento->status === 'Em Andamento' ? 'warning' : 'danger') }}">
                                    {{ $atendimento->status }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('atendimentos.show', $atendimento) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if($atendimento->status === 'Em Andamento')
                                    <a href="{{ route('atendimentos.edit', $atendimento) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('atendimentos.concluir', $atendimento) }}" method="POST" class="d-inline" onsubmit="return confirm('Concluir este atendimento?')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="bi bi-check-circle"></i> Concluir
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Nenhum atendimento encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $atendimentos->links() }}
    </div>
</div>
@endsection

