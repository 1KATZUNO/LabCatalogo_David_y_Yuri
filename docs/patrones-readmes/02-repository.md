# Patrón 2 — Repository

**Categoría:** Estructural (no GoF clásico) · **Origen:** DDD / Martin Fowler

## Problema concreto

`Animal::where('rancho_id', $id)->with('registrosPeso')->get()` aparecía repetido en `ReporteService`, `EstimadorService` y `DashboardController`. Agregar cache Redis a esa consulta obligaba a encontrar y modificar los **3 puntos** uno por uno.

## Participantes

| Rol | Clase |
|-----|-------|
| Repository Interface | `IAnimalRepository` (sin rastro de Eloquent) |
| Concrete Repository | `EloquentAnimalRepository` (producción) |
| In-Memory Repository | `InMemoryAnimalRepository` (tests sin BD) |
| Cliente | `ReporteService` (depende solo de la interfaz) |

## Métodos de la interfaz

Todos hablan el lenguaje del dominio, no de SQL:

```php
findByArete(string $arete): ?Animal
findAllByRancho(int $ranchoId): array
save(Animal $animal): void
delete(int $id): void
```

## Decisiones de implementación

1. **Entidad de dominio independiente del ORM.** `Animal` y `RegistroPeso` viven en `App\Domain` y no extienden `Model`. Eso permite que `InMemoryAnimalRepository` use objetos puros.
2. **Mapeo en el repositorio Eloquent.** `EloquentAnimalRepository::toDomain()` traduce filas Eloquent a entidades de dominio. Es el único punto que conoce columnas y relaciones.
3. **Registro en ServiceProvider** según la instrucción del lab:
   ```php
   $this->app->bind(IAnimalRepository::class, EloquentAnimalRepository::class);
   ```
4. **`ReporteService` refactorizado.** Recibe `IAnimalRepository` por constructor. Ya no llama `Animal::` directamente.

## Beneficios concretos

- **Migrar ORM** (Eloquent → Doctrine): un solo archivo nuevo, un solo cambio de bind.
- **Cache Redis**: se aplica en un decorador `CachedAnimalRepository implements IAnimalRepository` sin tocar los servicios.
- **Tests unitarios**: `new ReporteService(new InMemoryAnimalRepository())` — cero base de datos, cero mocks.
