@extends('layouts.app')

@section('title', 'Usuário: ' . $user->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-person"></i> {{ $user->name }}</h1>
    <div>
        <a href="{{ route('users.edit', $user) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Editar
        </a>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Voltar
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-info-circle"></i> Dados Pessoais</h5>
            </div>
            <div class="card-body">
                <p><strong>Nome:</strong> {{ $user->name }}</p>
                <p><strong>E-mail:</strong> {{ $user->email }}</p>
                @if($user->cpf)
                    <p><strong>CPF:</strong> {{ $user->cpf }}</p>
                @endif
                @if($user->crm)
                    <p><strong>CRM:</strong> {{ $user->crm }}</p>
                @endif
                @if($user->coren)
                    <p><strong>COREN:</strong> {{ $user->coren }}</p>
                @endif
                @if($user->especialidade)
                    <p><strong>Especialidade:</strong> {{ $user->especialidade }}</p>
                @endif
                <p><strong>Status:</strong> 
                    <span class="badge bg-{{ $user->ativo ? 'success' : 'danger' }}">
                        {{ $user->ativo ? 'Ativo' : 'Inativo' }}
                    </span>
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-shield-check"></i> Perfis e Permissões</h5>
            </div>
            <div class="card-body">
                <p><strong>Perfis (Roles):</strong></p>
                <ul>
                    @foreach($user->roles as $role)
                        <li><span class="badge bg-primary">{{ $role->name }}</span></li>
                    @endforeach
                </ul>
                <p class="mt-3"><strong>Permissões Diretas:</strong></p>
                <ul>
                    @forelse($user->permissions as $permission)
                        <li>{{ $permission->name }}</li>
                    @empty
                        <li class="text-muted">Nenhuma permissão direta</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

