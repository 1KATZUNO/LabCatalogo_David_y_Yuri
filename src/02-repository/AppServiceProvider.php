<?php

namespace App\Providers;

use App\Contracts\IAnimalRepository;
use App\Repositories\EloquentAnimalRepository;
use Illuminate\Support\ServiceProvider;

/**
 * Registro segun la instruccion del lab:
 *   $this->app->bind(IAnimalRepository::class, EloquentAnimalRepository::class);
 *
 * En tests se sobreescribe con InMemoryAnimalRepository:
 *   $this->app->bind(IAnimalRepository::class, InMemoryAnimalRepository::class);
 */
class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(IAnimalRepository::class, EloquentAnimalRepository::class);
    }
}
