<?php

namespace App\Contracts;

use App\Domain\RegistroPeso;

/**
 * Observer (GoF: Observer).
 * Cualquier subsistema que quiera reaccionar al registro de un peso
 * implementa esta interfaz y se suscribe al subject.
 */
interface IRegistroPesoObserver
{
    public function onPesoRegistrado(RegistroPeso $registro): void;
}
