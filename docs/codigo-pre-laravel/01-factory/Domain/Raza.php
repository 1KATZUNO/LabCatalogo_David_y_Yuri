<?php

namespace App\Domain;

/**
 * Producto abstracto (GoF: Product).
 * Clase base del Lab 3-A: representa cualquier raza bovina.
 */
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

    /**
     * Cada raza define como estimar el peso a partir de medidas corporales.
     */
    abstract public function estimarPesoPorMedidas(float $alturaCm, float $perimetroCm): float;
}
