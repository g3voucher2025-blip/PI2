@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h1><i class="bi bi-speedometer2"></i> Dashboard</h1>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-people"></i> Pacientes</h5>
                <h2>{{ $stats['pacientes_total'] ?? 0 }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-calendar-check"></i> Agendamentos Hoje</h5>
                <h2>{{ $stats['agendamentos_hoje'] ?? 0 }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-bed"></i> Internados</h5>
                <h2>{{ $stats['internados'] ?? 0 }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-hospital"></i> Leitos Disponíveis</h5>
                <h2>{{ $stats['leitos_disponiveis'] ?? 0 }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-calendar-event"></i> Agendamentos de Hoje</h5>
            </div>
            <div class="card-body">
                @if($agendamentos_hoje->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Hora</th>
                                    <th>Paciente</th>
                                    <th>Profissional</th>
                                    <th>Tipo</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($agendamentos_hoje as $agendamento)
                                    <tr>
                                        <td>{{ $agendamento->data_hora->format('H:i') }}</td>
                                        <td>{{ $agendamento->paciente->nome_completo }}</td>
                                        <td>{{ $agendamento->profissional->name }}</td>
                                        <td>{{ $agendamento->tipo }}</td>
                                        <td>
                                            <span class="badge bg-{{ $agendamento->status === 'Concluído' ? 'success' : 'primary' }}">
                                                {{ $agendamento->status }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">Nenhum agendamento para hoje.</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-pie-chart"></i> Status dos Leitos</h5>
            </div>
            <div class="card-body">
                @forelse($leitos_status as $status)
                    <div class="d-flex justify-content-between mb-2">
                        <span>{{ $status->status ?? 'N/A' }}</span>
                        <strong>{{ $status->total ?? 0 }}</strong>
                    </div>
                @empty
                    <p class="text-muted">Nenhum leito cadastrado.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

