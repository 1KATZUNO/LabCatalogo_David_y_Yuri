<?php

namespace App\Domain;

class RegistroPeso
{
    public function __construct(
        public readonly float $pesoKg,
        public readonly \DateTimeImmutable $fecha,
    ) {
    }
}
