<?php

namespace App\Domain;

/**
 * Value Object inmutable (sin setters), como lo pide el lab.
 *
 * Encapsula el resultado de cualquier estrategia de estimacion.
 */
final class ResultadoEstimacion
{
    public function __construct(
        public readonly float $pesoKg,
        public readonly float $confianzaPorcentaje,
        public readonly string $metodoUsado,
    ) {
        if ($pesoKg <= 0) {
            throw new \InvalidArgumentException('El peso estimado debe ser positivo.');
        }
        if ($confianzaPorcentaje < 0.0 || $confianzaPorcentaje > 100.0) {
            throw new \InvalidArgumentException('La confianza debe estar en [0, 100].');
        }
        if ($metodoUsado === '') {
            throw new \InvalidArgumentException('El metodo usado no puede estar vacio.');
        }
    }
}
