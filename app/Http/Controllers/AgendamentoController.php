<?php

namespace App\Http\Controllers;

use App\Models\Agendamento;
use App\Models\Paciente;
use App\Models\User;
use App\Models\Convenio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AgendamentoController extends Controller
{
    public function index()
    {
        $agendamentos = Agendamento::with(['paciente', 'profissional', 'convenio'])
            ->orderBy('data_hora')
            ->paginate(20);
        return view('agendamentos.index', compact('agendamentos'));
    }

    public function create()
    {
        $pacientes = Paciente::where('ativo', true)->get();
        $profissionais = User::where('ativo', true)->get();
        $convenios = Convenio::where('ativo', true)->get();
        return view('agendamentos.create', compact('pacientes', 'profissionais', 'convenios'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'paciente_id' => 'required|exists:pacientes,id',
                'profissional_id' => 'required|exists:users,id',
                'convenio_id' => 'nullable|exists:convenios,id',
                'data_hora' => 'required|date|after:now',
                'tipo' => 'required|in:Consulta,Retorno,Exame,Urgência,Telemedicina',
                'sala' => 'nullable|string|max:50',
                'observacoes' => 'nullable|string|max:2000',
                'encaixe' => 'boolean',
            ], [
                'paciente_id.required' => 'O paciente é obrigatório.',
                'paciente_id.exists' => 'Paciente selecionado não existe ou foi removido.',
                'profissional_id.required' => 'O profissional é obrigatório.',
                'profissional_id.exists' => 'Profissional selecionado não existe ou foi removido.',
                'convenio_id.exists' => 'Convênio selecionado não existe ou foi removido.',
                'data_hora.required' => 'A data e hora são obrigatórias.',
                'data_hora.date' => 'A data e hora devem ser uma data/hora válida.',
                'data_hora.after' => 'A data e hora devem ser no futuro.',
                'tipo.required' => 'O tipo de agendamento é obrigatório.',
                'tipo.in' => 'Tipo de agendamento inválido. Use: Consulta, Retorno, Exame, Urgência ou Telemedicina.',
                'sala.max' => 'A sala deve ter no máximo 50 caracteres.',
                'observacoes.max' => 'As observações devem ter no máximo 2000 caracteres.',
            ]);

            DB::beginTransaction();

            // Verificar se o profissional já tem agendamento no mesmo horário
            $agendamentoExistente = Agendamento::where('profissional_id', $validated['profissional_id'])
                ->where('data_hora', $validated['data_hora'])
                ->whereIn('status', ['Agendado', 'Confirmado'])
                ->first();

            if ($agendamentoExistente) {
                DB::rollBack();
                return redirect()->back()->with('error', 'O profissional já possui um agendamento neste horário.')->withInput();
            }

            // Verificar se o paciente já tem agendamento no mesmo horário
            $agendamentoPaciente = Agendamento::where('paciente_id', $validated['paciente_id'])
                ->where('data_hora', $validated['data_hora'])
                ->whereIn('status', ['Agendado', 'Confirmado'])
                ->first();

            if ($agendamentoPaciente) {
                DB::rollBack();
                return redirect()->back()->with('error', 'O paciente já possui um agendamento neste horário.')->withInput();
            }

            $validated['agendado_por'] = auth()->id();
            $validated['status'] = 'Agendado';
            if (!isset($validated['encaixe'])) {
                $validated['encaixe'] = false;
            }

            $agendamento = Agendamento::create($validated);

            DB::commit();

            return redirect()->route('agendamentos.show', $agendamento)->with('success', 'Agendamento criado com sucesso!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            $errorCode = $e->getCode();
            if ($errorCode === '23000') {
                return redirect()->back()->with('error', 'Erro ao criar agendamento: Conflito de dados no banco de dados.')->withInput();
            }
            return redirect()->back()->with('error', 'Erro ao criar agendamento: ' . $e->getMessage())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erro ao criar agendamento: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Agendamento $agendamento)
    {
        $agendamento->load(['paciente', 'profissional', 'convenio', 'atendimento']);
        return view('agendamentos.show', compact('agendamento'));
    }

    public function updateStatus(Request $request, Agendamento $agendamento)
    {
        try {
            $validated = $request->validate([
                'status' => 'required|in:Agendado,Confirmado,Em Atendimento,Concluído,Cancelado,Faltou',
            ], [
                'status.required' => 'O status é obrigatório.',
                'status.in' => 'Status inválido. Use: Agendado, Confirmado, Em Atendimento, Concluído, Cancelado ou Faltou.',
            ]);

            DB::beginTransaction();

            $atendimentoAnterior = $agendamento->status;
            $agendamento->update($validated);

            DB::commit();

            return back()->with('success', 'Status atualizado de "' . $atendimentoAnterior . '" para "' . $validated['status'] . '" com sucesso!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return redirect()->back()->withErrors($e->errors());
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erro ao atualizar status: ' . $e->getMessage());
        }
    }
}

