<?php

namespace App\Repositories;

use App\Contracts\IAnimalRepository;
use App\Domain\AnimalEntity;

/**
 * In-Memory Repository para tests sin base de datos.
 * Cero conexion a MySQL/PostgreSQL/SQLite.
 */
class InMemoryAnimalRepository implements IAnimalRepository
{
    /** @var array<int, AnimalEntity> */
    private array $animales = [];

    public function findByArete(string $arete): ?AnimalEntity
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
            fn (AnimalEntity $a) => $a->ranchoId() === $ranchoId,
        ));
    }

    public function save(AnimalEntity $animal): void
    {
        $this->animales[$animal->id()] = $animal;
    }

    public function delete(int $id): void
    {
        unset($this->animales[$id]);
    }
}
