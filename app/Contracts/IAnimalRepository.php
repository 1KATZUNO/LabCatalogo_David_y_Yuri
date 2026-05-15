<?php

namespace App\Contracts;

use App\Domain\AnimalEntity;

/**
 * Repository (DDD / Fowler).
 * Habla el lenguaje del DOMINIO: findByArete, findAllByRancho.
 * Sin rastro de Eloquent, SQL ni nombres de columna.
 */
interface IAnimalRepository
{
    public function findByArete(string $arete): ?AnimalEntity;

    /** @return AnimalEntity[] */
    public function findAllByRancho(int $ranchoId): array;

    public function save(AnimalEntity $animal): void;

    public function delete(int $id): void;
}
