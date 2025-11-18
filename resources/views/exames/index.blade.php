@extends('layouts.app')

@section('title', 'Exames')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-clipboard-pulse"></i> Exames</h1>
    <a href="{{ route('exames.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Novo Exame
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Data Solicitação</th>
                        <th>Paciente</th>
                        <th>Tipo</th>
                        <th>Exame</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($exames as $exame)
                        <tr>
                            <td>{{ $exame->data_solicitacao->format('d/m/Y') }}</td>
                            <td>{{ $exame->paciente->nome_completo }}</td>
                            <td>{{ $exame->tipo }}</td>
                            <td>{{ $exame->nome_exame }}</td>
                            <td>
                                <span class="badge bg-{{ $exame->status === 'Finalizado' ? 'success' : 'primary' }}">
                                    {{ $exame->status }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('exames.show', $exame) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Nenhum exame encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $exames->links() }}
    </div>
</div>
@endsection

