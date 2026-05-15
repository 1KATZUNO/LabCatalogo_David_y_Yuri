<?php

namespace App\Contracts;

use App\Domain\Raza;

interface IRazaFactory
{
    /**
     * @throws \InvalidArgumentException si el nombre de raza no esta registrado.
     */
    public function create(string $nombreRaza): Raza;

    /** @return string[] */
    public function razasDisponibles(): array;
}
