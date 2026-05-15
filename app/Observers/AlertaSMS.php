<?php

namespace App\Observers;

use App\Contracts\IRegistroPesoObserver;
use App\Domain\RegistroPeso;
use Illuminate\Support\Facades\Log;

/**
 * Observador #4 - DEMOSTRACION del lab.
 *
 * Esta clase se agrego DESPUES de los 3 observers principales.
 * Para integrarla bastaron 2 pasos:
 *  1) Implementar IRegistroPesoObserver (este archivo).
 *  2) Suscribirla al subject desde el ServiceProvider.
 *
 * No se modifico RegistroPesoSubject ni los observadores existentes.
 */
class AlertaSMS implements IRegistroPesoObserver
{
    public function __construct(
        private string $proveedorSmsUrl,
        private string $telefonoSupervisor,
    ) {
    }

    public function onPesoRegistrado(RegistroPeso $registro): void
    {
        if ($registro->pesoKg >= 50.0) {
            return; // Solo alertar para pesos anormalmente bajos.
        }

        Log::warning('AlertaSMS: peso bajo detectado', [
            'animal_id' => $registro->animalId,
            'peso_kg'   => $registro->pesoKg,
            'telefono'  => $this->telefonoSupervisor,
        ]);
    }
}
