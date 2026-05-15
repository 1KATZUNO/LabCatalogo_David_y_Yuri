<?php

namespace App\Factories;

use App\Contracts\IRazaFactory;
use App\Domain\Angus;
use App\Domain\Brahman;
use App\Domain\Nelore;
use App\Domain\Raza;

/**
 * ConcreteCreator (GoF: Factory Method).
 *
 * Mapea nombre -> constructor usando un array asociativo de callables
 * (NO switch), de acuerdo a las instrucciones del lab.
 *
 * Agregar una nueva raza es un solo cambio en este archivo:
 *   1. Crear App\Domain\Charolais extends Raza
 *   2. Registrar 'charolais' => fn() => new Charolais() en el constructor
 *
 * Ningun controlador, servicio ni test necesita cambiar.
 */
class RazaFactory implements IRazaFactory
{
    /** @var array<string, callable(): Raza> */
    private array $constructores;

    public function __construct()
    {
        $this->constructores = [
            'brahman' => fn() => new Brahman(),
            'nelore'  => fn() => new Nelore(),
            'angus'   => fn() => new Angus(),
        ];
    }

    public function create(string $nombreRaza): Raza
    {
        $clave = strtolower(trim($nombreRaza));

        if (!isset($this->constructores[$clave])) {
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
