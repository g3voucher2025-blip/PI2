<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuditoriaMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Registrar acesso a dados sensíveis (PEP, prontuários, etc)
        if ($this->isDadoSensivel($request)) {
            $this->registrarAcesso($request);
        }

        return $response;
    }

    private function isDadoSensivel(Request $request): bool
    {
        if (!$request->route()) {
            return false;
        }

        $rotasSensiveis = [
            'pacientes.show',
            'pacientes.edit',
            'pacientes.update',
            'pacientes.destroy',
            'exames.show',
            'prescricoes.show',
            'internacoes.show',
        ];

        return in_array($request->route()->getName(), $rotasSensiveis);
    }

    private function registrarAcesso(Request $request)
    {
        // Só registrar se houver usuário autenticado
        if (!auth()->check()) {
            return;
        }

        $modelo = null;
        $modeloId = null;

        // Extrair modelo e ID da rota
        if ($request->route('paciente')) {
            $modelo = \App\Models\Paciente::class;
            $modeloId = $request->route('paciente')->id;
        } elseif ($request->route('exame')) {
            $modelo = \App\Models\Exame::class;
            $modeloId = $request->route('exame')->id;
        } elseif ($request->route('prescricao')) {
            $modelo = \App\Models\Prescricao::class;
            $modeloId = $request->route('prescricao')->id;
        } elseif ($request->route('internacao')) {
            $modelo = \App\Models\Internacao::class;
            $modeloId = $request->route('internacao')->id;
        }

        if ($modelo && $modeloId) {
            try {
                \App\Models\AuditoriaLog::create([
                    'usuario_id' => auth()->id(),
                    'acao' => 'VIEW',
                    'modelo' => $modelo,
                    'modelo_id' => $modeloId,
                    'dados_anteriores' => null,
                    'dados_novos' => null,
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ]);
            } catch (\Exception $e) {
                // Log erro mas não interrompe o fluxo
                \Log::error('Erro ao registrar auditoria no middleware: ' . $e->getMessage());
            }
        }
    }
}

