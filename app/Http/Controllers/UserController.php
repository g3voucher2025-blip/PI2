<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->paginate(15);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'cpf' => 'nullable|string|unique:users,cpf',
            'crm' => 'nullable|string|unique:users,crm',
            'coren' => 'nullable|string|unique:users,coren',
            'especialidade' => 'nullable|string',
            'roles' => 'required|array|min:1',
            'roles.*' => 'exists:roles,id',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['ativo'] = true;

        $user = User::create($validated);

        // Atribuir roles
        $roles = Role::whereIn('id', $validated['roles'])->get();
        $user->syncRoles($roles);

        // Registrar na auditoria
        $this->registrarAuditoria('CREATE', User::class, $user->id, null, $user->getAttributes());

        return redirect()->route('users.index')->with('success', 'Usuário criado com sucesso!');
    }

    public function show(User $user)
    {
        $user->load('roles', 'permissions');
        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        $user->load('roles');
        return view('users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $dadosAnteriores = $user->getAttributes();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'cpf' => 'nullable|string|unique:users,cpf,' . $user->id,
            'crm' => 'nullable|string|unique:users,crm,' . $user->id,
            'coren' => 'nullable|string|unique:users,coren,' . $user->id,
            'especialidade' => 'nullable|string',
            'ativo' => 'boolean',
            'roles' => 'required|array|min:1',
            'roles.*' => 'exists:roles,id',
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        } else {
            $validated['password'] = Hash::make($validated['password']);
        }

        $user->update($validated);

        // Atualizar roles
        $roles = Role::whereIn('id', $validated['roles'])->get();
        $user->syncRoles($roles);

        // Registrar na auditoria
        $this->registrarAuditoria('UPDATE', User::class, $user->id, $dadosAnteriores, $user->getAttributes());

        return redirect()->route('users.index')->with('success', 'Usuário atualizado com sucesso!');
    }

    public function destroy(User $user)
    {
        $dadosAnteriores = $user->getAttributes();
        $user->delete();

        // Registrar na auditoria
        $this->registrarAuditoria('DELETE', User::class, $user->id, $dadosAnteriores, null);

        return redirect()->route('users.index')->with('success', 'Usuário removido com sucesso!');
    }

    private function registrarAuditoria($acao, $modelo, $modeloId, $dadosAnteriores, $dadosNovos)
    {
        try {
            \App\Models\AuditoriaLog::create([
                'usuario_id' => auth()->id(),
                'acao' => $acao,
                'modelo' => is_string($modelo) ? $modelo : (is_object($modelo) ? get_class($modelo) : $modelo),
                'modelo_id' => $modeloId,
                'dados_anteriores' => $dadosAnteriores ? json_encode($dadosAnteriores) : null,
                'dados_novos' => $dadosNovos ? json_encode($dadosNovos) : null,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        } catch (\Exception $e) {
            // Log erro mas não interrompe o fluxo
            \Log::error('Erro ao registrar auditoria: ' . $e->getMessage());
        }
    }
}

