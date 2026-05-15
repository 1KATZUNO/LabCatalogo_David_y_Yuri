<?php

namespace App\Strategies;

use App\Contracts\IAlgoritmoEstimacion;
use App\Domain\ResultadoEstimacion;

/**
 * ConcreteStrategy #3: tabla de referencia por raza y edad.
 *
 * Es el FALLBACK obligatorio: siempre disponible, no requiere red ni medidas.
 * Lab pide: "use la tabla de referencia cuando no hay conexion al servicio YOLOv8".
 */
class AlgoritmoTablaReferencia implements IAlgoritmoEstimacion
{
    /**
     * Peso promedio (kg) por raza y rango de edad en meses.
     * En produccion vendria de la BD o un archivo de configuracion.
     */
    private const TABLA = [
        'brahman' => [0 => 35, 6 => 180, 12 => 280, 24 => 450, 36 => 600],
        'nelore'  => [0 => 32, 6 => 170, 12 => 260, 24 => 430, 36 => 580],
        'angus'   => [0 => 38, 6 => 200, 12 => 320, 24 => 500, 36 => 720],
    ];

    public function nombre(): string
    {
        return 'tabla_referencia';
    }

    public function estaDisponible(): bool
    {
        return true;
    }

    public function ejecutar(array $datosEntrada): ResultadoEstimacion
    {
        $raza      = strtolower((string) ($datosEntrada['raza'] ?? ''));
        $edadMeses = (int) ($datosEntrada['edad_meses'] ?? 0);

        if (!isset(self::TABLA[$raza])) {
            throw new \InvalidArgumentException("Raza no tabulada: '{$raza}'.");
        }

        $peso = $this->buscarEnTabla(self::TABLA[$raza], $edadMeses);

        return new ResultadoEstimacion(
            pesoKg: (float) $peso,
            confianzaPorcentaje: 60.0,
            metodoUsado: $this->nombre(),
        );
    }

    private function buscarEnTabla(array $tablaRaza, int $edadMeses): float
    {
        $cortes = array_keys($tablaRaza);
        $corteSeleccionado = $cortes[0];
        foreach ($cortes as $corte) {
            if ($edadMeses >= $corte) {
                $corteSeleccionado = $corte;
            }
        }
        return $tablaRaza[$corteSeleccionado];
    }
}
