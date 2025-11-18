@extends('layouts.app')

@section('title', 'Prescrição')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-prescription"></i> Prescrição</h1>
    <a href="{{ route('prescricoes.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Voltar
    </a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-info-circle"></i> Dados da Prescrição</h5>
            </div>
            <div class="card-body">
                <p><strong>Paciente:</strong> {{ $prescricao->paciente->nome_completo }}</p>
                <p><strong>Médico:</strong> {{ $prescricao->medico->name }}</p>
                <p><strong>Data:</strong> {{ $prescricao->data_prescricao->format('d/m/Y') }}</p>
                <p><strong>Tipo:</strong> {{ $prescricao->tipo }}</p>
                <p><strong>Status:</strong> 
                    <span class="badge bg-{{ $prescricao->status === 'Aplicada' ? 'success' : 'warning' }}">
                        {{ $prescricao->status }}
                    </span>
                </p>
                @if($prescricao->internacao)
                    <p><strong>Internação:</strong> Leito {{ $prescricao->internacao->leito->numero }}</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-list-ul"></i> Itens da Prescrição</h5>
            </div>
            <div class="card-body">
                @if($prescricao->itens->count() > 0)
                    @foreach($prescricao->itens as $item)
                        <div class="border-bottom pb-2 mb-2">
                            <p><strong>{{ $item->medicamento->nome }}</strong></p>
                            <p><strong>Posologia:</strong> {{ $item->posologia }}</p>
                            <p><strong>Quantidade:</strong> {{ $item->quantidade }}</p>
                            @if($item->via_administracao)
                                <p><strong>Via:</strong> {{ $item->via_administracao }}</p>
                            @endif
                            <p><strong>Status:</strong> 
                                <span class="badge bg-{{ $item->status === 'Aplicado' ? 'success' : 'warning' }}">
                                    {{ $item->status }}
                                </span>
                            </p>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted">Nenhum item na prescrição.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

