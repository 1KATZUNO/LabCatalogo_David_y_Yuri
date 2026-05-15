<?php

namespace App\Subject;

use App\Contracts\IRegistroPesoObserver;
use App\Domain\RegistroPeso;

/**
 * Subject / Observable (GoF: Observer).
 *
 * Mantiene la lista de observadores y los notifica al guardar un peso.
 * NO conoce las clases concretas de los observadores: depende solo de
 * la interfaz IRegistroPesoObserver.
 *
 * Agregar un observador nuevo (ej. AlertaSMS) NO requiere modificar
 * esta clase - solo suscribirlo desde fuera.
 */
class RegistroPesoSubject
{
    /** @var IRegistroPesoObserver[] */
    private array $observadores = [];

    public function suscribir(IRegistroPesoObserver $observer): void
    {
        if (!in_array($observer, $this->observadores, strict: true)) {
            $this->observadores[] = $observer;
        }
    }

    public function desuscribir(IRegistroPesoObserver $observer): void
    {
        $this->observadores = array_values(array_filter(
            $this->observadores,
            fn($o) => $o !== $observer,
        ));
    }

    /**
     * Punto de entrada de uso: el servicio de negocio guarda el peso
     * y llama a este metodo. La notificacion a observers es interna.
     */
    public function registrarPeso(RegistroPeso $registro): void
    {
        // Aqui iria la persistencia real del registro.
        $this->notificar($registro);
    }

    /**
     * Notificacion privada: el lab pide explicitamente que
     * "notificar(RegistroPeso): void" sea privado.
     */
    private function notificar(RegistroPeso $registro): void
    {
        foreach ($this->observadores as $observer) {
            $observer->onPesoRegistrado($registro);
        }
    }

    /** @internal Solo para tests. */
    public function _cantidadObservadores(): int
    {
        return count($this->observadores);
    }
}
