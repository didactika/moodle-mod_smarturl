---
id: IMP-UC-034
status: draft
origin: code
sourceOfTruth: code
---

# UC-034 Buscar en los datos de un recurso — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/searchResourceDetails/README.md) | [Análisis](../../../analysis/use-cases/searchResourceDetails/README.md) | [Diseño](../../../design/use-cases/searchResourceDetails/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/searchResourceDetails/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/searchResourceDetails/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `external\get_metadata` | servicio web | `classes/external/get_metadata.php:60` | sí |
| `metadata_repository::for_instance` | método | `classes/local/metadata/metadata_repository.php:131` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Create, read, update and delete through the web services¦Crear, leer, actualizar y eliminar por los servicios web | flujo principal | `tests/external_services_test.php:47` | pasa |
| Sin prueba automática | A1 |  | sin ejecutar |
