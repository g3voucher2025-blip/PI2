<?php

namespace App\Http\Controllers;

use App\Models\Fatura;
use App\Models\Atendimento;
use App\Models\Internacao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FaturaController extends Controller
{
    public function index()
    {
        $faturas = Fatura::with(['paciente', 'convenio', 'atendimento'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        return view('faturas.index', compact('faturas'));
    }

    public function create()
    {
        $atendimentos = Atendimento::whereDoesntHave('faturas')->get();
        $internacoes = Internacao::where('status', 'Internado')->get();
        return view('faturas.create', compact('atendimentos', 'internacoes'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'atendimento_id' => 'nullable|exists:atendimentos,id',
                'internacao_id' => 'nullable|exists:internacoes,id',
                'tipo_guia' => 'required|in:Consulta,SP/SADT,Internação',
            ], [
                'atendimento_id.exists' => 'Atendimento selecionado não existe ou foi removido.',
                'internacao_id.exists' => 'Internação selecionada não existe ou foi removida.',
                'tipo_guia.required' => 'O tipo de guia é obrigatório.',
                'tipo_guia.in' => 'Tipo de guia inválido. Use: Consulta, SP/SADT ou Internação.',
            ]);

            DB::beginTransaction();

            // Validar que pelo menos um (atendimento ou internação) foi fornecido
            if (!$validated['atendimento_id'] && !$validated['internacao_id']) {
                DB::rollBack();
                return redirect()->back()->with('error', 'É necessário selecionar um atendimento ou uma internação para criar a fatura.')->withInput();
            }

            // Validar que não foram fornecidos ambos ao mesmo tempo
            if ($validated['atendimento_id'] && $validated['internacao_id']) {
                DB::rollBack();
                return redirect()->back()->with('error', 'Selecione apenas um atendimento OU uma internação, não ambos.')->withInput();
            }

            if ($validated['atendimento_id']) {
                $atendimento = Atendimento::with('paciente', 'convenio')->find($validated['atendimento_id']);
                if (!$atendimento) {
                    DB::rollBack();
                    return redirect()->back()->with('error', 'Atendimento não encontrado.')->withInput();
                }

                // Verificar se já existe fatura para este atendimento
                $faturaExistente = Fatura::where('atendimento_id', $validated['atendimento_id'])->first();
                if ($faturaExistente) {
                    DB::rollBack();
                    return redirect()->back()->with('error', 'Já existe uma fatura para este atendimento.')->withInput();
                }

                $validated['paciente_id'] = $atendimento->paciente_id;
                $validated['convenio_id'] = $atendimento->convenio_id;
                $validated['valor_total'] = $atendimento->procedimentos->sum('pivot.valor_total') ?? 0.00;
            } elseif ($validated['internacao_id']) {
                $internacao = Internacao::with('paciente')->find($validated['internacao_id']);
                if (!$internacao) {
                    DB::rollBack();
                    return redirect()->back()->with('error', 'Internação não encontrada.')->withInput();
                }

                // Verificar se já existe fatura para esta internação
                $faturaExistente = Fatura::where('internacao_id', $validated['internacao_id'])->first();
                if ($faturaExistente) {
                    DB::rollBack();
                    return redirect()->back()->with('error', 'Já existe uma fatura para esta internação.')->withInput();
                }

                $validated['paciente_id'] = $internacao->paciente_id;
                $validated['valor_total'] = 0.00; // Será calculado posteriormente
            }

            $ultimoId = Fatura::withTrashed()->max('id') ?? 0;
            $validated['numero_guia'] = 'GUIA-' . str_pad($ultimoId + 1, 8, '0', STR_PAD_LEFT);
            $validated['status'] = 'Pendente';

            $fatura = Fatura::create($validated);

            DB::commit();

            return redirect()->route('faturas.show', $fatura)->with('success', 'Fatura criada com sucesso!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            $errorCode = $e->getCode();
            if ($errorCode === '23000') {
                return redirect()->back()->with('error', 'Erro ao criar fatura: Conflito de dados no banco de dados.')->withInput();
            }
            return redirect()->back()->with('error', 'Erro ao criar fatura: ' . $e->getMessage())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erro ao criar fatura: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Fatura $fatura)
    {
        $fatura->load(['paciente', 'convenio', 'atendimento', 'glosas']);
        return view('faturas.show', compact('fatura'));
    }
}

