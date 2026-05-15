<?php

namespace App\Observers;

use App\Contracts\IRegistroPesoObserver;
use App\Domain\RegistroPeso;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Observador #3: dispara webhook a SENASA con el nuevo peso.
 * Cumple con la trazabilidad nacional del programa de pesaje.
 */
class WebhookSenasa implements IRegistroPesoObserver
{
    public function __construct(
        private string $endpoint,
        private string $apiKey,
    ) {
    }

    public function onPesoRegistrado(RegistroPeso $registro): void
    {
        try {
            Http::withHeaders(['X-API-Key' => $this->apiKey])
                ->timeout(5)
                ->post($this->endpoint, [
                    'animal_id' => $registro->animalId,
                    'peso_kg'   => $registro->pesoKg,
                    'confianza' => $registro->confianza,
                    'fecha_iso' => $registro->fecha->format(\DateTimeInterface::ATOM),
                ]);
        } catch (\Throwable $e) {
            Log::warning('WebhookSenasa: fallo al notificar', [
                'animal_id' => $registro->animalId,
                'error'     => $e->getMessage(),
            ]);
        }
    }
}
