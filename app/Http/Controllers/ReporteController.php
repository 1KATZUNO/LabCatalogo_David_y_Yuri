<?php

namespace App\Http\Controllers;

use App\Services\ReporteService;
use Illuminate\Http\JsonResponse;

class ReporteController extends Controller
{
    public function __construct(private ReporteService $reportes)
    {
    }

    public function progresoPeso(int $ranchoId): JsonResponse
    {
        return response()->json([
            'rancho_id' => $ranchoId,
            'reporte'   => $this->reportes->reporteProgresoPeso($ranchoId),
        ]);
    }
}
