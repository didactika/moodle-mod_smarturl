---
id: DES-UC-033
status: draft
origin: code
sourceOfTruth: code
---

# UC-033 Fijar los datos de un recurso — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/setResourceDetails/README.md) | [Análisis](../../../analysis/use-cases/setResourceDetails/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/setResourceDetails/README.md) | [Pruebas](../../../implementation/use-cases/setResourceDetails/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/setResourceDetails/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `external\set_metadata` | servicio web | `classes/external/set_metadata.php:59` |
| `metadata_repository::replace_for_instance` | método | `classes/local/metadata/metadata_repository.php:34` |
| `metadata_repository::prepare` | método | `classes/local/metadata/metadata_repository.php:69` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `mod_smarturl_set_metadata` | `cmid`, `entries[]`, `mode` | `cmid`, `count` | sin capacidad; valor no válido |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| smarturl_meta_value | creación, borrado |
