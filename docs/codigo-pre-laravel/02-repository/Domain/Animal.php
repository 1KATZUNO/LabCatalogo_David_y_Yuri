<?php

namespace App\Domain;

/**
 * Entidad de dominio. NO extiende Eloquent ni conoce la BD:
 * el repositorio se encarga de mapearla.
 */
class Animal
{
    /** @var RegistroPeso[] */
    private array $registrosPeso = [];

    public function __construct(
        private int $id,
        private string $numeroArete,
        private string $nombre,
        private int $razaId,
        private int $ranchoId,
    ) {
    }

    public function id(): int                { return $this->id; }
    public function numeroArete(): string    { return $this->numeroArete; }
    public function nombre(): string         { return $this->nombre; }
    public function razaId(): int            { return $this->razaId; }
    public function ranchoId(): int          { return $this->ranchoId; }

    /** @return RegistroPeso[] */
    public function registrosPeso(): array   { return $this->registrosPeso; }

    public function agregarRegistroPeso(RegistroPeso $registro): void
    {
        $this->registrosPeso[] = $registro;
    }
}
