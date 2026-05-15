# Patrón 1 — Factory Method

**Categoría:** Creacional · **GoF:** Factory Method

## Problema concreto

`new Brahman()` y `new Nelore()` aparecían dispersos en **6 controladores distintos**. Si SENASA incorpora la raza **Angus**, hay que encontrar y modificar los 6 puntos de creación.

## Participantes GoF mapeados a este caso

| Rol GoF | Clase en este proyecto |
|---------|------------------------|
| Creator (interfaz) | `IRazaFactory` con `create(string $nombreRaza): Raza` |
| ConcreteCreator | `RazaFactory` (mapa asociativo `nombre → callable`) |
| Product (abstracción) | `Raza` (clase abstracta del Lab 3-A) |
| ConcreteProduct | `Brahman`, `Nelore`, `Angus` |

## Decisiones de implementación

1. **Mapa asociativo, no switch.** `RazaFactory` usa `array<string, callable>`. Cumple la instrucción explícita del lab y elimina cualquier `switch/if-else`.
2. **Singleton en el Service Container.** Registrado en `AppServiceProvider::register()` con `$this->app->singleton(IRazaFactory::class, RazaFactory::class)`.
3. **Constructor injection.** Los controladores (`AnimalController`, `EstimadorController`) declaran `IRazaFactory` por constructor; Laravel resuelve la implementación.
4. **Normalización de entrada.** `strtolower(trim(...))` evita bugs por mayúsculas o espacios.

## Agregar una nueva raza (ej. Charolais)

Un solo archivo nuevo y un solo registro:

```php
// 1) src/01-factory/Domain/Charolais.php
class Charolais extends Raza { /* ... */ }

// 2) En RazaFactory::__construct():
'charolais' => fn() => new Charolais(),
```

Cero modificaciones a controladores, servicios o tests.

## Refactorización de puntos de creación

Se refactorizaron **2 puntos** (lab pide mínimo 2):

- [`AnimalController::store()`](Controllers/AnimalController.php)
- [`EstimadorController::estimar()`](Controllers/EstimadorController.php)
