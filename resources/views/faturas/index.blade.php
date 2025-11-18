@extends('layouts.app')

@section('title', 'Faturas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-receipt"></i> Faturas</h1>
    <a href="{{ route('faturas.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Nova Fatura
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Número Guia</th>
                        <th>Paciente</th>
                        <th>Convênio</th>
                        <th>Tipo</th>
                        <th>Valor</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($faturas as $fatura)
                        <tr>
                            <td>{{ $fatura->numero_guia }}</td>
                            <td>{{ $fatura->paciente->nome_completo }}</td>
                            <td>{{ $fatura->convenio->nome ?? 'Particular' }}</td>
                            <td>{{ $fatura->tipo_guia }}</td>
                            <td>R$ {{ number_format($fatura->valor_total, 2, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-{{ $fatura->status === 'Paga' ? 'success' : 'warning' }}">
                                    {{ $fatura->status }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('faturas.show', $fatura) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Nenhuma fatura encontrada.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $faturas->links() }}
    </div>
</div>
@endsection

