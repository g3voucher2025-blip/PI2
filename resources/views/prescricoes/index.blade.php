@extends('layouts.app')

@section('title', 'Prescrições')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-prescription"></i> Prescrições</h1>
    <a href="{{ route('prescricoes.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Nova Prescrição
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Paciente</th>
                        <th>Médico</th>
                        <th>Tipo</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($prescricoes as $prescricao)
                        <tr>
                            <td>{{ $prescricao->data_prescricao->format('d/m/Y') }}</td>
                            <td>{{ $prescricao->paciente->nome_completo }}</td>
                            <td>{{ $prescricao->medico->name }}</td>
                            <td>{{ $prescricao->tipo }}</td>
                            <td>
                                <span class="badge bg-{{ $prescricao->status === 'Aplicada' ? 'success' : 'warning' }}">
                                    {{ $prescricao->status }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('prescricoes.show', $prescricao) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Nenhuma prescrição encontrada.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $prescricoes->links() }}
    </div>
</div>
@endsection

