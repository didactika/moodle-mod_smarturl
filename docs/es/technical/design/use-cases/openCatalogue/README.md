---
id: DES-UC-013
status: draft
origin: code
sourceOfTruth: code
---

# UC-013 Consultar el catálogo del sitio — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openCatalogue/README.md) | [Análisis](../../../analysis/use-cases/openCatalogue/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/openCatalogue/README.md) | [Pruebas](../../../implementation/use-cases/openCatalogue/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/openCatalogue/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `admin.php` | página | `admin.php:29` |
| `schema_catalogue::props` | método | `classes/local/metadata/schema_catalogue.php:143` |
| `external\list_meta_types` | servicio web | `classes/external/list_meta_types.php:56` |
| `external\list_param_defs` | servicio web | `classes/external/list_param_defs.php:56` |
| `mod_smarturl/admin_config` | módulo AMD | `amd/src/admin_config.js:24` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `admin.php` | `tab` | página | no administra el sitio |
| `mod_smarturl_list_meta_types, mod_smarturl_list_param_defs` | `enabledonly`, `page`, `perpage` | `items`, `total`, `hasmore` | sin capacidad |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| smarturl_meta_category, smarturl_meta_type, smarturl_param_def | lectura |
