# Patrón 4 — Strategy

**Categoría:** Comportamiento · **GoF:** Strategy

## Problema concreto

`EstimadorPesoService` contenía:

```php
if    ($metodo === 'yolov8')    { /* 30 LOC */ }
elseif ($metodo === 'regresion') { /* 25 LOC */ }
elseif ($metodo === 'tabla')     { /* 15 LOC */ }
```

Tres algoritmos vivían dentro del orquestador, mezclando lógica de comparación con lógica de flujo.

## Participantes GoF

| Rol GoF | Clase |
|---------|-------|
| Strategy (interfaz) | `IAlgoritmoEstimacion` |
| ConcreteStrategies | `AlgoritmoYolov8`, `AlgoritmoRegresionLineal`, `AlgoritmoTablaReferencia` |
| Context | `EstimadorPesoService` |
| Value Object resultado | `ResultadoEstimacion` (readonly) |

## Value Object inmutable

`ResultadoEstimacion` usa propiedades `readonly` (PHP 8.1+). Validación en el constructor. Cero setters.

```php
new ResultadoEstimacion(
    pesoKg: 350.0,
    confianzaPorcentaje: 92.0,
    metodoUsado: 'yolov8',
);
```

## Cambio de estrategia en tiempo de ejecución

`EstimacionController` selecciona la estrategia según el request y la inyecta vía `setEstrategia()`. El Context no contiene `if/else`:

```php
$resultado = $this->estimador->estimar($datos);
```

## Fallback automático

`EstimadorPesoService` recibe **una estrategia primaria + un fallback**. Si la primaria responde `estaDisponible() === false` (ej. el servicio YOLOv8 está caído), el Context conmuta automáticamente al fallback (`AlgoritmoTablaReferencia`).

Cableado por defecto en `AppServiceProvider`:

```php
new EstimadorPesoService(
    estrategia: $app->make(AlgoritmoYolov8::class),
    fallback:   $app->make(AlgoritmoTablaReferencia::class),
);
```

## Agregar un nuevo algoritmo (ej. red neuronal personalizada)

1. Crear `AlgoritmoRedNeuronalUcr implements IAlgoritmoEstimacion`.
2. Registrarlo en el contenedor.

`EstimadorPesoService` no se toca.
