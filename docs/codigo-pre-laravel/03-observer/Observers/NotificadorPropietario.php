<?php

namespace App\Observers;

use App\Contracts\IRegistroPesoObserver;
use App\Domain\RegistroPeso;
use Illuminate\Contracts\Mail\Mailer;

/**
 * Observador #1: envia email al propietario cuando se registra un peso.
 */
class NotificadorPropietario implements IRegistroPesoObserver
{
    public function __construct(private Mailer $mailer)
    {
    }

    public function onPesoRegistrado(RegistroPeso $registro): void
    {
        $cuerpo = sprintf(
            'Nuevo peso registrado para el animal #%d: %.2f kg (%s)',
            $registro->animalId,
            $registro->pesoKg,
            $registro->fecha->format('d/m/Y H:i'),
        );

        $this->mailer->raw($cuerpo, function ($m) use ($registro) {
            $m->subject("BovWeight CR - Pesaje del animal #{$registro->animalId}");
        });
    }
}
