<?php

namespace App\Repositories;

use App\Contracts\IAnimalRepository;
use App\Domain\Animal;
use App\Domain\RegistroPeso;
use App\Models\Animal as EloquentAnimal; // Modelo Eloquent (capa de persistencia)

/**
 * Concrete Repository - implementacion con Eloquent.
 *
 * Es el UNICO punto del codigo que conoce Eloquent.
 * Si manana se migra a Doctrine, basta con escribir DoctrineAnimalRepository
 * y cambiar el bind en el ServiceProvider.
 */
class EloquentAnimalRepository implements IAnimalRepository
{
    public function findByArete(string $arete): ?Animal
    {
        $row = EloquentAnimal::with('registrosPeso')
            ->where('numero_arete', $arete)
            ->first();

        return $row ? $this->toDomain($row) : null;
    }

    public function findAllByRancho(int $ranchoId): array
    {
        $rows = EloquentAnimal::with('registrosPeso')
            ->where('rancho_id', $ranchoId)
            ->get();

        return $rows->map(fn($r) => $this->toDomain($r))->all();
    }

    public function save(Animal $animal): void
    {
        EloquentAnimal::updateOrCreate(
            ['id' => $animal->id()],
            [
                'numero_arete' => $animal->numeroArete(),
                'nombre'       => $animal->nombre(),
                'raza_id'      => $animal->razaId(),
                'rancho_id'    => $animal->ranchoId(),
            ],
        );
    }

    public function delete(int $id): void
    {
        EloquentAnimal::destroy($id);
    }

    private function toDomain(EloquentAnimal $row): Animal
    {
        $animal = new Animal(
            id: $row->id,
            numeroArete: $row->numero_arete,
            nombre: $row->nombre,
            razaId: $row->raza_id,
            ranchoId: $row->rancho_id,
        );

        foreach ($row->registrosPeso as $rp) {
            $animal->agregarRegistroPeso(new RegistroPeso(
                pesoKg: (float) $rp->peso_kg,
                fecha: new \DateTimeImmutable($rp->fecha),
            ));
        }

        return $animal;
    }
}
