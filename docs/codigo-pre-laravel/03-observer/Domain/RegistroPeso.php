<?php

namespace App\Domain;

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
