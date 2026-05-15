<?php

namespace App\Factories;

use App\Contracts\IRazaFactory;
use App\Domain\Angus;
use App\Domain\Brahman;
use App\Domain\Nelore;
use App\Domain\Raza;

/**
 * ConcreteCreator (GoF: Factory Method).
 * Mapeo nombre -> constructor con array asociativo, NO switch.
 */
class RazaFactory implements IRazaFactory
{
    /** @var array<string, callable(): Raza> */
    private array $constructores;

    public function __construct()
    {
        $this->constructores = [
            'brahman' => fn () => new Brahman(),
            'nelore'  => fn () => new Nelore(),
            'angus'   => fn () => new Angus(),
        ];
    }

    public function create(string $nombreRaza): Raza
    {
        $clave = strtolower(trim($nombreRaza));

        if (! isset($this->constructores[$clave])) {
            throw new \InvalidArgumentException(
                "Raza no soportada: '{$nombreRaza}'. Disponibles: " .
                implode(', ', $this->razasDisponibles())
            );
        }

        return ($this->constructores[$clave])();
    }

    public function razasDisponibles(): array
    {
        return array_keys($this->constructores);
    }
}
