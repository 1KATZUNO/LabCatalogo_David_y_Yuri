<?php

namespace App\Providers;

use App\Contracts\IAnimalRepository;
use App\Contracts\IRazaFactory;
use App\Factories\RazaFactory;
use App\Observers\AlertaSMS;
use App\Observers\NotificadorPropietario;
use App\Observers\RecalculadorICC;
use App\Observers\WebhookSenasa;
use App\Repositories\EloquentAnimalRepository;
use App\Services\EstimadorPesoService;
use App\Strategies\AlgoritmoRegresionLineal;
use App\Strategies\AlgoritmoTablaReferencia;
use App\Strategies\AlgoritmoYolov8;
use App\Subject\RegistroPesoSubject;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // ── Patron 1: Factory ──────────────────────────────────────
        // El lab pide: "Agreguela al Service Container de Laravel como singleton."
        $this->app->singleton(IRazaFactory::class, RazaFactory::class);

        // ── Patron 2: Repository ───────────────────────────────────
        // El lab pide: bind(IAnimalRepository, EloquentAnimalRepository).
        $this->app->bind(IAnimalRepository::class, EloquentAnimalRepository::class);

        // ── Patron 3: Observer ─────────────────────────────────────
        $this->app->singleton(WebhookSenasa::class, fn () => new WebhookSenasa(
            endpoint: config('services.senasa.url', 'https://senasa.example/webhook'),
            apiKey: config('services.senasa.key', 'demo-key'),
        ));
        $this->app->singleton(AlertaSMS::class, fn () => new AlertaSMS(
            proveedorSmsUrl: config('services.sms.url', 'https://sms.example'),
            telefonoSupervisor: config('services.sms.supervisor', '+50688888888'),
        ));

        $this->app->singleton(RegistroPesoSubject::class, function ($app) {
            $subject = new RegistroPesoSubject();
            $subject->suscribir($app->make(NotificadorPropietario::class));
            $subject->suscribir($app->make(RecalculadorICC::class));
            $subject->suscribir($app->make(WebhookSenasa::class));
            $subject->suscribir($app->make(AlertaSMS::class));

            return $subject;
        });

        // ── Patron 4: Strategy ─────────────────────────────────────
        $this->app->singleton(AlgoritmoYolov8::class, fn () => new AlgoritmoYolov8(
            endpoint: config('services.yolov8.url', 'http://localhost:5000'),
            timeoutSegundos: 5,
        ));
        $this->app->singleton(AlgoritmoRegresionLineal::class);
        $this->app->singleton(AlgoritmoTablaReferencia::class);

        $this->app->singleton(EstimadorPesoService::class, fn ($app) => new EstimadorPesoService(
            estrategia: $app->make(AlgoritmoYolov8::class),
            fallback: $app->make(AlgoritmoTablaReferencia::class),
        ));
    }

    public function boot(): void
    {
        //
    }
}
