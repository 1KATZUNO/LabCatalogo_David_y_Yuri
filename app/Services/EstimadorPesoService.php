<?php

namespace App\Services;

use App\Contracts\IAlgoritmoEstimacion;
use App\Domain\ResultadoEstimacion;

/**
 * Context del patron Strategy.
 *
 * Recibe la estrategia primaria + un fallback por constructor.
 * El metodo estimar() ya no tiene if/elseif por metodo: delega completamente
 * en la estrategia inyectada. Si la primaria no esta disponible, conmuta al fallback.
 */
class EstimadorPesoService
{
    public function __construct(
        private IAlgoritmoEstimacion $estrategia,
        private ?IAlgoritmoEstimacion $fallback = null,
    ) {
    }

    public function setEstrategia(IAlgoritmoEstimacion $estrategia): void
    {
        $this->estrategia = $estrategia;
    }

    public function estimar(array $datosEntrada): ResultadoEstimacion
    {
        return $this->estrategiaEfectiva()->ejecutar($datosEntrada);
    }

    private function estrategiaEfectiva(): IAlgoritmoEstimacion
    {
        if (! $this->estrategia->estaDisponible() && $this->fallback !== null) {
            return $this->fallback;
        }

        return $this->estrategia;
    }
}
