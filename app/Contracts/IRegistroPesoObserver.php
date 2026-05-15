<?php

namespace App\Contracts;

use App\Domain\RegistroPeso;

/**
 * Observer (GoF: Observer).
 * Cualquier subsistema que reaccione al registro de un peso implementa esta interfaz.
 */
interface IRegistroPesoObserver
{
    public function onPesoRegistrado(RegistroPeso $registro): void;
}
