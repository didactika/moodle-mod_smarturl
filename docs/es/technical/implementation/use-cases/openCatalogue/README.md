---
id: IMP-UC-013
status: draft
origin: code
sourceOfTruth: code
---

# UC-013 Consultar el catálogo del sitio — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openCatalogue/README.md) | [Análisis](../../../analysis/use-cases/openCatalogue/README.md) | [Diseño](../../../design/use-cases/openCatalogue/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/openCatalogue/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/openCatalogue/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `admin.php` | página | `admin.php:29` | sí |
| `schema_catalogue::props` | método | `classes/local/metadata/schema_catalogue.php:143` | sí |
| `external\list_meta_types` | servicio web | `classes/external/list_meta_types.php:56` | sí |
| `external\list_param_defs` | servicio web | `classes/external/list_param_defs.php:56` | sí |
| `mod_smarturl/admin_config` | módulo AMD | `amd/src/admin_config.js:24` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Search and status filters of the fields¦Búsqueda y filtros de estado de los campos | paso 2 | `tests/behat/catalogue.feature:22` | pasa |
| Sin prueba automática | A1, A2 |  | sin ejecutar |
