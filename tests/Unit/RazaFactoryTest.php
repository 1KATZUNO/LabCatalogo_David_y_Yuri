<?php

namespace Tests\Unit;

use App\Domain\Angus;
use App\Domain\Brahman;
use App\Domain\Nelore;
use App\Factories\RazaFactory;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

/**
 * Tests del patron Factory.
 */
class RazaFactoryTest extends TestCase
{
    public function test_crea_brahman(): void
    {
        $factory = new RazaFactory();
        $raza = $factory->create('brahman');

        $this->assertInstanceOf(Brahman::class, $raza);
        $this->assertSame('Brahman', $raza->nombre());
    }

    public function test_es_case_insensitive_y_recorta_espacios(): void
    {
        $factory = new RazaFactory();

        $this->assertInstanceOf(Nelore::class, $factory->create('NELORE'));
        $this->assertInstanceOf(Nelore::class, $factory->create('  nelore  '));
    }

    public function test_raza_nueva_angus_funciona_sin_tocar_clientes(): void
    {
        $factory = new RazaFactory();
        $angus = $factory->create('angus');

        $this->assertInstanceOf(Angus::class, $angus);
        $this->assertSame(800.0, $angus->pesoAdultoPromedioKg());
    }

    public function test_raza_desconocida_lanza_excepcion(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Raza no soportada: 'jersey'");

        (new RazaFactory())->create('jersey');
    }

    public function test_lista_razas_disponibles(): void
    {
        $factory = new RazaFactory();

        $this->assertSame(['brahman', 'nelore', 'angus'], $factory->razasDisponibles());
    }
}
