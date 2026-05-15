<?php

namespace App\Observers;

use App\Contracts\IRegistroPesoObserver;
use App\Domain\RegistroPeso;

/**
 * Observador #4 - DEMOSTRACION del lab:
 *
 * Esta clase se agrego DESPUES de los otros 3 observadores.
 * Para integrarla:
 *   1) Implementar IRegistroPesoObserver (esta clase).
 *   2) Suscribirla al subject desde el contenedor / bootstrap.
 *
 * No se modifico RegistroPesoSubject ni los observers existentes.
 * Cero archivos tocados aparte de este.
 */
class AlertaSMS implements IRegistroPesoObserver
{
    public function __construct(
        private string $proveedorSmsUrl,
        private string $telefonoSupervisor,
    ) {
    }

    public function onPesoRegistrado(RegistroPeso $registro): void
    {
        if ($registro->pesoKg < 50.0) {
            // Solo alertar para animales con peso anormalmente bajo.
            $mensaje = "Alerta BovWeight: animal #{$registro->animalId} pesado en {$registro->pesoKg} kg";

            // file_get_contents(...) o cliente HTTP para enviar el SMS.
            // Logica omitida para enfocarse en el patron.
        }
    }
}
