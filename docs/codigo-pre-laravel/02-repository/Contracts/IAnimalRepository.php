<?php

namespace App\Contracts;

use App\Domain\Animal;

/**
 * Repository (DDD / Fowler).
 *
 * Habla el LENGUAJE DEL DOMINIO: 'findByArete', 'findAllByRancho'.
 * No expone Eloquent, query builders, ni nombres de columna.
 *
 * Implementaciones intercambiables:
 *  - EloquentAnimalRepository (produccion)
 *  - InMemoryAnimalRepository (tests)
 *  - DoctrineAnimalRepository (hipotetica migracion)
 */
interface IAnimalRepository
{
    public function findByArete(string $arete): ?Animal;

    /** @return Animal[] */
    public function findAllByRancho(int $ranchoId): array;

    public function save(Animal $animal): void;

    public function delete(int $id): void;
}
