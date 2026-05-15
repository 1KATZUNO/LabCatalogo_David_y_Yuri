<?php

namespace App\Services;

use App\Contracts\IAlgoritmoEstimacion;
use App\Domain\ResultadoEstimacion;

/**
 * Context (GoF: Strategy).
 *
 * Recibe la estrategia primaria + un fallback por constructor.
 * El metodo estimar() ya NO contiene if/elseif por metodo: delega
 * completamente en la estrategia inyectada.
 *
 * Cumple la instruccion del lab:
 *  - Cambio de estrategia en tiempo de ejecucion via setEstrategia()
 *  - Fallback automatico cuando la primaria no esta disponible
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
        $estrategia = $this->estrategiaEfectiva();

        return $estrategia->ejecutar($datosEntrada);
    }

    private function estrategiaEfectiva(): IAlgoritmoEstimacion
    {
        if (!$this->estrategia->estaDisponible() && $this->fallback !== null) {
            return $this->fallback;
        }
        return $this->estrategia;
    }
}
