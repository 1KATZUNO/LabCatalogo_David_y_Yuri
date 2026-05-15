<?php

namespace Tests\Unit;

use App\Contracts\IRegistroPesoObserver;
use App\Domain\RegistroPeso;
use App\Subject\RegistroPesoSubject;
use PHPUnit\Framework\TestCase;

/**
 * Test del patron Observer.
 *
 * Lab pide:
 *   "Escriba 1 prueba que verifique que al llamar notificar(),
 *    TODOS los observadores suscritos reciben la llamada".
 *
 * Usa PHPUnit\Framework\TestCase (no Tests\TestCase) porque no necesita
 * el contenedor de Laravel: el patron es puro PHP.
 */
class RegistroPesoSubjectTest extends TestCase
{
    public function test_todos_los_observadores_suscritos_son_notificados(): void
    {
        $subject = new RegistroPesoSubject();

        $spy1 = $this->crearSpyObserver();
        $spy2 = $this->crearSpyObserver();
        $spy3 = $this->crearSpyObserver();

        $subject->suscribir($spy1);
        $subject->suscribir($spy2);
        $subject->suscribir($spy3);

        $registro = new RegistroPeso(
            animalId: 42,
            pesoKg: 350.5,
            confianza: 0.92,
            fecha: new \DateTimeImmutable(),
        );

        $subject->registrarPeso($registro);

        $this->assertSame(1, $spy1->llamadas);
        $this->assertSame(1, $spy2->llamadas);
        $this->assertSame(1, $spy3->llamadas);
        $this->assertSame($registro, $spy1->ultimoRegistro);
    }

    public function test_desuscribir_remueve_al_observador(): void
    {
        $subject = new RegistroPesoSubject();
        $spy = $this->crearSpyObserver();

        $subject->suscribir($spy);
        $subject->desuscribir($spy);

        $subject->registrarPeso(new RegistroPeso(1, 100.0, 0.9, new \DateTimeImmutable()));

        $this->assertSame(0, $spy->llamadas);
    }

    public function test_suscribir_dos_veces_al_mismo_observer_no_lo_duplica(): void
    {
        $subject = new RegistroPesoSubject();
        $spy = $this->crearSpyObserver();

        $subject->suscribir($spy);
        $subject->suscribir($spy);

        $subject->registrarPeso(new RegistroPeso(1, 100.0, 0.9, new \DateTimeImmutable()));

        $this->assertSame(1, $spy->llamadas);
        $this->assertSame(1, $subject->_cantidadObservadores());
    }

    private function crearSpyObserver(): object
    {
        return new class implements IRegistroPesoObserver {
            public int $llamadas = 0;
            public ?RegistroPeso $ultimoRegistro = null;

            public function onPesoRegistrado(RegistroPeso $registro): void
            {
                $this->llamadas++;
                $this->ultimoRegistro = $registro;
            }
        };
    }
}
