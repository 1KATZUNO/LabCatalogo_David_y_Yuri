# Lab — Catálogo de Patrones en BovWeight CR

**Curso:** IF7100 — Ingeniería del Software I
**Profesor:** Lic. Alonso Chavarría Cubero
**Sede:** UCR — Guanacaste
**Estudiantes:** David y Yuri

Proyecto **Laravel 11** que implementa 4 patrones de diseño (Factory, Repository, Observer, Strategy) sobre el dominio de BovWeight CR.

## Stack

- **PHP** 8.3+
- **Laravel** 11.x
- **PHPUnit** 11
- **SQLite** por defecto (cero configuración para correr migraciones y tests)

## Cómo correr el proyecto

```bash
# 1. Instalar dependencias
composer install

# 2. Copiar el .env de ejemplo
cp .env.example .env
php artisan key:generate

# 3. Crear la base de datos SQLite y correr migraciones
touch database/database.sqlite
php artisan migrate

# 4. Levantar el server
php artisan serve

# 5. (En otra terminal) probar las rutas
curl http://127.0.0.1:8000/api/razas
curl "http://127.0.0.1:8000/api/razas/info?raza=brahman"
```

## Cómo correr los tests

```bash
php artisan test
# o directamente:
./vendor/bin/phpunit
```

## Rutas API expuestas

| Método | Ruta | Patrón demostrado |
|--------|------|-------------------|
| `GET` | `/api/razas` | Factory (lista razas registradas) |
| `GET` | `/api/razas/info?raza=brahman` | Factory (info de una raza) |
| `POST` | `/api/razas/estimar-peso` | Factory + cálculo por raza |
| `GET` | `/api/ranchos/{id}/reporte/progreso` | Repository |
| `POST` | `/api/estimaciones` | Strategy (cambio de algoritmo en runtime) |

## Patrones implementados

| # | Patrón | Categoría | Archivos clave |
|---|--------|-----------|-----------------|
| 1 | [Factory Method](docs/patrones-readmes/01-factory.md) | Creacional · GoF | `app/Contracts/IRazaFactory.php`, `app/Factories/RazaFactory.php`, `app/Domain/{Raza,Brahman,Nelore,Angus}.php` |
| 2 | [Repository](docs/patrones-readmes/02-repository.md) | Estructural · DDD | `app/Contracts/IAnimalRepository.php`, `app/Repositories/{Eloquent,InMemory}AnimalRepository.php`, `app/Domain/AnimalEntity.php`, `app/Models/Animal.php` |
| 3 | [Observer](docs/patrones-readmes/03-observer.md) | Comportamiento · GoF | `app/Subject/RegistroPesoSubject.php`, `app/Observers/{NotificadorPropietario,RecalculadorICC,WebhookSenasa,AlertaSMS}.php` |
| 4 | [Strategy](docs/patrones-readmes/04-strategy.md) | Comportamiento · GoF | `app/Services/EstimadorPesoService.php`, `app/Strategies/Algoritmo{Yolov8,RegresionLineal,TablaReferencia}.php` |

Los bindings de cada patrón están en `app/Providers/AppServiceProvider.php`.

## Estructura de carpetas relevantes

```
.
├── app/
│   ├── Contracts/          # Interfaces (Factory, Repository, Observer, Strategy)
│   ├── Domain/             # Raza, AnimalEntity, RegistroPeso, ResultadoEstimacion
│   ├── Factories/          # RazaFactory
│   ├── Repositories/       # EloquentAnimalRepository, InMemoryAnimalRepository
│   ├── Observers/          # 4 observers para RegistroPesoSubject
│   ├── Subject/            # RegistroPesoSubject
│   ├── Strategies/         # 3 algoritmos de estimacion
│   ├── Services/           # ReporteService, EstimadorPesoService
│   ├── Http/Controllers/   # RazaController, ReporteController, EstimacionController
│   ├── Models/             # Animal, RegistroPeso (Eloquent)
│   └── Providers/          # AppServiceProvider (bindings)
├── routes/
│   ├── api.php             # Rutas REST
│   └── web.php
├── database/migrations/    # animales, registros_peso
├── tests/Unit/             # PHPUnit (1 test por patron)
└── docs/
    ├── patrones-readmes/   # Explicacion detallada de cada patron
    └── codigo-pre-laravel/ # Codigo original antes del scaffold Laravel
```

## Tests incluidos

| Archivo | Patrón | Qué cubre |
|---------|--------|-----------|
| `tests/Unit/RazaFactoryTest.php` | Factory | Crear razas, case-insensitive, raza desconocida, agregar Angus sin tocar clientes |
| `tests/Unit/InMemoryAnimalRepositoryTest.php` | Repository | save, findByArete, findAllByRancho, delete (sin BD) |
| `tests/Unit/RegistroPesoSubjectTest.php` | Observer | Notificación a todos los suscritos, desuscribir, no duplicar |
| `tests/Unit/EstimadorPesoServiceTest.php` | Strategy | Estrategia primaria, fallback automático, cambio en runtime |

## Convenciones

- **Conventional Commits** (`feat:`, `fix:`, `refactor:`, etc.).
- **Constructor injection** en todas partes.
- `vendor/` y `.env` excluidos del repo.
