---
id: DES-UC-034
status: draft
origin: code
sourceOfTruth: code
---

# UC-034 Buscar en los datos de un recurso — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/searchResourceDetails/README.md) | [Análisis](../../../analysis/use-cases/searchResourceDetails/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/searchResourceDetails/README.md) | [Pruebas](../../../implementation/use-cases/searchResourceDetails/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/searchResourceDetails/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `external\get_metadata` | servicio web | `classes/external/get_metadata.php:60` |
| `metadata_repository::for_instance` | método | `classes/local/metadata/metadata_repository.php:103` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `mod_smarturl_get_metadata` | `cmid`, `query`, `group`, `page`, `perpage` | `items`, `groups`, `total`, `hasmore` | sin capacidad |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| smarturl_meta_value | lectura |
