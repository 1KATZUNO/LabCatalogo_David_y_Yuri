<?php

namespace App\Http\Controllers;

use App\Contracts\IRazaFactory;
use Illuminate\Http\Request;

/**
 * Punto de creacion #2 refactorizado.
 * Tambien depende de IRazaFactory, no de las clases concretas.
 */
class EstimadorController
{
    public function __construct(private IRazaFactory $razaFactory)
    {
    }

    public function estimar(Request $request): array
    {
        $raza = $this->razaFactory->create($request->input('raza'));

        $pesoEstimado = $raza->estimarPesoPorMedidas(
            alturaCm: (float) $request->input('altura_cm'),
            perimetroCm: (float) $request->input('perimetro_cm'),
        );

        return [
            'raza'              => $raza->nombre(),
            'peso_estimado_kg'  => round($pesoEstimado, 2),
        ];
    }
}
