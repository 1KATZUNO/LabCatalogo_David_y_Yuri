<?php

namespace App\Domain;

/**
 * Producto concreto NUEVO (GoF: ConcreteProduct).
 * Agregar esta raza NO requiere modificar ningun controlador existente:
 * basta registrarla en RazaFactory::__construct() (un solo punto de cambio).
 */
class Angus extends Raza
{
    public function __construct()
    {
        parent::__construct(
            nombre: 'Angus',
            pesoAdultoPromedioKg: 800.0,
            factorICC: 1.10,
        );
    }

    public function estimarPesoPorMedidas(float $alturaCm, float $perimetroCm): float
    {
        return ($perimetroCm * $perimetroCm * $alturaCm) / 10400.0;
    }
}
