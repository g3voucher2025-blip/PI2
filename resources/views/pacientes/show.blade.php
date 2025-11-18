@extends('layouts.app')

@section('title', 'Paciente: ' . $paciente->nome_completo)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-person"></i> {{ $paciente->nome_completo }}</h1>
    <div>
        <a href="{{ route('pacientes.edit', $paciente) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Editar
        </a>
        <a href="{{ route('pacientes.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Voltar
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-info-circle"></i> Dados Pessoais</h5>
            </div>
            <div class="card-body">
                <p><strong>Código:</strong> {{ $paciente->codigo_paciente }}</p>
                <p><strong>CPF:</strong> {{ $paciente->cpf }}</p>
                <p><strong>Data de Nascimento:</strong> {{ $paciente->data_nascimento->format('d/m/Y') }}</p>
                <p><strong>Sexo:</strong> {{ $paciente->sexo === 'M' ? 'Masculino' : ($paciente->sexo === 'F' ? 'Feminino' : 'Outro') }}</p>
                <p><strong>Telefone:</strong> {{ $paciente->telefone }}</p>
                @if($paciente->celular)
                    <p><strong>Celular:</strong> {{ $paciente->celular }}</p>
                @endif
                @if($paciente->email)
                    <p><strong>E-mail:</strong> {{ $paciente->email }}</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-file-medical"></i> Prontuário</h5>
            </div>
            <div class="card-body">
                @if($paciente->prontuario)
                    @if($paciente->prontuario->alergias)
                        <p><strong>Alergias:</strong> {{ $paciente->prontuario->alergias }}</p>
                    @endif
                    @if($paciente->prontuario->tipo_sanguineo)
                        <p><strong>Tipo Sanguíneo:</strong> {{ $paciente->prontuario->tipo_sanguineo }}</p>
                    @endif
                @else
                    <p class="text-muted">Prontuário ainda não preenchido.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-clock-history"></i> Evoluções</h5>
            </div>
            <div class="card-body">
                @if($paciente->evolucoes->count() > 0)
                    @foreach($paciente->evolucoes as $evolucao)
                        <div class="border-bottom pb-3 mb-3">
                            <p><strong>{{ $evolucao->created_at->format('d/m/Y H:i') }}</strong> - {{ $evolucao->profissional->name }}</p>
                            <p>{{ $evolucao->evolucao }}</p>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted">Nenhuma evolução registrada.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

