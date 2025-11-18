@extends('layouts.app')

@section('title', 'Agendamentos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-calendar-check"></i> Agendamentos</h1>
    <a href="{{ route('agendamentos.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Novo Agendamento
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Data/Hora</th>
                        <th>Paciente</th>
                        <th>Profissional</th>
                        <th>Tipo</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($agendamentos as $agendamento)
                        <tr>
                            <td>{{ $agendamento->data_hora->format('d/m/Y H:i') }}</td>
                            <td>{{ $agendamento->paciente->nome_completo }}</td>
                            <td>{{ $agendamento->profissional->name }}</td>
                            <td>{{ $agendamento->tipo }}</td>
                            <td>
                                <span class="badge bg-{{ $agendamento->status === 'Concluído' ? 'success' : 'primary' }}">
                                    {{ $agendamento->status }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('agendamentos.show', $agendamento) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Nenhum agendamento encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $agendamentos->links() }}
    </div>
</div>
@endsection

