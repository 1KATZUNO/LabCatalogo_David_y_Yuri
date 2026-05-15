<?php

namespace App\Observers;

use App\Contracts\IRegistroPesoObserver;
use App\Domain\RegistroPeso;
use Illuminate\Http\Client\Factory as HttpFactory;

/**
 * Observador #3: dispara webhook a SENASA con el nuevo peso.
 * Cumple con la trazabilidad nacional del programa de pesaje.
 */
class WebhookSenasa implements IRegistroPesoObserver
{
    public function __construct(
        private HttpFactory $http,
        private string $endpoint,
        private string $apiKey,
    ) {
    }

    public function onPesoRegistrado(RegistroPeso $registro): void
    {
        $this->http->withHeaders(['X-API-Key' => $this->apiKey])
            ->post($this->endpoint, [
                'animal_id'  => $registro->animalId,
                'peso_kg'    => $registro->pesoKg,
                'confianza'  => $registro->confianza,
                'fecha_iso'  => $registro->fecha->format(\DateTimeInterface::ATOM),
            ]);
    }
}
