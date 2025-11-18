@extends('layouts.app')

@section('title', 'Pacientes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-people"></i> Pacientes</h1>
    <a href="{{ route('pacientes.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Novo Paciente
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nome</th>
                        <th>CPF</th>
                        <th>Data Nascimento</th>
                        <th>Telefone</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pacientes as $paciente)
                        <tr>
                            <td>{{ $paciente->codigo_paciente }}</td>
                            <td>{{ $paciente->nome_completo }}</td>
                            <td>{{ $paciente->cpf }}</td>
                            <td>{{ $paciente->data_nascimento->format('d/m/Y') }}</td>
                            <td>{{ $paciente->telefone }}</td>
                            <td>
                                <a href="{{ route('pacientes.show', $paciente) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('pacientes.edit', $paciente) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Nenhum paciente cadastrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $pacientes->links() }}
    </div>
</div>
@endsection

