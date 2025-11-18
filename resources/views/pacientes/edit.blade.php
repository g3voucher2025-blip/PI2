@extends('layouts.app')

@section('title', 'Editar Paciente')

@section('content')
<div class="row">
    <div class="col-12">
        <h1><i class="bi bi-person-gear"></i> Editar Paciente</h1>
    </div>
</div>

<div class="card mt-4">
    <div class="card-body">
        <form method="POST" action="{{ route('pacientes.update', $paciente) }}">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nome_completo" class="form-label">Nome Completo *</label>
                    <input type="text" class="form-control" id="nome_completo" name="nome_completo" value="{{ old('nome_completo', $paciente->nome_completo) }}" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="cpf" class="form-label">CPF *</label>
                    <input type="text" class="form-control" id="cpf" name="cpf" value="{{ old('cpf', $paciente->cpf) }}" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="data_nascimento" class="form-label">Data de Nascimento *</label>
                    <input type="date" class="form-control" id="data_nascimento" name="data_nascimento" value="{{ old('data_nascimento', $paciente->data_nascimento->format('Y-m-d')) }}" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label for="sexo" class="form-label">Sexo *</label>
                    <select class="form-select" id="sexo" name="sexo" required>
                        <option value="">Selecione</option>
                        <option value="M" {{ old('sexo', $paciente->sexo) == 'M' ? 'selected' : '' }}>Masculino</option>
                        <option value="F" {{ old('sexo', $paciente->sexo) == 'F' ? 'selected' : '' }}>Feminino</option>
                        <option value="O" {{ old('sexo', $paciente->sexo) == 'O' ? 'selected' : '' }}>Outro</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="telefone" class="form-label">Telefone *</label>
                    <input type="text" class="form-control" id="telefone" name="telefone" value="{{ old('telefone', $paciente->telefone) }}" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="celular" class="form-label">Celular</label>
                    <input type="text" class="form-control" id="celular" name="celular" value="{{ old('celular', $paciente->celular) }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $paciente->email) }}">
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Salvar
                    </button>
                    <a href="{{ route('pacientes.show', $paciente) }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Cancelar
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

