<?php

namespace App\Domain;

abstract class Raza
{
    public function __construct(
        protected string $nombre,
        protected float $pesoAdultoPromedioKg,
        protected float $factorICC,
    ) {
    }

    public function nombre(): string
    {
        return $this->nombre;
    }

    public function pesoAdultoPromedioKg(): float
    {
        return $this->pesoAdultoPromedioKg;
    }

    public function factorICC(): float
    {
        return $this->factorICC;
    }

    abstract public function estimarPesoPorMedidas(float $alturaCm, float $perimetroCm): float;
}
