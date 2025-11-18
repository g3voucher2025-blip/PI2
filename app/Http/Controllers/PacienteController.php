<?php

namespace App\Http\Controllers;

use App\Models\Paciente;
use App\Models\Prontuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PacienteController extends Controller
{
    public function index()
    {
        $pacientes = Paciente::with('prontuario')->paginate(15);
        return view('pacientes.index', compact('pacientes'));
    }

    public function create()
    {
        return view('pacientes.create');
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nome_completo' => 'required|string|min:3|max:255',
                'cpf' => 'required|string|size:11|unique:pacientes,cpf|regex:/^[0-9]{11}$/',
                'rg' => 'nullable|string|max:20',
                'data_nascimento' => 'required|date|before:today|after:1900-01-01',
                'sexo' => 'required|in:M,F,O',
                'telefone' => 'required|string|max:20',
                'celular' => 'nullable|string|max:20',
                'email' => 'nullable|email|max:255',
                'cep' => 'nullable|string|size:8|regex:/^[0-9]{8}$/',
                'endereco' => 'nullable|string|max:255',
                'numero' => 'nullable|string|max:20',
                'complemento' => 'nullable|string|max:100',
                'bairro' => 'nullable|string|max:100',
                'cidade' => 'nullable|string|max:100',
                'estado' => 'nullable|string|size:2',
                'nome_mae' => 'nullable|string|max:255',
                'nome_pai' => 'nullable|string|max:255',
                'estado_civil' => 'nullable|in:Solteiro,Casado,Divorciado,Viuvo,Uniao Estavel',
                'profissao' => 'nullable|string|max:100',
                'nacionalidade' => 'nullable|string|max:100',
                'observacoes' => 'nullable|string|max:2000',
            ], [
                'nome_completo.required' => 'O nome completo é obrigatório.',
                'nome_completo.min' => 'O nome completo deve ter no mínimo 3 caracteres.',
                'nome_completo.max' => 'O nome completo deve ter no máximo 255 caracteres.',
                'cpf.required' => 'O CPF é obrigatório.',
                'cpf.size' => 'O CPF deve ter exatamente 11 dígitos.',
                'cpf.unique' => 'Este CPF já está cadastrado no sistema.',
                'cpf.regex' => 'O CPF deve conter apenas números.',
                'rg.max' => 'O RG deve ter no máximo 20 caracteres.',
                'data_nascimento.required' => 'A data de nascimento é obrigatória.',
                'data_nascimento.date' => 'A data de nascimento deve ser uma data válida.',
                'data_nascimento.before' => 'A data de nascimento deve ser anterior à data atual.',
                'data_nascimento.after' => 'A data de nascimento deve ser posterior a 1900-01-01.',
                'sexo.required' => 'O sexo é obrigatório.',
                'sexo.in' => 'Sexo inválido. Use: M (Masculino), F (Feminino) ou O (Outro).',
                'telefone.required' => 'O telefone é obrigatório.',
                'telefone.max' => 'O telefone deve ter no máximo 20 caracteres.',
                'celular.max' => 'O celular deve ter no máximo 20 caracteres.',
                'email.email' => 'O email deve ser um endereço de email válido.',
                'email.max' => 'O email deve ter no máximo 255 caracteres.',
                'cep.size' => 'O CEP deve ter exatamente 8 dígitos.',
                'cep.regex' => 'O CEP deve conter apenas números.',
                'endereco.max' => 'O endereço deve ter no máximo 255 caracteres.',
                'numero.max' => 'O número deve ter no máximo 20 caracteres.',
                'complemento.max' => 'O complemento deve ter no máximo 100 caracteres.',
                'bairro.max' => 'O bairro deve ter no máximo 100 caracteres.',
                'cidade.max' => 'A cidade deve ter no máximo 100 caracteres.',
                'estado.size' => 'O estado deve ter exatamente 2 caracteres (UF).',
                'nome_mae.max' => 'O nome da mãe deve ter no máximo 255 caracteres.',
                'nome_pai.max' => 'O nome do pai deve ter no máximo 255 caracteres.',
                'estado_civil.in' => 'Estado civil inválido.',
                'profissao.max' => 'A profissão deve ter no máximo 100 caracteres.',
                'nacionalidade.max' => 'A nacionalidade deve ter no máximo 100 caracteres.',
                'observacoes.max' => 'As observações devem ter no máximo 2000 caracteres.',
            ]);

            DB::beginTransaction();

            // Gerar código do paciente
            $ultimoId = Paciente::withTrashed()->max('id') ?? 0;
            $validated['codigo_paciente'] = 'PAC-' . str_pad($ultimoId + 1, 6, '0', STR_PAD_LEFT);
            $validated['ativo'] = true;

            $paciente = Paciente::create($validated);

            // Criar prontuário vazio
            Prontuario::create(['paciente_id' => $paciente->id]);

            DB::commit();

            return redirect()->route('pacientes.show', $paciente)->with('success', 'Paciente cadastrado com sucesso!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            $errorCode = $e->getCode();
            if ($errorCode === '23000') {
                return redirect()->back()->with('error', 'Erro ao cadastrar paciente: Este CPF já está cadastrado no sistema.')->withInput();
            }
            return redirect()->back()->with('error', 'Erro ao cadastrar paciente: ' . $e->getMessage())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erro ao cadastrar paciente: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Paciente $paciente)
    {
        // Registrar acesso ao PEP (dado sensível)
        \App\Models\AuditoriaLog::create([
            'usuario_id' => auth()->id(),
            'acao' => 'VIEW',
            'modelo' => Paciente::class,
            'modelo_id' => $paciente->id,
            'dados_anteriores' => null,
            'dados_novos' => null,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        $paciente->load(['prontuario', 'evolucoes.profissional', 'documentos', 'convenios', 'agendamentos', 'internacoes']);
        return view('pacientes.show', compact('paciente'));
    }

    public function edit(Paciente $paciente)
    {
        return view('pacientes.edit', compact('paciente'));
    }

    public function update(Request $request, Paciente $paciente)
    {
        try {
            $validated = $request->validate([
                'nome_completo' => 'required|string|min:3|max:255',
                'cpf' => 'required|string|size:11|unique:pacientes,cpf,' . $paciente->id . '|regex:/^[0-9]{11}$/',
                'rg' => 'nullable|string|max:20',
                'data_nascimento' => 'required|date|before:today|after:1900-01-01',
                'sexo' => 'required|in:M,F,O',
                'telefone' => 'required|string|max:20',
                'celular' => 'nullable|string|max:20',
                'email' => 'nullable|email|max:255',
                'cep' => 'nullable|string|size:8|regex:/^[0-9]{8}$/',
                'endereco' => 'nullable|string|max:255',
                'numero' => 'nullable|string|max:20',
                'complemento' => 'nullable|string|max:100',
                'bairro' => 'nullable|string|max:100',
                'cidade' => 'nullable|string|max:100',
                'estado' => 'nullable|string|size:2',
                'nome_mae' => 'nullable|string|max:255',
                'nome_pai' => 'nullable|string|max:255',
                'estado_civil' => 'nullable|in:Solteiro,Casado,Divorciado,Viuvo,Uniao Estavel',
                'profissao' => 'nullable|string|max:100',
                'nacionalidade' => 'nullable|string|max:100',
                'observacoes' => 'nullable|string|max:2000',
                'ativo' => 'boolean',
            ], [
                'nome_completo.required' => 'O nome completo é obrigatório.',
                'nome_completo.min' => 'O nome completo deve ter no mínimo 3 caracteres.',
                'nome_completo.max' => 'O nome completo deve ter no máximo 255 caracteres.',
                'cpf.required' => 'O CPF é obrigatório.',
                'cpf.size' => 'O CPF deve ter exatamente 11 dígitos.',
                'cpf.unique' => 'Este CPF já está cadastrado no sistema.',
                'cpf.regex' => 'O CPF deve conter apenas números.',
                'rg.max' => 'O RG deve ter no máximo 20 caracteres.',
                'data_nascimento.required' => 'A data de nascimento é obrigatória.',
                'data_nascimento.date' => 'A data de nascimento deve ser uma data válida.',
                'data_nascimento.before' => 'A data de nascimento deve ser anterior à data atual.',
                'data_nascimento.after' => 'A data de nascimento deve ser posterior a 1900-01-01.',
                'sexo.required' => 'O sexo é obrigatório.',
                'sexo.in' => 'Sexo inválido. Use: M (Masculino), F (Feminino) ou O (Outro).',
                'telefone.required' => 'O telefone é obrigatório.',
                'telefone.max' => 'O telefone deve ter no máximo 20 caracteres.',
                'celular.max' => 'O celular deve ter no máximo 20 caracteres.',
                'email.email' => 'O email deve ser um endereço de email válido.',
                'email.max' => 'O email deve ter no máximo 255 caracteres.',
                'cep.size' => 'O CEP deve ter exatamente 8 dígitos.',
                'cep.regex' => 'O CEP deve conter apenas números.',
                'endereco.max' => 'O endereço deve ter no máximo 255 caracteres.',
                'numero.max' => 'O número deve ter no máximo 20 caracteres.',
                'complemento.max' => 'O complemento deve ter no máximo 100 caracteres.',
                'bairro.max' => 'O bairro deve ter no máximo 100 caracteres.',
                'cidade.max' => 'A cidade deve ter no máximo 100 caracteres.',
                'estado.size' => 'O estado deve ter exatamente 2 caracteres (UF).',
                'nome_mae.max' => 'O nome da mãe deve ter no máximo 255 caracteres.',
                'nome_pai.max' => 'O nome do pai deve ter no máximo 255 caracteres.',
                'estado_civil.in' => 'Estado civil inválido.',
                'profissao.max' => 'A profissão deve ter no máximo 100 caracteres.',
                'nacionalidade.max' => 'A nacionalidade deve ter no máximo 100 caracteres.',
                'observacoes.max' => 'As observações devem ter no máximo 2000 caracteres.',
            ]);

            DB::beginTransaction();

            $paciente->update($validated);

            DB::commit();

            return redirect()->route('pacientes.show', $paciente)->with('success', 'Paciente atualizado com sucesso!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            $errorCode = $e->getCode();
            if ($errorCode === '23000') {
                return redirect()->back()->with('error', 'Erro ao atualizar paciente: Este CPF já está cadastrado no sistema.')->withInput();
            }
            return redirect()->back()->with('error', 'Erro ao atualizar paciente: ' . $e->getMessage())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erro ao atualizar paciente: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(Paciente $paciente)
    {
        try {
            // Verificar se o paciente tem atendimentos em andamento
            $atendimentosEmAndamento = $paciente->atendimentos()->where('status', 'Em Andamento')->count();
            if ($atendimentosEmAndamento > 0) {
                return redirect()->back()->with('error', 'Não é possível remover o paciente: existem atendimentos em andamento associados.');
            }

            // Verificar se o paciente tem internações ativas
            $internacoesAtivas = $paciente->internacoes()->where('status', 'Internado')->count();
            if ($internacoesAtivas > 0) {
                return redirect()->back()->with('error', 'Não é possível remover o paciente: existem internações ativas associadas.');
            }

            DB::beginTransaction();

            $paciente->delete();

            DB::commit();

            return redirect()->route('pacientes.index')->with('success', 'Paciente removido com sucesso!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erro ao remover paciente: ' . $e->getMessage());
        }
    }
}

