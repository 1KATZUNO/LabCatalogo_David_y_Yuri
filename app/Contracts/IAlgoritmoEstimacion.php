<?php

namespace App\Contracts;

use App\Domain\ResultadoEstimacion;

/**
 * Strategy (GoF: Strategy).
 * Cada algoritmo de estimacion de peso implementa esta interfaz.
 */
interface IAlgoritmoEstimacion
{
    /**
     * @param array $datosEntrada urls de fotos, medidas corporales, etc.
     *
     * @throws \RuntimeException si el algoritmo no puede ejecutarse.
     */
    public function ejecutar(array $datosEntrada): ResultadoEstimacion;

    public function nombre(): string;

    public function estaDisponible(): bool;
}
