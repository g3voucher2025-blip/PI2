<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Paciente;
use App\Models\Convenio;
use App\Models\Leito;
use App\Models\Medicamento;
use App\Models\Procedimento;
use App\Models\EstoqueCategoria;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Criar permissões
        $permissions = [
            'ver-pacientes', 'criar-pacientes', 'editar-pacientes', 'excluir-pacientes',
            'ver-agendamentos', 'criar-agendamentos', 'editar-agendamentos',
            'ver-internacoes', 'criar-internacoes', 'editar-internacoes',
            'ver-prescricoes', 'criar-prescricoes',
            'ver-exames', 'criar-exames', 'editar-exames',
            'ver-faturas', 'criar-faturas',
            'ver-financeiro', 'gerenciar-financeiro',
            'ver-estoque', 'gerenciar-estoque',
            'ver-relatorios', 'gerenciar-configuracoes',
            'ver-usuarios', 'criar-usuarios', 'editar-usuarios', 'excluir-usuarios',
            'ver-auditoria', 'exportar-auditoria',
            'gerenciar-permissoes',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Criar roles
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $medicoRole = Role::firstOrCreate(['name' => 'medico']);
        $enfermeiroRole = Role::firstOrCreate(['name' => 'enfermeiro']);
        $recepcaoRole = Role::firstOrCreate(['name' => 'recepcao']);
        $farmaciaRole = Role::firstOrCreate(['name' => 'farmacia']);
        $financeiroRole = Role::firstOrCreate(['name' => 'financeiro']);

        // Atribuir permissões aos roles
        $adminRole->syncPermissions(Permission::all());
        
        $medicoRole->givePermissionTo([
            'ver-pacientes', 'criar-pacientes', 'editar-pacientes',
            'ver-agendamentos', 'criar-agendamentos',
            'ver-internacoes', 'criar-internacoes', 'editar-internacoes',
            'ver-prescricoes', 'criar-prescricoes',
            'ver-exames', 'criar-exames', 'editar-exames',
        ]);

        $enfermeiroRole->givePermissionTo([
            'ver-pacientes', 'ver-internacoes', 'ver-prescricoes',
        ]);

        $recepcaoRole->givePermissionTo([
            'ver-pacientes', 'criar-pacientes', 'editar-pacientes',
            'ver-agendamentos', 'criar-agendamentos', 'editar-agendamentos',
        ]);

        $farmaciaRole->givePermissionTo([
            'ver-prescricoes', 'ver-estoque', 'gerenciar-estoque',
        ]);

        $financeiroRole->givePermissionTo([
            'ver-faturas', 'criar-faturas', 'ver-financeiro', 'gerenciar-financeiro',
        ]);

        // Criar usuários (se não existirem)
        $admin = User::firstOrCreate(
            ['email' => 'admin@hospital.com'],
            [
            'name' => 'Administrador',
            'email' => 'admin@hospital.com',
            'password' => Hash::make('password'),
            'cpf' => '00000000000',
            'ativo' => true,
            ]
        );
        if (!$admin->hasRole('admin')) {
            $admin->assignRole($adminRole);
        }

        $medico = User::firstOrCreate(
            ['email' => 'medico@hospital.com'],
            [
            'name' => 'Dr. João Silva',
            'email' => 'medico@hospital.com',
            'password' => Hash::make('password'),
            'cpf' => '11111111111',
            'crm' => 'CRM123456',
            'especialidade' => 'Clínico Geral',
            'ativo' => true,
            ]
        );
        if (!$medico->hasRole('medico')) {
            $medico->assignRole($medicoRole);
        }

        $enfermeiro = User::firstOrCreate(
            ['email' => 'enfermeiro@hospital.com'],
            [
            'name' => 'Enfermeira Maria Santos',
            'email' => 'enfermeiro@hospital.com',
            'password' => Hash::make('password'),
            'cpf' => '22222222222',
            'coren' => 'COREN123456',
            'ativo' => true,
            ]
        );
        if (!$enfermeiro->hasRole('enfermeiro')) {
            $enfermeiro->assignRole($enfermeiroRole);
        }

        $recepcao = User::firstOrCreate(
            ['email' => 'recepcao@hospital.com'],
            [
            'name' => 'Recepcionista Ana',
            'email' => 'recepcao@hospital.com',
            'password' => Hash::make('password'),
            'cpf' => '33333333333',
            'ativo' => true,
            ]
        );
        if (!$recepcao->hasRole('recepcao')) {
            $recepcao->assignRole($recepcaoRole);
        }

        // Criar convênios
        Convenio::firstOrCreate(
            ['cnpj' => '12.345.678/0001-90'],
            [
                'nome' => 'Unimed',
                'codigo_ans' => '123456',
                'telefone' => '(11) 1234-5678',
                'ativo' => true,
            ]
        );

        Convenio::firstOrCreate(
            ['cnpj' => '98.765.432/0001-10'],
            [
                'nome' => 'Amil',
                'codigo_ans' => '654321',
                'telefone' => '(11) 9876-5432',
                'ativo' => true,
            ]
        );

        // Criar leitos
        for ($i = 1; $i <= 20; $i++) {
            Leito::firstOrCreate(
                ['numero' => 'LEITO-' . str_pad($i, 3, '0', STR_PAD_LEFT)],
                [
                    'ala' => $i <= 10 ? 'A' : 'B',
                    'tipo' => $i <= 5 ? 'UTI' : 'Enfermaria',
                    'status' => 'Disponível',
                    'ativo' => true,
                ]
            );
        }

        // Criar medicamentos
        $medicamentos = [
            ['nome' => 'Dipirona', 'principio_ativo' => 'Dipirona Sódica', 'apresentacao' => '500mg', 'controlado' => false],
            ['nome' => 'Paracetamol', 'principio_ativo' => 'Paracetamol', 'apresentacao' => '750mg', 'controlado' => false],
            ['nome' => 'Amoxicilina', 'principio_ativo' => 'Amoxicilina', 'apresentacao' => '500mg', 'controlado' => false],
            ['nome' => 'Morfina', 'principio_ativo' => 'Morfina', 'apresentacao' => '10mg', 'controlado' => true],
        ];

        foreach ($medicamentos as $med) {
            Medicamento::firstOrCreate(['nome' => $med['nome']], $med);
        }

        // Criar procedimentos
        Procedimento::firstOrCreate(['codigo_tuss' => '31001016'], ['nome' => 'Consulta Médica', 'tipo' => 'Consulta', 'valor' => 150.00]);
        Procedimento::firstOrCreate(['codigo_tuss' => '40301010'], ['nome' => 'Hemograma Completo', 'tipo' => 'Exame', 'valor' => 50.00]);
        Procedimento::firstOrCreate(['codigo_tuss' => '31001017'], ['nome' => 'Retorno Médico', 'tipo' => 'Consulta', 'valor' => 100.00]);

        // Criar categorias de estoque
        EstoqueCategoria::firstOrCreate(['nome' => 'Medicamentos']);
        EstoqueCategoria::firstOrCreate(['nome' => 'Materiais Médicos']);
        EstoqueCategoria::firstOrCreate(['nome' => 'Equipamentos']);
    }
}

