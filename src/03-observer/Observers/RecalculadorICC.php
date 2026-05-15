<?php

namespace App\Observers;

use App\Contracts\IRegistroPesoObserver;
use App\Domain\RegistroPeso;

/**
 * Observador #2: recalcula el Indice de Condicion Corporal (ICC)
 * con base en el nuevo peso.
 */
class RecalculadorICC implements IRegistroPesoObserver
{
    public function onPesoRegistrado(RegistroPeso $registro): void
    {
        // Calculo simplificado: el calculo real cruzaria peso vs altura/edad.
        $icc = min(9.0, max(1.0, $registro->pesoKg / 100.0));

        // Aqui se persistiria el ICC en la BD via repositorio dedicado.
        // (Omitido para mantener el ejemplo enfocado en el patron.)
    }
}
