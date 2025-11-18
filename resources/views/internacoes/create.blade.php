@extends('layouts.app')

@section('title', 'Nova Internação')

@section('content')
<div class="row">
    <div class="col-12">
        <h1><i class="bi bi-bed"></i> Nova Internação</h1>
    </div>
</div>

<div class="card mt-4">
    <div class="card-body">
        <form method="POST" action="{{ route('internacoes.store') }}">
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
                    <label for="leito_id" class="form-label">Leito *</label>
                    <select class="form-select" id="leito_id" name="leito_id" required>
                        <option value="">Selecione o leito</option>
                        @foreach($leitos as $leito)
                            <option value="{{ $leito->id }}">{{ $leito->numero }} - {{ $leito->tipo }} ({{ $leito->ala }})</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="medico_responsavel_id" class="form-label">Médico Responsável *</label>
                    <select class="form-select" id="medico_responsavel_id" name="medico_responsavel_id" required>
                        <option value="">Selecione o médico</option>
                        @foreach($medicos as $medico)
                            <option value="{{ $medico->id }}">{{ $medico->name }} - {{ $medico->crm }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="cid" class="form-label">CID</label>
                    <input type="text" class="form-control" id="cid" name="cid" placeholder="Ex: A00.0">
                </div>
            </div>
            <div class="row">
                <div class="col-12 mb-3">
                    <label for="diagnostico" class="form-label">Diagnóstico *</label>
                    <textarea class="form-control" id="diagnostico" name="diagnostico" rows="4" required></textarea>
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
                    <a href="{{ route('internacoes.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Cancelar
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

