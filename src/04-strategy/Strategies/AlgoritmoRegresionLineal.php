<?php

namespace App\Strategies;

use App\Contracts\IAlgoritmoEstimacion;
use App\Domain\ResultadoEstimacion;

/**
 * ConcreteStrategy #2: regresion lineal sobre perimetro toracico y altura.
 *
 * Modelo simplificado:  peso = a*perimetro + b*altura + c
 *
 * Siempre disponible (no requiere red).
 */
class AlgoritmoRegresionLineal implements IAlgoritmoEstimacion
{
    // Coeficientes derivados de muestreo regional (placeholder).
    private const COEF_PERIMETRO = 2.3;
    private const COEF_ALTURA    = 1.1;
    private const INTERCEPTO     = -55.0;

    public function nombre(): string
    {
        return 'regresion_lineal';
    }

    public function estaDisponible(): bool
    {
        return true;
    }

    public function ejecutar(array $datosEntrada): ResultadoEstimacion
    {
        $perimetro = (float) ($datosEntrada['perimetro_cm'] ?? 0);
        $altura    = (float) ($datosEntrada['altura_cm']    ?? 0);

        if ($perimetro <= 0 || $altura <= 0) {
            throw new \InvalidArgumentException(
                'Regresion lineal requiere perimetro_cm y altura_cm positivos.'
            );
        }

        $peso = self::COEF_PERIMETRO * $perimetro
              + self::COEF_ALTURA    * $altura
              + self::INTERCEPTO;

        return new ResultadoEstimacion(
            pesoKg: max(1.0, $peso),
            confianzaPorcentaje: 75.0,
            metodoUsado: $this->nombre(),
        );
    }
}
