<?php

namespace App\Contracts;

use App\Domain\ResultadoEstimacion;

/**
 * Strategy (GoF: Strategy).
 * Cada algoritmo de estimacion de peso implementa esta interfaz.
 * El Context (EstimadorPesoService) la usa sin conocer cual es.
 */
interface IAlgoritmoEstimacion
{
    /**
     * @param array $datosEntrada datos requeridos por el algoritmo
     *   (urls de fotos, medidas corporales, etc.)
     *
     * @throws \RuntimeException si el algoritmo no puede ejecutarse
     *   (ej. servicio remoto caido)
     */
    public function ejecutar(array $datosEntrada): ResultadoEstimacion;

    /**
     * Identificador del algoritmo (para logs y trazabilidad).
     */
    public function nombre(): string;

    /**
     * Permite al Context decidir si conviene cambiar a un fallback.
     */
    public function estaDisponible(): bool;
}
