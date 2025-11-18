@extends('layouts.app')

@section('title', 'Agendamento')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-calendar-check"></i> Agendamento</h1>
    <a href="{{ route('agendamentos.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Voltar
    </a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-info-circle"></i> Dados do Agendamento</h5>
            </div>
            <div class="card-body">
                <p><strong>Paciente:</strong> {{ $agendamento->paciente->nome_completo }}</p>
                <p><strong>Profissional:</strong> {{ $agendamento->profissional->name }}</p>
                <p><strong>Data/Hora:</strong> {{ $agendamento->data_hora->format('d/m/Y H:i') }}</p>
                <p><strong>Tipo:</strong> {{ $agendamento->tipo }}</p>
                <p><strong>Status:</strong> 
                    <span class="badge bg-{{ $agendamento->status === 'Concluído' ? 'success' : 'primary' }}">
                        {{ $agendamento->status }}
                    </span>
                </p>
                @if($agendamento->convenio)
                    <p><strong>Convênio:</strong> {{ $agendamento->convenio->nome }}</p>
                @endif
                @if($agendamento->sala)
                    <p><strong>Sala:</strong> {{ $agendamento->sala }}</p>
                @endif
                @if($agendamento->observacoes)
                    <p><strong>Observações:</strong> {{ $agendamento->observacoes }}</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-gear"></i> Alterar Status</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('agendamentos.status', $agendamento) }}">
                    @csrf
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="Agendado" {{ $agendamento->status === 'Agendado' ? 'selected' : '' }}>Agendado</option>
                            <option value="Confirmado" {{ $agendamento->status === 'Confirmado' ? 'selected' : '' }}>Confirmado</option>
                            <option value="Em Atendimento" {{ $agendamento->status === 'Em Atendimento' ? 'selected' : '' }}>Em Atendimento</option>
                            <option value="Concluído" {{ $agendamento->status === 'Concluído' ? 'selected' : '' }}>Concluído</option>
                            <option value="Cancelado" {{ $agendamento->status === 'Cancelado' ? 'selected' : '' }}>Cancelado</option>
                            <option value="Faltou" {{ $agendamento->status === 'Faltou' ? 'selected' : '' }}>Faltou</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Atualizar Status
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

