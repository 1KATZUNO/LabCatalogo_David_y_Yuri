<?php

namespace App\Providers;

use App\Services\EstimadorPesoService;
use App\Strategies\AlgoritmoTablaReferencia;
use App\Strategies\AlgoritmoYolov8;
use Illuminate\Support\ServiceProvider;

/**
 * Cableado de la estrategia primaria (YOLOv8) y el fallback (Tabla).
 *
 * Demuestra lo que pide el lab:
 *   "use la tabla de referencia cuando no hay conexion al servicio YOLOv8".
 */
class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(EstimadorPesoService::class, function ($app) {
            return new EstimadorPesoService(
                estrategia: $app->make(AlgoritmoYolov8::class),
                fallback: $app->make(AlgoritmoTablaReferencia::class),
            );
        });
    }
}
