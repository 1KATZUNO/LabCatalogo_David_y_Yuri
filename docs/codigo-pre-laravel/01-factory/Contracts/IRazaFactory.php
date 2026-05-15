<?php

namespace App\Contracts;

use App\Domain\Raza;

/**
 * Creator (GoF: Factory Method).
 * Unica responsabilidad: producir instancias de Raza segun su nombre.
 * El codigo cliente depende de esta abstraccion, no de los constructores concretos.
 */
interface IRazaFactory
{
    /**
     * @throws \InvalidArgumentException si el nombre de raza no esta registrado.
     */
    public function create(string $nombreRaza): Raza;

    /**
     * @return string[] Lista de nombres de raza soportados.
     */
    public function razasDisponibles(): array;
}
