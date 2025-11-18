@extends('layouts.app')

@section('title', 'Nova Triagem')

@section('content')
<div class="row">
    <div class="col-12">
        <h1><i class="bi bi-clipboard-heart"></i> Nova Triagem</h1>
    </div>
</div>

<div class="card mt-4">
    <div class="card-body">
        <form method="POST" action="{{ route('triagens.store') }}">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="paciente_id" class="form-label">Paciente *</label>
                    <select class="form-select @error('paciente_id') is-invalid @enderror" id="paciente_id" name="paciente_id" required>
                        <option value="">Selecione um paciente</option>
                        @foreach($pacientes as $paciente)
                            <option value="{{ $paciente->id }}" {{ old('paciente_id') == $paciente->id ? 'selected' : '' }}>
                                {{ $paciente->nome_completo }} - CPF: {{ $paciente->cpf }}
                            </option>
                        @endforeach
                    </select>
                    @error('paciente_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="enfermeiro_id" class="form-label">Enfermeiro Responsável *</label>
                    <select class="form-select @error('enfermeiro_id') is-invalid @enderror" id="enfermeiro_id" name="enfermeiro_id" required>
                        <option value="">Selecione um enfermeiro</option>
                        @foreach($enfermeiros as $enfermeiro)
                            <option value="{{ $enfermeiro->id }}" {{ old('enfermeiro_id', auth()->id()) == $enfermeiro->id ? 'selected' : '' }}>
                                {{ $enfermeiro->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('enfermeiro_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="queixa_principal" class="form-label">Queixa Principal *</label>
                    <textarea class="form-control @error('queixa_principal') is-invalid @enderror" id="queixa_principal" name="queixa_principal" rows="3" required>{{ old('queixa_principal') }}</textarea>
                    <small class="form-text text-muted">Mínimo 10 caracteres</small>
                    @error('queixa_principal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="classificacao_risco" class="form-label">Classificação de Risco (Manchester) *</label>
                    <select class="form-select @error('classificacao_risco') is-invalid @enderror" id="classificacao_risco" name="classificacao_risco" required>
                        <option value="">Selecione a classificação</option>
                        <option value="Vermelho" {{ old('classificacao_risco') == 'Vermelho' ? 'selected' : '' }}>Vermelho - Emergência</option>
                        <option value="Laranja" {{ old('classificacao_risco') == 'Laranja' ? 'selected' : '' }}>Laranja - Muito Urgente</option>
                        <option value="Amarelo" {{ old('classificacao_risco') == 'Amarelo' ? 'selected' : '' }}>Amarelo - Urgente</option>
                        <option value="Verde" {{ old('classificacao_risco') == 'Verde' ? 'selected' : '' }}>Verde - Pouco Urgente</option>
                        <option value="Azul" {{ old('classificacao_risco') == 'Azul' ? 'selected' : '' }}>Azul - Não Urgente</option>
                    </select>
                    @error('classificacao_risco')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <hr>
            <h5><i class="bi bi-heart-pulse"></i> Sinais Vitais</h5>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="pressao_arterial" class="form-label">Pressão Arterial</label>
                    <input type="text" class="form-control @error('pressao_arterial') is-invalid @enderror" id="pressao_arterial" name="pressao_arterial" placeholder="Ex: 120/80" value="{{ old('pressao_arterial') }}">
                    @error('pressao_arterial')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label for="temperatura" class="form-label">Temperatura (°C)</label>
                    <input type="number" step="0.1" class="form-control @error('temperatura') is-invalid @enderror" id="temperatura" name="temperatura" placeholder="Ex: 36.5" value="{{ old('temperatura') }}" min="30" max="45">
                    @error('temperatura')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label for="frequencia_cardiaca" class="form-label">Frequência Cardíaca (bpm)</label>
                    <input type="number" class="form-control @error('frequencia_cardiaca') is-invalid @enderror" id="frequencia_cardiaca" name="frequencia_cardiaca" placeholder="Ex: 75" value="{{ old('frequencia_cardiaca') }}" min="30" max="250">
                    @error('frequencia_cardiaca')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="frequencia_respiratoria" class="form-label">Frequência Respiratória (rpm)</label>
                    <input type="number" class="form-control @error('frequencia_respiratoria') is-invalid @enderror" id="frequencia_respiratoria" name="frequencia_respiratoria" placeholder="Ex: 16" value="{{ old('frequencia_respiratoria') }}" min="8" max="60">
                    @error('frequencia_respiratoria')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label for="saturacao_oxigenio" class="form-label">Saturação de Oxigênio (%)</label>
                    <input type="number" class="form-control @error('saturacao_oxigenio') is-invalid @enderror" id="saturacao_oxigenio" name="saturacao_oxigenio" placeholder="Ex: 98" value="{{ old('saturacao_oxigenio') }}" min="0" max="100">
                    @error('saturacao_oxigenio')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label for="glicemia" class="form-label">Glicemia (mg/dL)</label>
                    <input type="number" class="form-control @error('glicemia') is-invalid @enderror" id="glicemia" name="glicemia" placeholder="Ex: 90" value="{{ old('glicemia') }}" min="0" max="1000">
                    @error('glicemia')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="observacoes" class="form-label">Observações</label>
                    <textarea class="form-control @error('observacoes') is-invalid @enderror" id="observacoes" name="observacoes" rows="3">{{ old('observacoes') }}</textarea>
                    @error('observacoes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Salvar Triagem
                    </button>
                    <a href="{{ route('triagens.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Cancelar
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

