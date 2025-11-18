@extends('layouts.app')

@section('title', 'Editar Atendimento')

@section('content')
<div class="row">
    <div class="col-12">
        <h1><i class="bi bi-hospital"></i> Editar Atendimento</h1>
    </div>
</div>

<div class="card mt-4">
    <div class="card-body">
        <form method="POST" action="{{ route('atendimentos.update', $atendimento) }}">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="paciente_id" class="form-label">Paciente *</label>
                    <input type="text" class="form-control" value="{{ $atendimento->paciente->nome_completo ?? 'N/A' }}" readonly>
                    <input type="hidden" name="paciente_id" value="{{ $atendimento->paciente_id }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="profissional_id" class="form-label">Profissional Responsável *</label>
                    <select class="form-select @error('profissional_id') is-invalid @enderror" id="profissional_id" name="profissional_id" required>
                        <option value="">Selecione um profissional</option>
                        @foreach($profissionais as $profissional)
                            <option value="{{ $profissional->id }}" {{ old('profissional_id', $atendimento->profissional_id) == $profissional->id ? 'selected' : '' }}>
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
                    <input type="datetime-local" class="form-control @error('data_atendimento') is-invalid @enderror" id="data_atendimento" name="data_atendimento" value="{{ old('data_atendimento', $atendimento->data_atendimento->format('Y-m-d\TH:i')) }}" required>
                    @error('data_atendimento')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label for="tipo" class="form-label">Tipo de Atendimento *</label>
                    <select class="form-select @error('tipo') is-invalid @enderror" id="tipo" name="tipo" required>
                        @foreach($tipos as $tipo)
                            <option value="{{ $tipo }}" {{ old('tipo', $atendimento->tipo) == $tipo ? 'selected' : '' }}>
                                {{ $tipo }}
                            </option>
                        @endforeach
                    </select>
                    @error('tipo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label for="status" class="form-label">Status *</label>
                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                        @foreach($status as $st)
                            <option value="{{ $st }}" {{ old('status', $atendimento->status) == $st ? 'selected' : '' }}>
                                {{ $st }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="queixa_principal" class="form-label">Queixa Principal</label>
                    <textarea class="form-control @error('queixa_principal') is-invalid @enderror" id="queixa_principal" name="queixa_principal" rows="3">{{ old('queixa_principal', $atendimento->queixa_principal) }}</textarea>
                    @error('queixa_principal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="anamnese" class="form-label">Anamnese</label>
                    <textarea class="form-control @error('anamnese') is-invalid @enderror" id="anamnese" name="anamnese" rows="5">{{ old('anamnese', $atendimento->anamnese) }}</textarea>
                    @error('anamnese')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="exame_fisico" class="form-label">Exame Físico</label>
                    <textarea class="form-control @error('exame_fisico') is-invalid @enderror" id="exame_fisico" name="exame_fisico" rows="5">{{ old('exame_fisico', $atendimento->exame_fisico) }}</textarea>
                    @error('exame_fisico')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="cid" class="form-label">CID</label>
                    <input type="text" class="form-control @error('cid') is-invalid @enderror" id="cid" name="cid" placeholder="Ex: A00.0" value="{{ old('cid', $atendimento->cid) }}" maxlength="10">
                    @error('cid')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-8 mb-3">
                    <label for="conduta" class="form-label">Conduta</label>
                    <textarea class="form-control @error('conduta') is-invalid @enderror" id="conduta" name="conduta" rows="3">{{ old('conduta', $atendimento->conduta) }}</textarea>
                    @error('conduta')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Salvar Alterações
                    </button>
                    <a href="{{ route('atendimentos.show', $atendimento) }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Cancelar
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

