<?php

namespace App\Services;

use App\Contracts\IAnimalRepository;

/**
 * Refactor del lab:
 *
 * ANTES (acoplado a Eloquent):
 *   $animales = Animal::where('rancho_id', $ranchoId)
 *       ->with('registrosPeso')->get();
 *
 * DESPUES (constructor injection de la abstraccion):
 *   $animales = $this->animales->findAllByRancho($ranchoId);
 *
 * Ahora ReporteService NO sabe que existe Eloquent. Puede probarse
 * con InMemoryAnimalRepository, o migrar el ORM completo sin tocarlo.
 */
class ReporteService
{
    public function __construct(private IAnimalRepository $animales)
    {
    }

    public function reporteProgresoPeso(int $ranchoId): array
    {
        $animales = $this->animales->findAllByRancho($ranchoId);

        return array_map(fn($a) => [
            'animal' => $a->nombre(),
            'arete'  => $a->numeroArete(),
            'gdp_kg' => $this->calcularGdp($a->registrosPeso()),
        ], $animales);
    }

    private function calcularGdp(array $registros): ?float
    {
        if (count($registros) < 2) {
            return null;
        }
        $primero = $registros[0];
        $ultimo  = $registros[count($registros) - 1];
        $dias = max(1, $primero->fecha->diff($ultimo->fecha)->days);

        return ($ultimo->pesoKg - $primero->pesoKg) / $dias;
    }
}
