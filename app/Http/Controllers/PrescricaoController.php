<?php

namespace App\Http\Controllers;

use App\Models\Prescricao;
use App\Models\Paciente;
use App\Models\Medicamento;
use App\Models\Internacao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PrescricaoController extends Controller
{
    public function index()
    {
        $prescricoes = Prescricao::with(['paciente', 'medico', 'itens.medicamento'])
            ->orderBy('data_prescricao', 'desc')
            ->paginate(20);
        return view('prescricoes.index', compact('prescricoes'));
    }

    public function create()
    {
        $pacientes = Paciente::where('ativo', true)->get();
        $medicamentos = Medicamento::where('ativo', true)->get();
        $internacoes = Internacao::where('status', 'Internado')->get();
        return view('prescricoes.create', compact('pacientes', 'medicamentos', 'internacoes'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'paciente_id' => 'required|exists:pacientes,id',
                'internacao_id' => 'nullable|exists:internacoes,id',
                'tipo' => 'required|in:Medicação,Dieta,Exame,Procedimento',
                'observacoes' => 'nullable|string|max:2000',
                'itens' => 'required|array|min:1',
                'itens.*.medicamento_id' => 'required|exists:medicamentos,id',
                'itens.*.posologia' => 'required|string|max:500',
                'itens.*.quantidade' => 'required|integer|min:1|max:1000',
            ], [
                'paciente_id.required' => 'O paciente é obrigatório.',
                'paciente_id.exists' => 'Paciente selecionado não existe ou foi removido.',
                'internacao_id.exists' => 'Internação selecionada não existe ou foi removida.',
                'tipo.required' => 'O tipo de prescrição é obrigatório.',
                'tipo.in' => 'Tipo de prescrição inválido. Use: Medicação, Dieta, Exame ou Procedimento.',
                'observacoes.max' => 'As observações devem ter no máximo 2000 caracteres.',
                'itens.required' => 'É necessário adicionar pelo menos um item à prescrição.',
                'itens.min' => 'É necessário adicionar pelo menos um item à prescrição.',
                'itens.*.medicamento_id.required' => 'O medicamento é obrigatório para todos os itens.',
                'itens.*.medicamento_id.exists' => 'Um ou mais medicamentos selecionados não existem ou foram removidos.',
                'itens.*.posologia.required' => 'A posologia é obrigatória para todos os itens.',
                'itens.*.posologia.max' => 'A posologia deve ter no máximo 500 caracteres.',
                'itens.*.quantidade.required' => 'A quantidade é obrigatória para todos os itens.',
                'itens.*.quantidade.integer' => 'A quantidade deve ser um número inteiro.',
                'itens.*.quantidade.min' => 'A quantidade deve ser no mínimo 1.',
                'itens.*.quantidade.max' => 'A quantidade deve ser no máximo 1000.',
            ]);

            DB::beginTransaction();

            // Verificar se a internação existe e está ativa (se fornecida)
            if ($validated['internacao_id']) {
                $internacao = Internacao::find($validated['internacao_id']);
                if (!$internacao) {
                    DB::rollBack();
                    return redirect()->back()->with('error', 'Internação não encontrada.')->withInput();
                }

                if ($internacao->status !== 'Internado') {
                    DB::rollBack();
                    return redirect()->back()->with('error', 'A internação selecionada não está ativa.')->withInput();
                }

                // Verificar se o paciente da prescrição corresponde ao paciente da internação
                if ($internacao->paciente_id != $validated['paciente_id']) {
                    DB::rollBack();
                    return redirect()->back()->with('error', 'O paciente da prescrição não corresponde ao paciente da internação selecionada.')->withInput();
                }
            }

            // Verificar se o usuário logado é médico
            $medico = auth()->user();
            if (!$medico->crm) {
                DB::rollBack();
                return redirect()->back()->with('error', 'Apenas médicos podem criar prescrições.')->withInput();
            }

            $prescricao = Prescricao::create([
                'paciente_id' => $validated['paciente_id'],
                'medico_id' => auth()->id(),
                'internacao_id' => $validated['internacao_id'] ?? null,
                'data_prescricao' => now(),
                'tipo' => $validated['tipo'],
                'observacoes' => $validated['observacoes'] ?? null,
                'status' => 'Pendente',
            ]);

            foreach ($validated['itens'] as $item) {
                $prescricao->itens()->create($item);
            }

            DB::commit();

            return redirect()->route('prescricoes.show', $prescricao)->with('success', 'Prescrição criada com sucesso!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            $errorCode = $e->getCode();
            if ($errorCode === '23000') {
                return redirect()->back()->with('error', 'Erro ao criar prescrição: Conflito de dados no banco de dados.')->withInput();
            }
            return redirect()->back()->with('error', 'Erro ao criar prescrição: ' . $e->getMessage())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erro ao criar prescrição: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Prescricao $prescricao)
    {
        $prescricao->load(['paciente', 'medico', 'itens.medicamento', 'internacao']);
        return view('prescricoes.show', compact('prescricao'));
    }
}

