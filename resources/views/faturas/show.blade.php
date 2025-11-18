@extends('layouts.app')

@section('title', 'Fatura')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-receipt"></i> Fatura - {{ $fatura->numero_guia }}</h1>
    <a href="{{ route('faturas.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Voltar
    </a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-info-circle"></i> Dados da Fatura</h5>
            </div>
            <div class="card-body">
                <p><strong>Número da Guia:</strong> {{ $fatura->numero_guia }}</p>
                <p><strong>Paciente:</strong> {{ $fatura->paciente->nome_completo }}</p>
                <p><strong>Convênio:</strong> {{ $fatura->convenio->nome ?? 'Particular' }}</p>
                <p><strong>Tipo de Guia:</strong> {{ $fatura->tipo_guia }}</p>
                <p><strong>Valor Total:</strong> R$ {{ number_format($fatura->valor_total, 2, ',', '.') }}</p>
                <p><strong>Status:</strong> 
                    <span class="badge bg-{{ $fatura->status === 'Paga' ? 'success' : 'warning' }}">
                        {{ $fatura->status }}
                    </span>
                </p>
                @if($fatura->data_autorizacao)
                    <p><strong>Data Autorização:</strong> {{ $fatura->data_autorizacao->format('d/m/Y') }}</p>
                @endif
                @if($fatura->senha_autorizacao)
                    <p><strong>Senha Autorização:</strong> {{ $fatura->senha_autorizacao }}</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-exclamation-triangle"></i> Glosas</h5>
            </div>
            <div class="card-body">
                @if($fatura->glosas->count() > 0)
                    @foreach($fatura->glosas as $glosa)
                        <div class="border-bottom pb-2 mb-2">
                            <p><strong>Motivo:</strong> {{ $glosa->motivo }}</p>
                            <p><strong>Valor Glosado:</strong> R$ {{ number_format($glosa->valor_glosado, 2, ',', '.') }}</p>
                            <p><strong>Status:</strong> 
                                <span class="badge bg-{{ $glosa->status === 'Aceita' ? 'success' : 'warning' }}">
                                    {{ $glosa->status }}
                                </span>
                            </p>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted">Nenhuma glosa registrada.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

