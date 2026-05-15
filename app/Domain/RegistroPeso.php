<?php

namespace App\Domain;

/**
 * Value Object del dominio. Sin Eloquent.
 * Usado por:
 *  - Repository (load/save de Animal con sus pesajes)
 *  - Observer (payload notificado a los observadores)
 *  - Strategy (resultado base, ver ResultadoEstimacion)
 */
class RegistroPeso
{
    public function __construct(
        public readonly int $animalId,
        public readonly float $pesoKg,
        public readonly float $confianza,
        public readonly \DateTimeImmutable $fecha,
    ) {
    }
}
