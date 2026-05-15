<?php

namespace App\Services;

use App\Contracts\IAnimalRepository;

/**
 * Cliente del patron Repository.
 *
 * ANTES: Animal::where('rancho_id', $id)->with('registrosPeso')->get();
 * AHORA: $this->animales->findAllByRancho($id);
 *
 * Es testeable con InMemoryAnimalRepository, sin base de datos.
 */
class ReporteService
{
    public function __construct(private IAnimalRepository $animales)
    {
    }

    public function reporteProgresoPeso(int $ranchoId): array
    {
        $animales = $this->animales->findAllByRancho($ranchoId);

        return array_map(fn ($a) => [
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
