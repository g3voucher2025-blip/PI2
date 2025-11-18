@extends('layouts.app')

@section('title', 'Novo Agendamento')

@section('content')
<div class="row">
    <div class="col-12">
        <h1><i class="bi bi-calendar-plus"></i> Novo Agendamento</h1>
    </div>
</div>

<div class="card mt-4">
    <div class="card-body">
        <form method="POST" action="{{ route('agendamentos.store') }}">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="paciente_id" class="form-label">Paciente *</label>
                    <select class="form-select" id="paciente_id" name="paciente_id" required>
                        <option value="">Selecione o paciente</option>
                        @foreach($pacientes as $paciente)
                            <option value="{{ $paciente->id }}">{{ $paciente->nome_completo }} - {{ $paciente->cpf }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="profissional_id" class="form-label">Profissional *</label>
                    <select class="form-select" id="profissional_id" name="profissional_id" required>
                        <option value="">Selecione o profissional</option>
                        @foreach($profissionais as $profissional)
                            <option value="{{ $profissional->id }}">{{ $profissional->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="data_hora" class="form-label">Data e Hora *</label>
                    <input type="datetime-local" class="form-control" id="data_hora" name="data_hora" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="tipo" class="form-label">Tipo *</label>
                    <select class="form-select" id="tipo" name="tipo" required>
                        <option value="Consulta">Consulta</option>
                        <option value="Retorno">Retorno</option>
                        <option value="Exame">Exame</option>
                        <option value="Urgência">Urgência</option>
                        <option value="Telemedicina">Telemedicina</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="convenio_id" class="form-label">Convênio</label>
                    <select class="form-select" id="convenio_id" name="convenio_id">
                        <option value="">Particular</option>
                        @foreach($convenios as $convenio)
                            <option value="{{ $convenio->id }}">{{ $convenio->nome }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-12 mb-3">
                    <label for="observacoes" class="form-label">Observações</label>
                    <textarea class="form-control" id="observacoes" name="observacoes" rows="3"></textarea>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Salvar
                    </button>
                    <a href="{{ route('agendamentos.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Cancelar
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

