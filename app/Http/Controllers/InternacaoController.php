<?php

namespace App\Http\Controllers;

use App\Models\Internacao;
use App\Models\Paciente;
use App\Models\Leito;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InternacaoController extends Controller
{
    public function index()
    {
        $internacoes = Internacao::with(['paciente', 'leito', 'medicoResponsavel'])
            ->where('status', 'Internado')
            ->orderBy('data_internacao', 'desc')
            ->paginate(20);
        return view('internacoes.index', compact('internacoes'));
    }

    public function create()
    {
        $pacientes = Paciente::where('ativo', true)->get();
        $leitos = Leito::where('status', 'Disponível')->where('ativo', true)->get();
        $medicos = User::where('ativo', true)->whereNotNull('crm')->get();
        return view('internacoes.create', compact('pacientes', 'leitos', 'medicos'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'paciente_id' => 'required|exists:pacientes,id',
                'leito_id' => 'required|exists:leitos,id',
                'medico_responsavel_id' => 'required|exists:users,id',
                'diagnostico' => 'required|string|min:10|max:1000',
                'cid' => 'nullable|string|max:10|regex:/^[A-Z][0-9]{2}(\.[0-9])?$/',
                'observacoes' => 'nullable|string|max:2000',
            ], [
                'paciente_id.required' => 'O paciente é obrigatório.',
                'paciente_id.exists' => 'Paciente selecionado não existe ou foi removido.',
                'leito_id.required' => 'O leito é obrigatório.',
                'leito_id.exists' => 'Leito selecionado não existe ou foi removido.',
                'medico_responsavel_id.required' => 'O médico responsável é obrigatório.',
                'medico_responsavel_id.exists' => 'Médico selecionado não existe ou foi removido.',
                'diagnostico.required' => 'O diagnóstico é obrigatório.',
                'diagnostico.min' => 'O diagnóstico deve ter no mínimo 10 caracteres.',
                'diagnostico.max' => 'O diagnóstico deve ter no máximo 1000 caracteres.',
                'cid.max' => 'O CID deve ter no máximo 10 caracteres.',
                'cid.regex' => 'O CID deve estar no formato correto (ex: A00.0).',
                'observacoes.max' => 'As observações devem ter no máximo 2000 caracteres.',
            ]);

            DB::beginTransaction();

            // Verificar se o leito está disponível
            $leito = Leito::find($validated['leito_id']);
            if (!$leito) {
                DB::rollBack();
                return redirect()->back()->with('error', 'Leito não encontrado.')->withInput();
            }

            if ($leito->status !== 'Disponível') {
                DB::rollBack();
                return redirect()->back()->with('error', 'Este leito não está disponível. Status atual: ' . $leito->status)->withInput();
            }

            // Verificar se o paciente já está internado
            $internacaoAtiva = Internacao::where('paciente_id', $validated['paciente_id'])
                ->where('status', 'Internado')
                ->first();

            if ($internacaoAtiva) {
                DB::rollBack();
                return redirect()->back()->with('error', 'Este paciente já possui uma internação ativa.')->withInput();
            }

            // Verificar se o médico tem CRM
            $medico = User::find($validated['medico_responsavel_id']);
            if (!$medico || !$medico->crm) {
                DB::rollBack();
                return redirect()->back()->with('error', 'O profissional selecionado deve ser um médico com CRM registrado.')->withInput();
            }

            $validated['data_internacao'] = now();
            $validated['status'] = 'Internado';

            $internacao = Internacao::create($validated);

            // Atualizar status do leito
            $leito->update(['status' => 'Ocupado']);

            DB::commit();

            return redirect()->route('internacoes.show', $internacao)->with('success', 'Internação registrada com sucesso!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            $errorCode = $e->getCode();
            if ($errorCode === '23000') {
                return redirect()->back()->with('error', 'Erro ao registrar internação: Conflito de dados no banco de dados.')->withInput();
            }
            return redirect()->back()->with('error', 'Erro ao registrar internação: ' . $e->getMessage())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erro ao registrar internação: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Internacao $internacao)
    {
        $internacao->load(['paciente', 'leito', 'medicoResponsavel', 'prescricoes.itens.medicamento', 'transferencias']);
        return view('internacoes.show', compact('internacao'));
    }

    public function darAlta(Request $request, Internacao $internacao)
    {
        try {
            if ($internacao->status !== 'Internado') {
                return redirect()->back()->with('error', 'Apenas internações com status "Internado" podem receber alta.');
            }

            $validated = $request->validate([
                'data_alta' => 'required|date|after_or_equal:' . $internacao->data_internacao->format('Y-m-d'),
                'observacoes' => 'nullable|string|max:2000',
            ], [
                'data_alta.required' => 'A data de alta é obrigatória.',
                'data_alta.date' => 'A data de alta deve ser uma data válida.',
                'data_alta.after_or_equal' => 'A data de alta deve ser igual ou posterior à data de internação.',
                'observacoes.max' => 'As observações devem ter no máximo 2000 caracteres.',
            ]);

            DB::beginTransaction();

            $dataAlta = \Carbon\Carbon::parse($validated['data_alta']);
            $observacoesAlta = ($internacao->observacoes ?? '') . "\n\n--- ALTA ---\nData: " . $dataAlta->format('d/m/Y');
            if ($validated['observacoes']) {
                $observacoesAlta .= "\nObservações: " . $validated['observacoes'];
            }

            $internacao->update([
                'data_alta' => $dataAlta,
                'status' => 'Alta',
                'observacoes' => $observacoesAlta,
            ]);

            // Liberar leito
            if ($internacao->leito) {
                $internacao->leito->update(['status' => 'Disponível']);
            }

            DB::commit();

            return redirect()->route('internacoes.index')->with('success', 'Alta registrada com sucesso!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erro ao registrar alta: ' . $e->getMessage())->withInput();
        }
    }
}

