@extends('layouts.app')

@section('title', 'Gestão de Permissões')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-shield-check"></i> Gestão de Permissões e Roles</h1>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#novaRoleModal">
        <i class="bi bi-plus-circle"></i> Nova Role
    </button>
</div>

<div class="row">
    @foreach($roles as $role)
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5><i class="bi bi-person-badge"></i> {{ $role->name }}</h5>
                    <form method="POST" action="{{ route('permissoes.roles.destroy', $role) }}" onsubmit="return confirm('Tem certeza que deseja remover esta role?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('permissoes.roles.permissions', $role) }}">
                        @csrf
                        @method('PUT')
                        @foreach($permissions as $categoria => $perms)
                            <h6 class="mt-3">{{ ucfirst($categoria) }}</h6>
                            <div class="row">
                                @foreach($perms as $permission)
                                    <div class="col-md-6 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" 
                                                name="permissions[]" 
                                                value="{{ $permission->id }}" 
                                                id="perm_{{ $role->id }}_{{ $permission->id }}"
                                                {{ $role->permissions->contains($permission->id) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="perm_{{ $role->id }}_{{ $permission->id }}">
                                                {{ $permission->name }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                        <button type="submit" class="btn btn-primary mt-3">
                            <i class="bi bi-save"></i> Salvar Permissões
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>

<!-- Modal Nova Role -->
<div class="modal fade" id="novaRoleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('permissoes.roles.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Nova Role</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nome da Role *</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Criar Role</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

