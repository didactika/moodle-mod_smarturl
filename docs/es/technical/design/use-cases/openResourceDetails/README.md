---
id: DES-UC-004
status: draft
origin: code
sourceOfTruth: code
---

# UC-004 Leer los datos de un recurso en la página del curso — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openResourceDetails/README.md) | [Análisis](../../../analysis/use-cases/openResourceDetails/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/openResourceDetails/README.md) | [Pruebas](../../../implementation/use-cases/openResourceDetails/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/openResourceDetails/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `smarturl_cm_info_view` | función | `lib.php:413` |
| `metadata_repository::for_instance` | método | `classes/local/metadata/metadata_repository.php:103` |
| `mod_smarturl/resource_tools` | módulo AMD | `amd/src/resource_tools.js:15` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `mod_smarturl\output\renderer::resource_tools` | `fields`, `description`, `placement` | botón y contenido del diálogo | ninguno |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| smarturl, smarturl_meta_value, smarturl_meta_type, smarturl_meta_category | lectura |
