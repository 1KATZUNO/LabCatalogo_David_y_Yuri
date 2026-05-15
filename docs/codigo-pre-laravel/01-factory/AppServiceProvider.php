<?php

namespace App\Providers;

use App\Contracts\IRazaFactory;
use App\Factories\RazaFactory;
use Illuminate\Support\ServiceProvider;

/**
 * Registro en el Service Container de Laravel como SINGLETON,
 * segun las instrucciones del lab.
 */
class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(IRazaFactory::class, RazaFactory::class);
    }
}
