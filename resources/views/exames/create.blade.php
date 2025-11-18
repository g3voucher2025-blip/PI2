@extends('layouts.app')

@section('title', 'Novo Exame')

@section('content')
<div class="row">
    <div class="col-12">
        <h1><i class="bi bi-clipboard-plus"></i> Novo Exame</h1>
    </div>
</div>

<div class="card mt-4">
    <div class="card-body">
        <form method="POST" action="{{ route('exames.store') }}">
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
                    <label for="tipo" class="form-label">Tipo *</label>
                    <select class="form-select" id="tipo" name="tipo" required>
                        <option value="Laboratório">Laboratório</option>
                        <option value="Imagem">Imagem</option>
                        <option value="Outro">Outro</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="nome_exame" class="form-label">Nome do Exame *</label>
                    <input type="text" class="form-control" id="nome_exame" name="nome_exame" required>
                </div>
            </div>
            <div class="row">
                <div class="col-12 mb-3">
                    <label for="observacoes_solicitacao" class="form-label">Observações da Solicitação</label>
                    <textarea class="form-control" id="observacoes_solicitacao" name="observacoes_solicitacao" rows="3"></textarea>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Salvar
                    </button>
                    <a href="{{ route('exames.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Cancelar
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

