<?php

namespace App\Http\Controllers;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Http\Request;

class PermissaoController extends Controller
{
    public function index()
    {
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all()->groupBy(function($permission) {
            return explode('-', $permission->name)[0] ?? 'outros';
        });
        
        return view('permissoes.index', compact('roles', 'permissions'));
    }

    public function storeRole(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:roles,name',
        ]);

        $role = Role::create($validated);

        // Registrar na auditoria
        try {
            \App\Models\AuditoriaLog::create([
                'usuario_id' => auth()->id(),
                'acao' => 'CREATE',
                'modelo' => Role::class,
                'modelo_id' => $role->id,
                'dados_anteriores' => null,
                'dados_novos' => json_encode($role->getAttributes()),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        } catch (\Exception $e) {
            \Log::error('Erro ao registrar auditoria: ' . $e->getMessage());
        }

        return redirect()->route('permissoes.index')->with('success', 'Role criada com sucesso!');
    }

    public function updateRolePermissions(Request $request, Role $role)
    {
        $validated = $request->validate([
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role->syncPermissions($validated['permissions'] ?? []);

        return redirect()->route('permissoes.index')->with('success', 'Permissões atualizadas com sucesso!');
    }

    public function destroyRole(Role $role)
    {
        $dadosAnteriores = $role->getAttributes();
        $roleId = $role->id;
        $role->delete();

        // Registrar na auditoria
        try {
            \App\Models\AuditoriaLog::create([
                'usuario_id' => auth()->id(),
                'acao' => 'DELETE',
                'modelo' => Role::class,
                'modelo_id' => $roleId,
                'dados_anteriores' => json_encode($dadosAnteriores),
                'dados_novos' => null,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        } catch (\Exception $e) {
            \Log::error('Erro ao registrar auditoria: ' . $e->getMessage());
        }

        return redirect()->route('permissoes.index')->with('success', 'Role removida com sucesso!');
    }
}

