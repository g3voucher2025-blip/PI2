@extends('layouts.app')

@section('title', 'Internação')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-bed"></i> Internação - {{ $internacao->paciente->nome_completo }}</h1>
    <div>
        @if($internacao->status === 'Internado')
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#altaModal">
                <i class="bi bi-check-circle"></i> Dar Alta
            </button>
        @endif
        <a href="{{ route('internacoes.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Voltar
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-info-circle"></i> Dados da Internação</h5>
            </div>
            <div class="card-body">
                <p><strong>Paciente:</strong> {{ $internacao->paciente->nome_completo }}</p>
                <p><strong>Leito:</strong> {{ $internacao->leito->numero }} - {{ $internacao->leito->tipo }}</p>
                <p><strong>Médico Responsável:</strong> {{ $internacao->medicoResponsavel->name }}</p>
                <p><strong>Data Internação:</strong> {{ $internacao->data_internacao->format('d/m/Y H:i') }}</p>
                @if($internacao->data_alta)
                    <p><strong>Data Alta:</strong> {{ $internacao->data_alta->format('d/m/Y H:i') }}</p>
                @endif
                <p><strong>Status:</strong> 
                    <span class="badge bg-{{ $internacao->status === 'Internado' ? 'warning' : 'success' }}">
                        {{ $internacao->status }}
                    </span>
                </p>
                <p><strong>Diagnóstico:</strong> {{ $internacao->diagnostico }}</p>
                @if($internacao->cid)
                    <p><strong>CID:</strong> {{ $internacao->cid }}</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-prescription"></i> Prescrições</h5>
            </div>
            <div class="card-body">
                @if($internacao->prescricoes->count() > 0)
                    @foreach($internacao->prescricoes as $prescricao)
                        <div class="border-bottom pb-2 mb-2">
                            <p><strong>{{ $prescricao->data_prescricao->format('d/m/Y') }}</strong></p>
                            <p>{{ $prescricao->tipo }}</p>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted">Nenhuma prescrição registrada.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal Alta -->
<div class="modal fade" id="altaModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('internacoes.alta', $internacao) }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Registrar Alta</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="data_alta" class="form-label">Data da Alta *</label>
                        <input type="datetime-local" class="form-control" id="data_alta" name="data_alta" required>
                    </div>
                    <div class="mb-3">
                        <label for="observacoes" class="form-label">Observações</label>
                        <textarea class="form-control" id="observacoes" name="observacoes" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">Confirmar Alta</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

