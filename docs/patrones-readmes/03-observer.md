# Patrón 3 — Observer

**Categoría:** Comportamiento · **GoF:** Observer

## Problema concreto

Al guardar un `RegistroPeso`, el controlador ejecutaba en secuencia: enviar email, actualizar dashboard, recalcular ICC, disparar webhook a SENASA. Agregar **alertas SMS** obligaba a abrir el controlador y agregar otra llamada. Método central acoplado a sus efectos secundarios.

## Participantes GoF

| Rol GoF | Clase |
|---------|-------|
| Subject (Observable) | `RegistroPesoSubject` |
| Observer (interfaz) | `IRegistroPesoObserver::onPesoRegistrado(RegistroPeso)` |
| ConcreteObservers | `NotificadorPropietario`, `RecalculadorICC`, `WebhookSenasa`, `AlertaSMS` |

## API del Subject

Exactamente la API pedida por el lab:

```php
$subject = new RegistroPesoSubject();
$subject->suscribir($observer);    // public
$subject->desuscribir($observer);  // public
// $subject->notificar($registro)  // PRIVADO (se invoca desde registrarPeso)
$subject->registrarPeso($registro); // punto de entrada de uso
```

## Demostración de extensibilidad

`AlertaSMS` (4° observador) se agregó **sin modificar** `RegistroPesoSubject` ni los 3 observadores previos. Solo se creó el archivo y se suscribió desde el bootstrap.

## Test

[`Tests/RegistroPesoSubjectTest.php`](Tests/RegistroPesoSubjectTest.php) cubre lo pedido por el lab usando spies anónimos:

- `test_todos_los_observadores_suscritos_son_notificados` — verifica que todos los observers reciben la llamada al hacer `registrarPeso()`.
- `test_desuscribir_remueve_al_observador` — verifica el flujo inverso.

```bash
./vendor/bin/phpunit src/03-observer/Tests/
```

## Nota Laravel

En Laravel esto puede implementarse con `Events` + `Listeners`. La elección manual aquí busca **dejar visible el patrón** y mantener el código independiente del framework para los fines del curso.
