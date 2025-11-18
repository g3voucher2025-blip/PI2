@extends('layouts.app')

@section('title', 'Novo Atendimento')

@section('content')
<div class="row">
    <div class="col-12">
        <h1><i class="bi bi-hospital"></i> Novo Atendimento</h1>
        @if($triagem)
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Atendimento iniciado a partir da triagem de <strong>{{ $triagem->paciente->nome_completo }}</strong>
                <span class="badge bg-{{ $triagem->classificacao_risco === 'Vermelho' ? 'danger' : ($triagem->classificacao_risco === 'Laranja' ? 'warning' : 'primary') }}">
                    {{ $triagem->classificacao_risco }}
                </span>
            </div>
        @endif
    </div>
</div>

<div class="card mt-4">
    <div class="card-body">
        <form method="POST" action="{{ route('atendimentos.store') }}">
            @csrf
            @if($triagem)
                <input type="hidden" name="triagem_id" value="{{ $triagem->id }}">
            @endif

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="paciente_id" class="form-label">Paciente *</label>
                    <select class="form-select @error('paciente_id') is-invalid @enderror" id="paciente_id" name="paciente_id" required {{ $triagem ? 'readonly' : '' }}>
                        <option value="">Selecione um paciente</option>
                        @foreach($pacientes as $paciente)
                            <option value="{{ $paciente->id }}" {{ old('paciente_id', $triagem ? $triagem->paciente_id : '') == $paciente->id ? 'selected' : '' }}>
                                {{ $paciente->nome_completo }} - CPF: {{ $paciente->cpf }}
                            </option>
                        @endforeach
                    </select>
                    @error('paciente_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="profissional_id" class="form-label">Profissional Responsável *</label>
                    <select class="form-select @error('profissional_id') is-invalid @enderror" id="profissional_id" name="profissional_id" required>
                        <option value="">Selecione um profissional</option>
                        @foreach($profissionais as $profissional)
                            <option value="{{ $profissional->id }}" {{ old('profissional_id', auth()->id()) == $profissional->id ? 'selected' : '' }}>
                                {{ $profissional->name }} - {{ $profissional->crm ?? $profissional->coren ?? '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('profissional_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="data_atendimento" class="form-label">Data/Hora do Atendimento *</label>
                    <input type="datetime-local" class="form-control @error('data_atendimento') is-invalid @enderror" id="data_atendimento" name="data_atendimento" value="{{ old('data_atendimento', now()->format('Y-m-d\TH:i')) }}" required>
                    @error('data_atendimento')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label for="tipo" class="form-label">Tipo de Atendimento *</label>
                    <select class="form-select @error('tipo') is-invalid @enderror" id="tipo" name="tipo" required>
                        @foreach($tipos as $tipo)
                            <option value="{{ $tipo }}" {{ old('tipo', $triagem ? 'Pronto Atendimento' : '') == $tipo ? 'selected' : '' }}>
                                {{ $tipo }}
                            </option>
                        @endforeach
                    </select>
                    @error('tipo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label for="convenio_id" class="form-label">Convênio</label>
                    <select class="form-select @error('convenio_id') is-invalid @enderror" id="convenio_id" name="convenio_id">
                        <option value="">Sem convênio</option>
                        @foreach($convenios as $convenio)
                            <option value="{{ $convenio->id }}" {{ old('convenio_id') == $convenio->id ? 'selected' : '' }}>
                                {{ $convenio->nome }}
                            </option>
                        @endforeach
                    </select>
                    @error('convenio_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            @if($triagem)
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="queixa_principal" class="form-label">Queixa Principal</label>
                        <textarea class="form-control @error('queixa_principal') is-invalid @enderror" id="queixa_principal" name="queixa_principal" rows="3">{{ old('queixa_principal', $triagem->queixa_principal) }}</textarea>
                        @error('queixa_principal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            @else
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="queixa_principal" class="form-label">Queixa Principal</label>
                        <textarea class="form-control @error('queixa_principal') is-invalid @enderror" id="queixa_principal" name="queixa_principal" rows="3">{{ old('queixa_principal') }}</textarea>
                        @error('queixa_principal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            @endif

            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="anamnese" class="form-label">Anamnese</label>
                    <textarea class="form-control @error('anamnese') is-invalid @enderror" id="anamnese" name="anamnese" rows="5">{{ old('anamnese') }}</textarea>
                    @error('anamnese')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="exame_fisico" class="form-label">Exame Físico</label>
                    <textarea class="form-control @error('exame_fisico') is-invalid @enderror" id="exame_fisico" name="exame_fisico" rows="5">{{ old('exame_fisico') }}</textarea>
                    @error('exame_fisico')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="cid" class="form-label">CID</label>
                    <input type="text" class="form-control @error('cid') is-invalid @enderror" id="cid" name="cid" placeholder="Ex: A00.0" value="{{ old('cid') }}" maxlength="10">
                    @error('cid')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-8 mb-3">
                    <label for="conduta" class="form-label">Conduta</label>
                    <textarea class="form-control @error('conduta') is-invalid @enderror" id="conduta" name="conduta" rows="3">{{ old('conduta') }}</textarea>
                    @error('conduta')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="agendamento_id" class="form-label">Agendamento (opcional)</label>
                    <select class="form-select @error('agendamento_id') is-invalid @enderror" id="agendamento_id" name="agendamento_id">
                        <option value="">Não vinculado a agendamento</option>
                        @foreach($agendamentos as $agendamento)
                            <option value="{{ $agendamento->id }}" {{ old('agendamento_id') == $agendamento->id ? 'selected' : '' }}>
                                {{ $agendamento->paciente->nome_completo }} - {{ $agendamento->data_hora->format('d/m/Y H:i') }}
                            </option>
                        @endforeach
                    </select>
                    @error('agendamento_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Salvar Atendimento
                    </button>
                    <a href="{{ route('atendimentos.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Cancelar
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

