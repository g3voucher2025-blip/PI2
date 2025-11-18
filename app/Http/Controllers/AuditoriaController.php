<?php

namespace App\Http\Controllers;

use App\Models\AuditoriaLog;
use Illuminate\Http\Request;

class AuditoriaController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditoriaLog::with('usuario')
            ->orderBy('created_at', 'desc');

        // Filtros
        if ($request->filled('usuario_id')) {
            $query->where('usuario_id', $request->usuario_id);
        }

        if ($request->filled('acao')) {
            $query->where('acao', $request->acao);
        }

        if ($request->filled('modelo')) {
            $query->where('modelo', $request->modelo);
        }

        if ($request->filled('data_inicio')) {
            $query->whereDate('created_at', '>=', $request->data_inicio);
        }

        if ($request->filled('data_fim')) {
            $query->whereDate('created_at', '<=', $request->data_fim);
        }

        $logs = $query->paginate(50);

        $usuarios = \App\Models\User::all();
        $acoes = ['CREATE', 'UPDATE', 'DELETE', 'VIEW'];
        $modelos = AuditoriaLog::distinct()->whereNotNull('modelo')->pluck('modelo');

        return view('auditoria.index', compact('logs', 'usuarios', 'acoes', 'modelos'));
    }

    public function show(AuditoriaLog $auditoriaLog)
    {
        $auditoriaLog->load('usuario');
        return view('auditoria.show', compact('auditoriaLog'));
    }

    public function exportar(Request $request)
    {
        $query = AuditoriaLog::with('usuario')
            ->orderBy('created_at', 'desc');

        // Aplicar mesmos filtros do index
        if ($request->filled('usuario_id')) {
            $query->where('usuario_id', $request->usuario_id);
        }

        if ($request->filled('acao')) {
            $query->where('acao', $request->acao);
        }

        if ($request->filled('modelo')) {
            $query->where('modelo', $request->modelo);
        }

        if ($request->filled('data_inicio')) {
            $query->whereDate('created_at', '>=', $request->data_inicio);
        }

        if ($request->filled('data_fim')) {
            $query->whereDate('created_at', '<=', $request->data_fim);
        }

        $logs = $query->get();

        $filename = 'auditoria_' . date('Y-m-d_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($logs) {
            $file = fopen('php://output', 'w');
            
            // Cabeçalho
            fputcsv($file, [
                'ID',
                'Data/Hora',
                'Usuário',
                'Ação',
                'Modelo',
                'ID do Registro',
                'IP',
                'User Agent'
            ]);

            // Dados
            foreach ($logs as $log) {
                fputcsv($file, [
                    $log->id,
                    $log->created_at->format('d/m/Y H:i:s'),
                    $log->usuario->name ?? 'N/A',
                    $log->acao,
                    $log->modelo,
                    $log->modelo_id,
                    $log->ip_address,
                    $log->user_agent
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}

