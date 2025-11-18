@extends('layouts.app')

@section('title', 'Nova Fatura')

@section('content')
<div class="row">
    <div class="col-12">
        <h1><i class="bi bi-receipt"></i> Nova Fatura</h1>
    </div>
</div>

<div class="card mt-4">
    <div class="card-body">
        <form method="POST" action="{{ route('faturas.store') }}">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="tipo_guia" class="form-label">Tipo de Guia *</label>
                    <select class="form-select" id="tipo_guia" name="tipo_guia" required>
                        <option value="Consulta">Consulta</option>
                        <option value="SP/SADT">SP/SADT</option>
                        <option value="Internação">Internação</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="atendimento_id" class="form-label">Atendimento</label>
                    <select class="form-select" id="atendimento_id" name="atendimento_id">
                        <option value="">Selecione um atendimento</option>
                        @foreach($atendimentos as $atendimento)
                            <option value="{{ $atendimento->id }}">
                                {{ $atendimento->paciente->nome_completo }} - {{ $atendimento->data_atendimento->format('d/m/Y') }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="internacao_id" class="form-label">Internação</label>
                    <select class="form-select" id="internacao_id" name="internacao_id">
                        <option value="">Selecione uma internação</option>
                        @foreach($internacoes as $internacao)
                            <option value="{{ $internacao->id }}">
                                {{ $internacao->paciente->nome_completo }} - Leito {{ $internacao->leito->numero }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Selecione um atendimento ou uma internação para gerar a fatura.
            </div>
            <div class="row">
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Gerar Fatura
                    </button>
                    <a href="{{ route('faturas.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Cancelar
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

