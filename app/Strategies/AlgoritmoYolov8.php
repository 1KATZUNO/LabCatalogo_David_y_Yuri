<?php

namespace App\Strategies;

use App\Contracts\IAlgoritmoEstimacion;
use App\Domain\ResultadoEstimacion;
use Illuminate\Support\Facades\Http;

/**
 * ConcreteStrategy #1: estimacion por vision computacional con YOLOv8.
 * Llama al microservicio Python/Flask.
 */
class AlgoritmoYolov8 implements IAlgoritmoEstimacion
{
    public function __construct(
        private string $endpoint,
        private int $timeoutSegundos = 5,
    ) {
    }

    public function nombre(): string
    {
        return 'yolov8';
    }

    public function estaDisponible(): bool
    {
        try {
            $resp = Http::timeout($this->timeoutSegundos)
                ->get(rtrim($this->endpoint, '/') . '/health');

            return $resp->successful();
        } catch (\Throwable) {
            return false;
        }
    }

    public function ejecutar(array $datosEntrada): ResultadoEstimacion
    {
        $resp = Http::timeout(30)
            ->post(rtrim($this->endpoint, '/') . '/estimate', [
                'image_urls' => $datosEntrada['urls_fotos'] ?? [],
                'breed'      => $datosEntrada['raza']        ?? null,
                'age_months' => $datosEntrada['edad_meses']  ?? 0,
            ]);

        if (! $resp->successful()) {
            throw new \RuntimeException('YOLOv8 no respondio correctamente.');
        }

        $datos = $resp->json();

        return new ResultadoEstimacion(
            pesoKg: (float) $datos['estimated_weight_kg'],
            confianzaPorcentaje: (float) $datos['confidence'] * 100.0,
            metodoUsado: $this->nombre(),
        );
    }
}
