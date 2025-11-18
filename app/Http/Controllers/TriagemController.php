<?php

namespace App\Http\Controllers;

use App\Models\Triagem;
use App\Models\Paciente;
use App\Models\User;
use App\Models\Atendimento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TriagemController extends Controller
{
    public function index(Request $request)
    {
        $query = Triagem::with(['paciente', 'enfermeiro', 'atendimento'])
            ->orderBy('data_triagem', 'desc');

        // Filtros
        if ($request->filled('classificacao_risco')) {
            $query->where('classificacao_risco', $request->classificacao_risco);
        }

        if ($request->filled('paciente_id')) {
            $query->where('paciente_id', $request->paciente_id);
        }

        if ($request->filled('data_inicio')) {
            $query->whereDate('data_triagem', '>=', $request->data_inicio);
        }

        if ($request->filled('data_fim')) {
            $query->whereDate('data_triagem', '<=', $request->data_fim);
        }

        $triagens = $query->paginate(20);
        $pacientes = Paciente::where('ativo', true)->get();
        $classificacoes = ['Vermelho', 'Laranja', 'Amarelo', 'Verde', 'Azul'];

        return view('triagens.index', compact('triagens', 'pacientes', 'classificacoes'));
    }

    public function fila()
    {
        // Fila ordenada por prioridade (Manchester): Vermelho > Laranja > Amarelo > Verde > Azul
        $ordemPrioridade = ['Vermelho' => 1, 'Laranja' => 2, 'Amarelo' => 3, 'Verde' => 4, 'Azul' => 5];
        
        $triagens = Triagem::with(['paciente', 'enfermeiro'])
            ->whereNull('atendimento_id') // Apenas triagens sem atendimento
            ->orderByRaw("FIELD(classificacao_risco, 'Vermelho', 'Laranja', 'Amarelo', 'Verde', 'Azul')")
            ->orderBy('data_triagem', 'asc')
            ->get();

        $atendimentosEmAndamento = Atendimento::with(['paciente', 'profissional', 'triagem'])
            ->where('status', 'Em Andamento')
            ->where('tipo', 'Pronto Atendimento')
            ->orderBy('data_atendimento', 'asc')
            ->get();

        return view('triagens.fila', compact('triagens', 'atendimentosEmAndamento', 'ordemPrioridade'));
    }

    public function create()
    {
        $pacientes = Paciente::where('ativo', true)->get();
        $enfermeiros = User::where('ativo', true)
            ->role('enfermeiro')
            ->get();
        $classificacoes = ['Vermelho', 'Laranja', 'Amarelo', 'Verde', 'Azul'];

        return view('triagens.create', compact('pacientes', 'enfermeiros', 'classificacoes'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'paciente_id' => 'required|exists:pacientes,id',
                'enfermeiro_id' => 'required|exists:users,id',
                'classificacao_risco' => 'required|in:Vermelho,Laranja,Amarelo,Verde,Azul',
                'queixa_principal' => 'required|string|min:10|max:1000',
                'pressao_arterial' => 'nullable|string|max:20',
                'temperatura' => 'nullable|numeric|min:30|max:45',
                'frequencia_cardiaca' => 'nullable|integer|min:30|max:250',
                'frequencia_respiratoria' => 'nullable|integer|min:8|max:60',
                'saturacao_oxigenio' => 'nullable|integer|min:0|max:100',
                'glicemia' => 'nullable|integer|min:0|max:1000',
                'observacoes' => 'nullable|string|max:2000',
            ], [
                'paciente_id.required' => 'O paciente é obrigatório.',
                'paciente_id.exists' => 'Paciente selecionado não existe ou foi removido.',
                'enfermeiro_id.required' => 'O enfermeiro responsável é obrigatório.',
                'enfermeiro_id.exists' => 'Enfermeiro selecionado não existe ou foi removido.',
                'classificacao_risco.required' => 'A classificação de risco é obrigatória.',
                'classificacao_risco.in' => 'Classificação de risco inválida. Use: Vermelho, Laranja, Amarelo, Verde ou Azul.',
                'queixa_principal.required' => 'A queixa principal é obrigatória.',
                'queixa_principal.min' => 'A queixa principal deve ter no mínimo 10 caracteres.',
                'queixa_principal.max' => 'A queixa principal deve ter no máximo 1000 caracteres.',
                'temperatura.numeric' => 'A temperatura deve ser um número.',
                'temperatura.min' => 'A temperatura deve ser no mínimo 30°C.',
                'temperatura.max' => 'A temperatura deve ser no máximo 45°C.',
                'frequencia_cardiaca.integer' => 'A frequência cardíaca deve ser um número inteiro.',
                'frequencia_cardiaca.min' => 'A frequência cardíaca deve ser no mínimo 30 bpm.',
                'frequencia_cardiaca.max' => 'A frequência cardíaca deve ser no máximo 250 bpm.',
                'frequencia_respiratoria.integer' => 'A frequência respiratória deve ser um número inteiro.',
                'frequencia_respiratoria.min' => 'A frequência respiratória deve ser no mínimo 8 rpm.',
                'frequencia_respiratoria.max' => 'A frequência respiratória deve ser no máximo 60 rpm.',
                'saturacao_oxigenio.integer' => 'A saturação de oxigênio deve ser um número inteiro.',
                'saturacao_oxigenio.min' => 'A saturação de oxigênio deve ser entre 0% e 100%.',
                'saturacao_oxigenio.max' => 'A saturação de oxigênio deve ser entre 0% e 100%.',
                'glicemia.integer' => 'A glicemia deve ser um número inteiro.',
                'glicemia.min' => 'A glicemia deve ser entre 0 e 1000 mg/dL.',
                'glicemia.max' => 'A glicemia deve ser entre 0 e 1000 mg/dL.',
            ]);

            // Preparar sinais vitais
            $sinaisVitais = [];
            if ($request->filled('pressao_arterial')) {
                $sinaisVitais['pressao_arterial'] = $request->pressao_arterial;
            }
            if ($request->filled('temperatura')) {
                $sinaisVitais['temperatura'] = $request->temperatura;
            }
            if ($request->filled('frequencia_cardiaca')) {
                $sinaisVitais['frequencia_cardiaca'] = $request->frequencia_cardiaca;
            }
            if ($request->filled('frequencia_respiratoria')) {
                $sinaisVitais['frequencia_respiratoria'] = $request->frequencia_respiratoria;
            }
            if ($request->filled('saturacao_oxigenio')) {
                $sinaisVitais['saturacao_oxigenio'] = $request->saturacao_oxigenio;
            }
            if ($request->filled('glicemia')) {
                $sinaisVitais['glicemia'] = $request->glicemia;
            }

            $validated['sinais_vitais'] = $sinaisVitais;
            $validated['data_triagem'] = now();

            $triagem = Triagem::create($validated);

            return redirect()->route('triagens.show', $triagem)->with('success', 'Triagem registrada com sucesso!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erro ao registrar triagem: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Triagem $triagem)
    {
        $triagem->load(['paciente', 'enfermeiro', 'atendimento']);
        return view('triagens.show', compact('triagem'));
    }

    public function edit(Triagem $triagem)
    {
        // Triagens geralmente não são editáveis após criadas
        return redirect()->route('triagens.show', $triagem)->with('info', 'Triagens não podem ser editadas após criadas.');
    }

    public function update(Request $request, Triagem $triagem)
    {
        // Triagens geralmente não são editáveis após criadas
        return redirect()->route('triagens.show', $triagem)->with('info', 'Triagens não podem ser editadas após criadas.');
    }

    public function destroy(Triagem $triagem)
    {
        try {
            if ($triagem->atendimento_id) {
                return redirect()->back()->with('error', 'Não é possível remover uma triagem que possui atendimento associado.');
            }

            DB::beginTransaction();

            $triagem->delete();

            DB::commit();

            return redirect()->route('triagens.index')->with('success', 'Triagem removida com sucesso!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erro ao remover triagem: ' . $e->getMessage());
        }
    }

    public function iniciarAtendimento(Triagem $triagem)
    {
        try {
            if ($triagem->atendimento_id) {
                return redirect()->back()->with('error', 'Esta triagem já possui um atendimento associado.');
            }

            DB::beginTransaction();

            // Criar atendimento a partir da triagem
            $atendimento = Atendimento::create([
                'paciente_id' => $triagem->paciente_id,
                'profissional_id' => auth()->id(),
                'data_atendimento' => now(),
                'queixa_principal' => $triagem->queixa_principal,
                'tipo' => 'Pronto Atendimento',
                'status' => 'Em Andamento',
            ]);

            // Associar triagem ao atendimento
            $triagem->atendimento_id = $atendimento->id;
            $triagem->save();

            DB::commit();

            return redirect()->route('atendimentos.show', $atendimento)->with('success', 'Atendimento iniciado com sucesso!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erro ao iniciar atendimento: ' . $e->getMessage());
        }
    }
}

