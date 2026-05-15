<?php

namespace App\Domain;

/**
 * Producto concreto (GoF: ConcreteProduct).
 * Raza Brahman - resistente al calor, comun en Guanacaste.
 */
class Brahman extends Raza
{
    public function __construct()
    {
        parent::__construct(
            nombre: 'Brahman',
            pesoAdultoPromedioKg: 650.0,
            factorICC: 1.05,
        );
    }

    public function estimarPesoPorMedidas(float $alturaCm, float $perimetroCm): float
    {
        return ($perimetroCm * $perimetroCm * $alturaCm) / 10840.0;
    }
}
