# Lab — Catálogo de Patrones en BovWeight CR

**Curso:** IF7100 — Ingeniería del Software I
**Profesor:** Lic. Alonso Chavarría Cubero
**Sede:** UCR — Guanacaste
**Estudiantes:** David y Yuri

Repositorio con la implementación de **4 patrones de diseño** aplicados al proyecto BovWeight CR. Cada patrón vive en su propio directorio con su `README.md` explicando el problema concreto, los participantes GoF y las decisiones de implementación.

## Patrones implementados

| # | Patrón | Categoría | Caso de aplicación |
|---|--------|-----------|--------------------|
| 1 | [Factory Method](src/01-factory/README.md) | Creacional · GoF | `RazaFactory` (Brahman, Nelore, Angus) |
| 2 | [Repository](src/02-repository/README.md) | Estructural · DDD/Fowler | `IAnimalRepository` (Eloquent + InMemory) |
| 3 | [Observer](src/03-observer/README.md) | Comportamiento · GoF | `RegistroPesoSubject` + 4 observadores |
| 4 | [Strategy](src/04-strategy/README.md) | Comportamiento · GoF | 3 algoritmos de estimación de peso + fallback |

## Estructura

```
.
├── README.md
├── src/
│   ├── 01-factory/
│   │   ├── README.md
│   │   ├── Contracts/         # IRazaFactory
│   │   ├── Domain/            # Raza, Brahman, Nelore, Angus
│   │   ├── Factories/         # RazaFactory (mapa asociativo)
│   │   ├── Controllers/       # 2 puntos refactorizados
│   │   └── AppServiceProvider.php
│   ├── 02-repository/
│   │   ├── README.md
│   │   ├── Contracts/         # IAnimalRepository
│   │   ├── Domain/            # Animal, RegistroPeso (sin Eloquent)
│   │   ├── Repositories/      # Eloquent + InMemory
│   │   ├── Services/          # ReporteService refactorizado
│   │   └── AppServiceProvider.php
│   ├── 03-observer/
│   │   ├── README.md
│   │   ├── Contracts/         # IRegistroPesoObserver
│   │   ├── Subject/           # RegistroPesoSubject
│   │   ├── Observers/         # 4 observadores (uno agregado sin tocar nada)
│   │   ├── Domain/            # RegistroPeso
│   │   └── Tests/             # PHPUnit con spies
│   └── 04-strategy/
│       ├── README.md
│       ├── Contracts/         # IAlgoritmoEstimacion
│       ├── Domain/            # ResultadoEstimacion (readonly)
│       ├── Strategies/        # YOLOv8, RegresionLineal, TablaReferencia
│       ├── Services/          # EstimadorPesoService (Context)
│       ├── Controllers/       # Cambio de estrategia en runtime
│       └── AppServiceProvider.php
```

## Convenciones

- **PHP 8.1+** (constructor property promotion, `readonly`, `match`).
- **Sin acoplamiento a Laravel** en las clases núcleo — los `use` de Laravel viven solo en adaptadores y service providers.
- **Constructor injection** en todas partes.
- **Commits**: Conventional Commits.

## Cómo navegar

Para cada patrón, primero leer `src/0X-yyy/README.md` (problema → solución → decisiones), después comparar interfaz vs implementaciones concretas, y por último mirar el cliente / contexto donde se usa.
