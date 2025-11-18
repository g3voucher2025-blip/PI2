@extends('layouts.app')

@section('title', 'Nova Prescrição')

@section('content')
<div class="row">
    <div class="col-12">
        <h1><i class="bi bi-prescription"></i> Nova Prescrição</h1>
    </div>
</div>

<div class="card mt-4">
    <div class="card-body">
        <form method="POST" action="{{ route('prescricoes.store') }}" id="prescricaoForm">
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
                    <label for="internacao_id" class="form-label">Internação (Opcional)</label>
                    <select class="form-select" id="internacao_id" name="internacao_id">
                        <option value="">Não vinculado a internação</option>
                        @foreach($internacoes as $internacao)
                            <option value="{{ $internacao->id }}">{{ $internacao->paciente->nome_completo }} - Leito {{ $internacao->leito->numero }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="tipo" class="form-label">Tipo *</label>
                    <select class="form-select" id="tipo" name="tipo" required>
                        <option value="Medicação">Medicação</option>
                        <option value="Dieta">Dieta</option>
                        <option value="Exame">Exame</option>
                        <option value="Procedimento">Procedimento</option>
                    </select>
                </div>
            </div>

            <h5 class="mt-4">Itens da Prescrição</h5>
            <div id="itensContainer">
                <div class="item-prescricao border p-3 mb-3">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Medicamento *</label>
                            <select class="form-select medicamento-select" name="itens[0][medicamento_id]" required>
                                <option value="">Selecione</option>
                                @foreach($medicamentos as $medicamento)
                                    <option value="{{ $medicamento->id }}">{{ $medicamento->nome }} - {{ $medicamento->apresentacao }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Posologia *</label>
                            <input type="text" class="form-control" name="itens[0][posologia]" placeholder="Ex: 1 comprimido" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Quantidade *</label>
                            <input type="number" class="form-control" name="itens[0][quantidade]" min="1" value="1" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Via Administração</label>
                            <input type="text" class="form-control" name="itens[0][via_administracao]" placeholder="Ex: Oral">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Frequência (dias)</label>
                            <input type="number" class="form-control" name="itens[0][frequencia_dias]" value="1" min="1">
                        </div>
                    </div>
                </div>
            </div>

            <button type="button" class="btn btn-secondary mb-3" onclick="adicionarItem()">
                <i class="bi bi-plus-circle"></i> Adicionar Item
            </button>

            <div class="row">
                <div class="col-12 mb-3">
                    <label for="observacoes" class="form-label">Observações</label>
                    <textarea class="form-control" id="observacoes" name="observacoes" rows="3"></textarea>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Salvar Prescrição
                    </button>
                    <a href="{{ route('prescricoes.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Cancelar
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
let itemIndex = 1;

function adicionarItem() {
    const container = document.getElementById('itensContainer');
    const novoItem = document.createElement('div');
    novoItem.className = 'item-prescricao border p-3 mb-3';
    novoItem.innerHTML = `
        <div class="d-flex justify-content-between mb-2">
            <strong>Item ${itemIndex + 1}</strong>
            <button type="button" class="btn btn-sm btn-danger" onclick="this.closest('.item-prescricao').remove()">
                <i class="bi bi-trash"></i> Remover
            </button>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Medicamento *</label>
                <select class="form-select medicamento-select" name="itens[${itemIndex}][medicamento_id]" required>
                    <option value="">Selecione</option>
                    @foreach($medicamentos as $medicamento)
                        <option value="{{ $medicamento->id }}">{{ $medicamento->nome }} - {{ $medicamento->apresentacao }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Posologia *</label>
                <input type="text" class="form-control" name="itens[${itemIndex}][posologia]" placeholder="Ex: 1 comprimido" required>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Quantidade *</label>
                <input type="number" class="form-control" name="itens[${itemIndex}][quantidade]" min="1" value="1" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Via Administração</label>
                <input type="text" class="form-control" name="itens[${itemIndex}][via_administracao]" placeholder="Ex: Oral">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Frequência (dias)</label>
                <input type="number" class="form-control" name="itens[${itemIndex}][frequencia_dias]" value="1" min="1">
            </div>
        </div>
    `;
    container.appendChild(novoItem);
    itemIndex++;
}
</script>
@endsection

