<?php

namespace App\Domain;

/**
 * Producto concreto (GoF: ConcreteProduct).
 * Raza Nelore - origen brasileno, eficiente en pasturas tropicales.
 */
class Nelore extends Raza
{
    public function __construct()
    {
        parent::__construct(
            nombre: 'Nelore',
            pesoAdultoPromedioKg: 600.0,
            factorICC: 1.02,
        );
    }

    public function estimarPesoPorMedidas(float $alturaCm, float $perimetroCm): float
    {
        return ($perimetroCm * $perimetroCm * $alturaCm) / 11200.0;
    }
}
