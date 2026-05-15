<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RegistroPeso extends Model
{
    use HasFactory;

    protected $table = 'registros_peso';

    protected $fillable = [
        'animal_id',
        'peso_kg',
        'confianza',
        'fecha',
    ];

    protected $casts = [
        'fecha'     => 'datetime',
        'peso_kg'   => 'float',
        'confianza' => 'float',
    ];

    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class);
    }
}
