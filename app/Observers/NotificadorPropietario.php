<?php

namespace App\Observers;

use App\Contracts\IRegistroPesoObserver;
use App\Domain\RegistroPeso;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Observador #1: envia email al propietario cuando se registra un peso.
 */
class NotificadorPropietario implements IRegistroPesoObserver
{
    public function onPesoRegistrado(RegistroPeso $registro): void
    {
        $cuerpo = sprintf(
            'Nuevo peso registrado para el animal #%d: %.2f kg (%s)',
            $registro->animalId,
            $registro->pesoKg,
            $registro->fecha->format('d/m/Y H:i'),
        );

        try {
            Mail::raw($cuerpo, function ($m) use ($registro) {
                $m->subject("BovWeight CR - Pesaje del animal #{$registro->animalId}");
            });
        } catch (\Throwable $e) {
            Log::warning('NotificadorPropietario: fallo al enviar email', [
                'animal_id' => $registro->animalId,
                'error'     => $e->getMessage(),
            ]);
        }
    }
}
