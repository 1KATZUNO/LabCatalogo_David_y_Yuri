<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Eloquent Model - capa de persistencia.
 *
 * Es el UNICO punto fuera de los repositorios que conoce de la tabla 'animales'.
 * Los servicios de negocio dependen de IAnimalRepository, no de este modelo.
 */
class Animal extends Model
{
    use HasFactory;

    protected $table = 'animales';

    protected $fillable = [
        'numero_arete',
        'nombre',
        'raza_id',
        'rancho_id',
    ];

    public function registrosPeso(): HasMany
    {
        return $this->hasMany(RegistroPeso::class);
    }
}
