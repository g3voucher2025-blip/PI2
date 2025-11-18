<?php

namespace App\Http\Controllers;

use App\Models\Paciente;
use App\Models\Agendamento;
use App\Models\Internacao;
use App\Models\Leito;
use App\Models\Atendimento;
use App\Models\Fatura;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            $stats = [
                'pacientes_total' => Paciente::count() ?? 0,
                'agendamentos_hoje' => Agendamento::whereDate('data_hora', today())->count() ?? 0,
                'internados' => Internacao::where('status', 'Internado')->count() ?? 0,
                'leitos_disponiveis' => Leito::where('status', 'Disponível')->count() ?? 0,
                'atendimentos_hoje' => Atendimento::whereDate('data_atendimento', today())->count() ?? 0,
                'faturas_pendentes' => Fatura::where('status', 'Pendente')->count() ?? 0,
            ];

            $agendamentos_hoje = Agendamento::with(['paciente', 'profissional'])
                ->whereDate('data_hora', today())
                ->orderBy('data_hora')
                ->get();

            $leitos_status = Leito::select('status', DB::raw('count(*) as total'))
                ->groupBy('status')
                ->get();

            return view('dashboard', compact('stats', 'agendamentos_hoje', 'leitos_status'));
        } catch (\Exception $e) {
            // Se houver erro, retornar valores padrão
            $stats = [
                'pacientes_total' => 0,
                'agendamentos_hoje' => 0,
                'internados' => 0,
                'leitos_disponiveis' => 0,
                'atendimentos_hoje' => 0,
                'faturas_pendentes' => 0,
            ];
            $agendamentos_hoje = collect();
            $leitos_status = collect();
            
            return view('dashboard', compact('stats', 'agendamentos_hoje', 'leitos_status'));
        }
    }
}

