@extends('layouts.app')

@section('title', 'Auditoria e Logs')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-shield-lock"></i> Auditoria e Logs (LGPD)</h1>
    <a href="{{ route('auditoria.exportar', request()->all()) }}" class="btn btn-success">
        <i class="bi bi-download"></i> Exportar CSV
    </a>
</div>

<div class="card mb-4">
    <div class="card-header">
        <h5><i class="bi bi-funnel"></i> Filtros</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('auditoria.index') }}">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label for="usuario_id" class="form-label">Usuário</label>
                    <select class="form-select" id="usuario_id" name="usuario_id">
                        <option value="">Todos</option>
                        @foreach($usuarios as $usuario)
                            <option value="{{ $usuario->id }}" {{ request('usuario_id') == $usuario->id ? 'selected' : '' }}>
                                {{ $usuario->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="acao" class="form-label">Ação</label>
                    <select class="form-select" id="acao" name="acao">
                        <option value="">Todas</option>
                        @foreach($acoes as $acao)
                            <option value="{{ $acao }}" {{ request('acao') == $acao ? 'selected' : '' }}>
                                {{ $acao }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="modelo" class="form-label">Modelo</label>
                    <select class="form-select" id="modelo" name="modelo">
                        <option value="">Todos</option>
                        @foreach($modelos as $modelo)
                            <option value="{{ $modelo }}" {{ request('modelo') == $modelo ? 'selected' : '' }}>
                                {{ class_basename($modelo) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="data_inicio" class="form-label">Data Início</label>
                    <input type="date" class="form-control" id="data_inicio" name="data_inicio" value="{{ request('data_inicio') }}">
                </div>
            </div>
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label for="data_fim" class="form-label">Data Fim</label>
                    <input type="date" class="form-control" id="data_fim" name="data_fim" value="{{ request('data_fim') }}">
                </div>
                <div class="col-md-9 mb-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="bi bi-search"></i> Filtrar
                    </button>
                    <a href="{{ route('auditoria.index') }}" class="btn btn-secondary">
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
                        <th>Usuário</th>
                        <th>Ação</th>
                        <th>Modelo</th>
                        <th>ID Registro</th>
                        <th>IP</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td>{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                            <td>{{ $log->usuario->name ?? 'N/A' }}</td>
                            <td>
                                <span class="badge bg-{{ $log->acao === 'DELETE' ? 'danger' : ($log->acao === 'CREATE' ? 'success' : 'warning') }}">
                                    {{ $log->acao }}
                                </span>
                            </td>
                            <td>{{ class_basename($log->modelo) }}</td>
                            <td>{{ $log->modelo_id }}</td>
                            <td>{{ $log->ip_address }}</td>
                            <td>
                                <a href="{{ route('auditoria.show', $log) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i> Detalhes
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Nenhum log encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $logs->links() }}
    </div>
</div>
@endsection

