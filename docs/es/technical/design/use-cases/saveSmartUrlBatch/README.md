---
id: DES-UC-029
status: draft
origin: code
sourceOfTruth: code
---

# UC-029 Guardar un lote de Smart URL — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/saveSmartUrlBatch/README.md) | [Análisis](../../../analysis/use-cases/saveSmartUrlBatch/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/saveSmartUrlBatch/README.md) | [Pruebas](../../../implementation/use-cases/saveSmartUrlBatch/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/saveSmartUrlBatch/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `external\save_instances` | servicio web | `classes/external/save_instances.php:53` |
| `external\create_instances` | servicio web | `classes/external/create_instances.php:96` |
| `external\update_instances` | servicio web | `classes/external/update_instances.php:91` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `mod_smarturl_save_instances` | `items[]` (`reference`, `data`) | `reference`, `cmid`, `saved`, `error` | más de 100 elementos |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| course_modules, smarturl | creación, actualización |
