<?php

namespace App\Traits;

trait Auditavel
{
    protected static function bootAuditavel()
    {
        static::created(function ($model) {
            static::registrarAuditoria('CREATE', $model);
        });

        static::updated(function ($model) {
            static::registrarAuditoria('UPDATE', $model);
        });

        static::deleted(function ($model) {
            static::registrarAuditoria('DELETE', $model);
        });
    }

    protected static function registrarAuditoria($acao, $model)
    {
        if (!auth()->check()) {
            return;
        }

        try {
            $dadosAnteriores = null;
            $dadosNovos = $model->getAttributes();

            if ($acao === 'UPDATE' && $model->wasChanged()) {
                $dadosAnteriores = $model->getOriginal();
            }

            \App\Models\AuditoriaLog::create([
                'usuario_id' => auth()->id(),
                'acao' => $acao,
                'modelo' => get_class($model),
                'modelo_id' => $model->id,
                'dados_anteriores' => $dadosAnteriores ? json_encode($dadosAnteriores) : null,
                'dados_novos' => $dadosNovos ? json_encode($dadosNovos) : null,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        } catch (\Exception $e) {
            // Log erro mas não interrompe o fluxo
            \Log::error('Erro ao registrar auditoria no trait: ' . $e->getMessage());
        }
    }
}

