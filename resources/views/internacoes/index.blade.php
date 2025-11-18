@extends('layouts.app')

@section('title', 'Internações')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-bed"></i> Internações</h1>
    <a href="{{ route('internacoes.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Nova Internação
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Paciente</th>
                        <th>Leito</th>
                        <th>Médico Responsável</th>
                        <th>Data Internação</th>
                        <th>Diagnóstico</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($internacoes as $internacao)
                        <tr>
                            <td>{{ $internacao->paciente->nome_completo }}</td>
                            <td>{{ $internacao->leito->numero }}</td>
                            <td>{{ $internacao->medicoResponsavel->name }}</td>
                            <td>{{ $internacao->data_internacao->format('d/m/Y H:i') }}</td>
                            <td>{{ Str::limit($internacao->diagnostico, 50) }}</td>
                            <td>
                                <a href="{{ route('internacoes.show', $internacao) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Nenhuma internação ativa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $internacoes->links() }}
    </div>
</div>
@endsection

