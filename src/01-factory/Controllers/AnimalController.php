<?php

namespace App\Http\Controllers;

use App\Contracts\IRazaFactory;
use Illuminate\Http\Request;

/**
 * Punto de creacion #1 refactorizado.
 *
 * ANTES (codigo problema):
 *   if ($req->raza === 'brahman') { $raza = new Brahman(); }
 *   elseif ($req->raza === 'nelore') { $raza = new Nelore(); }
 *
 * DESPUES: el controlador no conoce los tipos concretos.
 * La factory se inyecta por constructor (Service Container de Laravel).
 */
class AnimalController
{
    public function __construct(private IRazaFactory $razaFactory)
    {
    }

    public function store(Request $request): array
    {
        $raza = $this->razaFactory->create($request->input('raza'));

        return [
            'nombre_raza'        => $raza->nombre(),
            'peso_adulto_kg'     => $raza->pesoAdultoPromedioKg(),
            'factor_icc'         => $raza->factorICC(),
        ];
    }
}
