<?php

namespace App\Http\Controllers;

use App\Contracts\IRazaFactory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Punto de creacion refactorizado (Patron Factory).
 *
 * ANTES: if ($req->raza === 'brahman') { $raza = new Brahman(); } elseif ...
 * AHORA: la factory se inyecta por constructor; el controlador no conoce los tipos.
 */
class RazaController extends Controller
{
    public function __construct(private IRazaFactory $razaFactory)
    {
    }

    public function show(Request $request): JsonResponse
    {
        $raza = $this->razaFactory->create($request->input('raza', ''));

        return response()->json([
            'nombre_raza'    => $raza->nombre(),
            'peso_adulto_kg' => $raza->pesoAdultoPromedioKg(),
            'factor_icc'     => $raza->factorICC(),
        ]);
    }

    public function estimarPorMedidas(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'raza'         => 'required|string',
            'altura_cm'    => 'required|numeric|min:1',
            'perimetro_cm' => 'required|numeric|min:1',
        ]);

        $raza = $this->razaFactory->create($datos['raza']);

        return response()->json([
            'raza'             => $raza->nombre(),
            'peso_estimado_kg' => round(
                $raza->estimarPesoPorMedidas(
                    (float) $datos['altura_cm'],
                    (float) $datos['perimetro_cm'],
                ),
                2,
            ),
        ]);
    }

    public function razasDisponibles(): JsonResponse
    {
        return response()->json([
            'razas' => $this->razaFactory->razasDisponibles(),
        ]);
    }
}
