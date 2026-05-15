<?php

namespace App\Observers;

use App\Contracts\IRegistroPesoObserver;
use App\Domain\RegistroPeso;
use Illuminate\Support\Facades\Log;

/**
 * Observador #2: recalcula el Indice de Condicion Corporal (ICC).
 */
class RecalculadorICC implements IRegistroPesoObserver
{
    public function onPesoRegistrado(RegistroPeso $registro): void
    {
        $icc = min(9.0, max(1.0, $registro->pesoKg / 100.0));

        Log::info('ICC recalculado', [
            'animal_id' => $registro->animalId,
            'icc'       => $icc,
        ]);
    }
}
