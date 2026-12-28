---
id: IMP-UC-033
status: draft
origin: code
sourceOfTruth: code
---

# UC-033 Fijar los datos de un recurso — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/setResourceDetails/README.md) | [Análisis](../../../analysis/use-cases/setResourceDetails/README.md) | [Diseño](../../../design/use-cases/setResourceDetails/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/setResourceDetails/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/setResourceDetails/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `external\set_metadata` | servicio web | `classes/external/set_metadata.php:59` | sí |
| `metadata_repository::replace_for_instance` | método | `classes/local/metadata/metadata_repository.php:34` | sí |
| `metadata_repository::prepare` | método | `classes/local/metadata/metadata_repository.php:69` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Create, read, update and delete through the web services¦Crear, leer, actualizar y eliminar por los servicios web | flujo principal | `tests/external_services_test.php:47` | pasa |
| Many details and the life of a field¦Muchos datos y la vida de un campo | RN-011 | `tests/metadata_manager_test.php:36` | pasa |
| A rejected value leaves nothing half saved¦Un valor rechazado no deja nada a medias | RN-010 | `tests/metadata_manager_test.php:90` | pasa |
| Sin prueba automática | A1, A2 |  | sin ejecutar |
