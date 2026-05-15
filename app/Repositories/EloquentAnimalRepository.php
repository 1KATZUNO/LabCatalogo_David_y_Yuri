<?php

namespace App\Repositories;

use App\Contracts\IAnimalRepository;
use App\Domain\AnimalEntity;
use App\Domain\RegistroPeso as RegistroPesoDomain;
use App\Models\Animal as AnimalModel;

/**
 * Concrete Repository - implementacion con Eloquent.
 * Unico punto del codigo que conoce los modelos Eloquent.
 */
class EloquentAnimalRepository implements IAnimalRepository
{
    public function findByArete(string $arete): ?AnimalEntity
    {
        $row = AnimalModel::with('registrosPeso')
            ->where('numero_arete', $arete)
            ->first();

        return $row ? $this->toDomain($row) : null;
    }

    public function findAllByRancho(int $ranchoId): array
    {
        return AnimalModel::with('registrosPeso')
            ->where('rancho_id', $ranchoId)
            ->get()
            ->map(fn ($r) => $this->toDomain($r))
            ->all();
    }

    public function save(AnimalEntity $animal): void
    {
        AnimalModel::updateOrCreate(
            ['id' => $animal->id() ?: null],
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
        AnimalModel::destroy($id);
    }

    private function toDomain(AnimalModel $row): AnimalEntity
    {
        $animal = new AnimalEntity(
            id: $row->id,
            numeroArete: $row->numero_arete,
            nombre: $row->nombre,
            razaId: $row->raza_id,
            ranchoId: $row->rancho_id,
        );

        foreach ($row->registrosPeso as $rp) {
            $animal->agregarRegistroPeso(new RegistroPesoDomain(
                animalId: $rp->animal_id,
                pesoKg: (float) $rp->peso_kg,
                confianza: (float) $rp->confianza,
                fecha: \DateTimeImmutable::createFromMutable($rp->fecha),
            ));
        }

        return $animal;
    }
}
