<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Spatie\Permission\Models\Permission;

class AtualizarPermissoesAdmin extends Command
{
    protected $signature = 'admin:atualizar-permissoes';
    protected $description = 'Atualiza todas as permissões para o usuário admin';

    public function handle()
    {
        $admin = User::where('email', 'admin@hospital.com')->first();
        
        if (!$admin) {
            $this->error('Usuário admin não encontrado!');
            return 1;
        }

        $admin->syncPermissions(Permission::all());
        $this->info('Todas as permissões foram atribuídas ao admin com sucesso!');
        
        return 0;
    }
}

