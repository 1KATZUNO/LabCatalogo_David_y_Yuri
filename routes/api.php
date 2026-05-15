<?php

use App\Http\Controllers\EstimacionController;
use App\Http\Controllers\RazaController;
use App\Http\Controllers\ReporteController;
use Illuminate\Support\Facades\Route;

/*
|---------------------------------------------------------------------------
| API Routes - BovWeight CR (Lab Catalogo de Patrones)
|---------------------------------------------------------------------------
| Las rutas demuestran cada patron aplicado:
|
|  GET  /api/razas                                  -> Factory: listar razas
|  GET  /api/razas/info?raza=brahman                -> Factory: info de una raza
|  POST /api/razas/estimar-peso                     -> Factory: peso por medidas
|  GET  /api/ranchos/{ranchoId}/reporte/progreso    -> Repository
|  POST /api/estimaciones                           -> Strategy + Observer
*/

Route::prefix('razas')->controller(RazaController::class)->group(function () {
    Route::get('/',             'razasDisponibles');
    Route::get('/info',         'show');
    Route::post('/estimar-peso', 'estimarPorMedidas');
});

Route::get('/ranchos/{ranchoId}/reporte/progreso', [ReporteController::class, 'progresoPeso'])
    ->whereNumber('ranchoId');

Route::post('/estimaciones', [EstimacionController::class, 'estimar']);
