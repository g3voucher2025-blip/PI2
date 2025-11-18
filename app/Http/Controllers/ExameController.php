<?php

namespace App\Http\Controllers;

use App\Models\Exame;
use App\Models\Paciente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExameController extends Controller
{
    public function index()
    {
        $exames = Exame::with(['paciente', 'solicitadoPor'])
            ->orderBy('data_solicitacao', 'desc')
            ->paginate(20);
        return view('exames.index', compact('exames'));
    }

    public function create()
    {
        $pacientes = Paciente::where('ativo', true)->get();
        return view('exames.create', compact('pacientes'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'paciente_id' => 'required|exists:pacientes,id',
                'tipo' => 'required|in:Laboratório,Imagem,Outros',
                'nome_exame' => 'required|string|min:3|max:255',
                'observacoes_solicitacao' => 'nullable|string|max:2000',
            ], [
                'paciente_id.required' => 'O paciente é obrigatório.',
                'paciente_id.exists' => 'Paciente selecionado não existe ou foi removido.',
                'tipo.required' => 'O tipo de exame é obrigatório.',
                'tipo.in' => 'Tipo de exame inválido. Use: Laboratório, Imagem ou Outros.',
                'nome_exame.required' => 'O nome do exame é obrigatório.',
                'nome_exame.min' => 'O nome do exame deve ter no mínimo 3 caracteres.',
                'nome_exame.max' => 'O nome do exame deve ter no máximo 255 caracteres.',
                'observacoes_solicitacao.max' => 'As observações devem ter no máximo 2000 caracteres.',
            ]);

            DB::beginTransaction();

            $validated['solicitado_por'] = auth()->id();
            $validated['data_solicitacao'] = now();
            $validated['status'] = 'Solicitado';

            $exame = Exame::create($validated);

            DB::commit();

            return redirect()->route('exames.show', $exame)->with('success', 'Exame solicitado com sucesso!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            $errorCode = $e->getCode();
            if ($errorCode === '23000') {
                return redirect()->back()->with('error', 'Erro ao solicitar exame: Conflito de dados no banco de dados.')->withInput();
            }
            return redirect()->back()->with('error', 'Erro ao solicitar exame: ' . $e->getMessage())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erro ao solicitar exame: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Exame $exame)
    {
        $exame->load(['paciente', 'solicitadoPor', 'realizadoPor']);
        return view('exames.show', compact('exame'));
    }

    public function atualizarResultado(Request $request, Exame $exame)
    {
        try {
            if ($exame->status === 'Cancelado') {
                return redirect()->back()->with('error', 'Não é possível atualizar um exame cancelado.');
            }

            $validated = $request->validate([
                'resultado' => 'required|string|min:10|max:5000',
                'status' => 'required|in:Solicitado,Em Coleta,Em Análise,Finalizado,Cancelado',
            ], [
                'resultado.required' => 'O resultado é obrigatório.',
                'resultado.min' => 'O resultado deve ter no mínimo 10 caracteres.',
                'resultado.max' => 'O resultado deve ter no máximo 5000 caracteres.',
                'status.required' => 'O status é obrigatório.',
                'status.in' => 'Status inválido. Use: Solicitado, Em Coleta, Em Análise, Finalizado ou Cancelado.',
            ]);

            DB::beginTransaction();

            $exame->update([
                'resultado' => $validated['resultado'],
                'status' => $validated['status'],
                'data_resultado' => $validated['status'] === 'Finalizado' ? now() : ($exame->data_resultado ?? null),
                'realizado_por' => auth()->id(),
            ]);

            DB::commit();

            return back()->with('success', 'Resultado atualizado com sucesso!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erro ao atualizar resultado: ' . $e->getMessage())->withInput();
        }
    }
}

