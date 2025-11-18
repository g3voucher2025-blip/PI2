<?php

namespace App\Http\Controllers;

use App\Models\Atendimento;
use App\Models\Paciente;
use App\Models\User;
use App\Models\Convenio;
use App\Models\Agendamento;
use App\Models\Procedimento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AtendimentoController extends Controller
{
    public function index(Request $request)
    {
        $query = Atendimento::with(['paciente', 'profissional', 'convenio', 'agendamento'])
            ->orderBy('data_atendimento', 'desc');

        // Filtros
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        if ($request->filled('paciente_id')) {
            $query->where('paciente_id', $request->paciente_id);
        }

        if ($request->filled('profissional_id')) {
            $query->where('profissional_id', $request->profissional_id);
        }

        if ($request->filled('data_inicio')) {
            $query->whereDate('data_atendimento', '>=', $request->data_inicio);
        }

        if ($request->filled('data_fim')) {
            $query->whereDate('data_atendimento', '<=', $request->data_fim);
        }

        $atendimentos = $query->paginate(20);
        $pacientes = Paciente::where('ativo', true)->get();
        $profissionais = User::where('ativo', true)
            ->role(['medico', 'enfermeiro'])
            ->get();
        $tipos = ['Consulta', 'Retorno', 'Urgência', 'Pronto Atendimento'];
        $status = ['Em Andamento', 'Concluído', 'Cancelado'];

        return view('atendimentos.index', compact('atendimentos', 'pacientes', 'profissionais', 'tipos', 'status'));
    }

    public function fila()
    {
        // Fila de atendimentos em andamento
        $atendimentosEmAndamento = Atendimento::with(['paciente', 'profissional', 'triagem'])
            ->where('status', 'Em Andamento')
            ->orderBy('data_atendimento', 'asc')
            ->get();

        // Triagens aguardando atendimento
        $triagens = \App\Models\Triagem::with(['paciente', 'enfermeiro'])
            ->whereNull('atendimento_id')
            ->orderByRaw("FIELD(classificacao_risco, 'Vermelho', 'Laranja', 'Amarelo', 'Verde', 'Azul')")
            ->orderBy('data_triagem', 'asc')
            ->get();

        return view('atendimentos.fila', compact('atendimentosEmAndamento', 'triagens'));
    }

    public function create(Request $request)
    {
        $pacientes = Paciente::where('ativo', true)->get();
        $profissionais = User::where('ativo', true)
            ->role(['medico', 'enfermeiro'])
            ->get();
        $convenios = Convenio::where('ativo', true)->get();
        $agendamentos = Agendamento::where('status', 'Agendado')->get();
        $tipos = ['Consulta', 'Retorno', 'Urgência', 'Pronto Atendimento'];

        // Se vier de uma triagem
        $triagem = null;
        if ($request->has('triagem_id')) {
            $triagem = \App\Models\Triagem::with('paciente')->find($request->triagem_id);
        }

        return view('atendimentos.create', compact('pacientes', 'profissionais', 'convenios', 'agendamentos', 'tipos', 'triagem'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'paciente_id' => 'required|exists:pacientes,id',
                'profissional_id' => 'required|exists:users,id',
                'agendamento_id' => 'nullable|exists:agendamentos,id',
                'convenio_id' => 'nullable|exists:convenios,id',
                'data_atendimento' => 'required|date',
                'queixa_principal' => 'nullable|string|max:1000',
                'anamnese' => 'nullable|string|max:5000',
                'exame_fisico' => 'nullable|string|max:5000',
                'cid' => 'nullable|string|max:10',
                'conduta' => 'nullable|string|max:5000',
                'tipo' => 'required|in:Consulta,Retorno,Urgência,Pronto Atendimento',
                'triagem_id' => 'nullable|exists:triagens,id',
            ], [
                'paciente_id.required' => 'O paciente é obrigatório.',
                'paciente_id.exists' => 'Paciente selecionado não existe ou foi removido.',
                'profissional_id.required' => 'O profissional responsável é obrigatório.',
                'profissional_id.exists' => 'Profissional selecionado não existe ou foi removido.',
                'agendamento_id.exists' => 'Agendamento selecionado não existe ou foi removido.',
                'convenio_id.exists' => 'Convênio selecionado não existe ou foi removido.',
                'data_atendimento.required' => 'A data do atendimento é obrigatória.',
                'data_atendimento.date' => 'A data do atendimento deve ser uma data válida.',
                'tipo.required' => 'O tipo de atendimento é obrigatório.',
                'tipo.in' => 'Tipo de atendimento inválido.',
                'queixa_principal.max' => 'A queixa principal deve ter no máximo 1000 caracteres.',
                'anamnese.max' => 'A anamnese deve ter no máximo 5000 caracteres.',
                'exame_fisico.max' => 'O exame físico deve ter no máximo 5000 caracteres.',
                'cid.max' => 'O CID deve ter no máximo 10 caracteres.',
                'conduta.max' => 'A conduta deve ter no máximo 5000 caracteres.',
                'triagem_id.exists' => 'Triagem selecionada não existe ou foi removida.',
            ]);

            DB::beginTransaction();

            $validated['status'] = 'Em Andamento';

            $atendimento = Atendimento::create($validated);

            // Se veio de uma triagem, associar
            if ($request->filled('triagem_id')) {
                $triagem = \App\Models\Triagem::find($request->triagem_id);
                if ($triagem && !$triagem->atendimento_id) {
                    $triagem->atendimento_id = $atendimento->id;
                    $triagem->save();
                }
            }

            // Se veio de um agendamento, atualizar status
            if ($request->filled('agendamento_id')) {
                $agendamento = Agendamento::find($request->agendamento_id);
                if ($agendamento) {
                    $agendamento->status = 'Em Atendimento';
                    $agendamento->save();
                }
            }

            DB::commit();

            return redirect()->route('atendimentos.show', $atendimento)->with('success', 'Atendimento criado com sucesso!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erro ao criar atendimento: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Atendimento $atendimento)
    {
        $atendimento->load(['paciente', 'profissional', 'convenio', 'agendamento', 'triagem', 'procedimentos']);
        return view('atendimentos.show', compact('atendimento'));
    }

    public function edit(Atendimento $atendimento)
    {
        if ($atendimento->status === 'Concluído') {
            return redirect()->route('atendimentos.show', $atendimento)->with('error', 'Não é possível editar um atendimento concluído.');
        }

        $pacientes = Paciente::where('ativo', true)->get();
        $profissionais = User::where('ativo', true)
            ->role(['medico', 'enfermeiro'])
            ->get();
        $convenios = Convenio::where('ativo', true)->get();
        $procedimentos = Procedimento::all();
        $tipos = ['Consulta', 'Retorno', 'Urgência', 'Pronto Atendimento'];
        $status = ['Em Andamento', 'Concluído', 'Cancelado'];

        return view('atendimentos.edit', compact('atendimento', 'pacientes', 'profissionais', 'convenios', 'procedimentos', 'tipos', 'status'));
    }

    public function update(Request $request, Atendimento $atendimento)
    {
        try {
            if ($atendimento->status === 'Concluído') {
                return redirect()->back()->with('error', 'Não é possível editar um atendimento concluído.');
            }

            $validated = $request->validate([
                'paciente_id' => 'required|exists:pacientes,id',
                'profissional_id' => 'required|exists:users,id',
                'convenio_id' => 'nullable|exists:convenios,id',
                'data_atendimento' => 'required|date',
                'queixa_principal' => 'nullable|string|max:1000',
                'anamnese' => 'nullable|string|max:5000',
                'exame_fisico' => 'nullable|string|max:5000',
                'cid' => 'nullable|string|max:10',
                'conduta' => 'nullable|string|max:5000',
                'tipo' => 'required|in:Consulta,Retorno,Urgência,Pronto Atendimento',
                'status' => 'required|in:Em Andamento,Concluído,Cancelado',
            ], [
                'paciente_id.required' => 'O paciente é obrigatório.',
                'paciente_id.exists' => 'Paciente selecionado não existe ou foi removido.',
                'profissional_id.required' => 'O profissional responsável é obrigatório.',
                'profissional_id.exists' => 'Profissional selecionado não existe ou foi removido.',
                'convenio_id.exists' => 'Convênio selecionado não existe ou foi removido.',
                'data_atendimento.required' => 'A data do atendimento é obrigatória.',
                'data_atendimento.date' => 'A data do atendimento deve ser uma data válida.',
                'tipo.required' => 'O tipo de atendimento é obrigatório.',
                'tipo.in' => 'Tipo de atendimento inválido.',
                'status.required' => 'O status é obrigatório.',
                'status.in' => 'Status inválido.',
                'queixa_principal.max' => 'A queixa principal deve ter no máximo 1000 caracteres.',
                'anamnese.max' => 'A anamnese deve ter no máximo 5000 caracteres.',
                'exame_fisico.max' => 'O exame físico deve ter no máximo 5000 caracteres.',
                'cid.max' => 'O CID deve ter no máximo 10 caracteres.',
                'conduta.max' => 'A conduta deve ter no máximo 5000 caracteres.',
            ]);

            DB::beginTransaction();

            $atendimento->update($validated);

            // Se concluído, atualizar agendamento se houver
            if ($request->status === 'Concluído' && $atendimento->agendamento_id) {
                $agendamento = $atendimento->agendamento;
                if ($agendamento) {
                    $agendamento->status = 'Concluído';
                    $agendamento->save();
                }
            }

            DB::commit();

            return redirect()->route('atendimentos.show', $atendimento)->with('success', 'Atendimento atualizado com sucesso!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erro ao atualizar atendimento: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(Atendimento $atendimento)
    {
        try {
            // Atendimentos concluídos não devem ser removidos
            if ($atendimento->status === 'Concluído') {
                return redirect()->back()->with('error', 'Não é possível remover um atendimento concluído.');
            }

            DB::beginTransaction();

            // Desvincular triagem se houver
            if ($atendimento->triagem) {
                $triagem = $atendimento->triagem;
                $triagem->atendimento_id = null;
                $triagem->save();
            }

            // Atualizar agendamento se houver
            if ($atendimento->agendamento_id) {
                $agendamento = $atendimento->agendamento;
                if ($agendamento && $agendamento->status === 'Em Atendimento') {
                    $agendamento->status = 'Agendado';
                    $agendamento->save();
                }
            }

            $atendimento->delete();

            DB::commit();

            return redirect()->route('atendimentos.index')->with('success', 'Atendimento removido com sucesso!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erro ao remover atendimento: ' . $e->getMessage());
        }
    }

    public function concluir(Atendimento $atendimento)
    {
        try {
            if ($atendimento->status === 'Concluído') {
                return redirect()->back()->with('error', 'Este atendimento já está concluído.');
            }

            DB::beginTransaction();

            $atendimento->status = 'Concluído';
            $atendimento->save();

            // Atualizar agendamento se houver
            if ($atendimento->agendamento_id) {
                $agendamento = $atendimento->agendamento;
                if ($agendamento) {
                    $agendamento->status = 'Concluído';
                    $agendamento->save();
                }
            }

            DB::commit();

            return redirect()->route('atendimentos.show', $atendimento)->with('success', 'Atendimento concluído com sucesso!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erro ao concluir atendimento: ' . $e->getMessage());
        }
    }
}

