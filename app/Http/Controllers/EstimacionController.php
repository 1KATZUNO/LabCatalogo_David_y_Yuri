<?php

namespace App\Http\Controllers;

use App\Services\EstimadorPesoService;
use App\Strategies\AlgoritmoRegresionLineal;
use App\Strategies\AlgoritmoTablaReferencia;
use App\Strategies\AlgoritmoYolov8;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Cambio de estrategia en tiempo de ejecucion.
 * Segun el request, se inyecta la estrategia adecuada.
 */
class EstimacionController extends Controller
{
    public function __construct(
        private EstimadorPesoService $estimador,
        private AlgoritmoYolov8 $yolov8,
        private AlgoritmoRegresionLineal $regresion,
        private AlgoritmoTablaReferencia $tabla,
    ) {
    }

    public function estimar(Request $request): JsonResponse
    {
        $metodo = (string) $request->input('metodo', 'yolov8');

        $estrategia = match ($metodo) {
            'regresion_lineal' => $this->regresion,
            'tabla_referencia' => $this->tabla,
            default            => $this->yolov8,
        };

        $this->estimador->setEstrategia($estrategia);

        $resultado = $this->estimador->estimar($request->all());

        return response()->json([
            'peso_kg'              => $resultado->pesoKg,
            'confianza_porcentaje' => $resultado->confianzaPorcentaje,
            'metodo_usado'         => $resultado->metodoUsado,
        ]);
    }
}
