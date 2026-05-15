<?php

namespace App\Repositories;

use App\Contracts\IAnimalRepository;
use App\Domain\Animal;

/**
 * In-Memory Repository para tests.
 *
 * Permite probar la logica de negocio sin levantar base de datos:
 *
 *   $repo = new InMemoryAnimalRepository();
 *   $repo->save(new Animal(1, 'CR-001', 'Lupita', 1, 10));
 *   $service = new ReporteService($repo);
 *   $service->reporteRancho(10);
 */
class InMemoryAnimalRepository implements IAnimalRepository
{
    /** @var array<int, Animal> */
    private array $animales = [];

    public function findByArete(string $arete): ?Animal
    {
        foreach ($this->animales as $animal) {
            if ($animal->numeroArete() === $arete) {
                return $animal;
            }
        }
        return null;
    }

    public function findAllByRancho(int $ranchoId): array
    {
        return array_values(array_filter(
            $this->animales,
            fn(Animal $a) => $a->ranchoId() === $ranchoId,
        ));
    }

    public function save(Animal $animal): void
    {
        $this->animales[$animal->id()] = $animal;
    }

    public function delete(int $id): void
    {
        unset($this->animales[$id]);
    }
}
