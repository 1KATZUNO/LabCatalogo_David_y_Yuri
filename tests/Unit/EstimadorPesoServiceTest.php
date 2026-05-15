<?php

namespace Tests\Unit;

use App\Contracts\IAlgoritmoEstimacion;
use App\Domain\ResultadoEstimacion;
use App\Services\EstimadorPesoService;
use PHPUnit\Framework\TestCase;

/**
 * Tests del patron Strategy con foco en el fallback automatico.
 */
class EstimadorPesoServiceTest extends TestCase
{
    public function test_usa_la_estrategia_primaria_cuando_esta_disponible(): void
    {
        $primaria = $this->estrategiaFake('yolov8', disponible: true, peso: 350.0);
        $fallback = $this->estrategiaFake('tabla', disponible: true, peso: 200.0);

        $service = new EstimadorPesoService($primaria, $fallback);
        $resultado = $service->estimar(['raza' => 'brahman']);

        $this->assertSame(350.0, $resultado->pesoKg);
        $this->assertSame('yolov8', $resultado->metodoUsado);
    }

    public function test_usa_el_fallback_cuando_la_primaria_no_esta_disponible(): void
    {
        $primaria = $this->estrategiaFake('yolov8', disponible: false, peso: 350.0);
        $fallback = $this->estrategiaFake('tabla', disponible: true, peso: 200.0);

        $service = new EstimadorPesoService($primaria, $fallback);
        $resultado = $service->estimar(['raza' => 'brahman']);

        $this->assertSame(200.0, $resultado->pesoKg);
        $this->assertSame('tabla', $resultado->metodoUsado);
    }

    public function test_set_estrategia_permite_cambiar_en_runtime(): void
    {
        $regresion = $this->estrategiaFake('regresion', disponible: true, peso: 400.0);
        $tabla     = $this->estrategiaFake('tabla',     disponible: true, peso: 500.0);

        $service = new EstimadorPesoService($regresion);
        $this->assertSame(400.0, $service->estimar([])->pesoKg);

        $service->setEstrategia($tabla);
        $this->assertSame(500.0, $service->estimar([])->pesoKg);
    }

    private function estrategiaFake(string $nombre, bool $disponible, float $peso): IAlgoritmoEstimacion
    {
        return new class($nombre, $disponible, $peso) implements IAlgoritmoEstimacion {
            public function __construct(
                private string $nombreFake,
                private bool $disponible,
                private float $peso,
            ) {}

            public function nombre(): string { return $this->nombreFake; }
            public function estaDisponible(): bool { return $this->disponible; }

            public function ejecutar(array $datosEntrada): ResultadoEstimacion
            {
                return new ResultadoEstimacion(
                    pesoKg: $this->peso,
                    confianzaPorcentaje: 90.0,
                    metodoUsado: $this->nombreFake,
                );
            }
        };
    }
}
