---
id: IMP-UC-028
status: draft
origin: code
sourceOfTruth: code
---

# UC-028 Crear Smart URL por servicio web — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/createSmartUrlsByService/README.md) | [Análisis](../../../analysis/use-cases/createSmartUrlsByService/README.md) | [Diseño](../../../design/use-cases/createSmartUrlsByService/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/createSmartUrlsByService/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/createSmartUrlsByService/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `external\create_instances` | servicio web | `classes/external/create_instances.php:97` | sí |
| `metadata_repository::validate_for_instance` | método | `classes/local/metadata/metadata_repository.php:57` | sí |
| `smarturl_add_instance` | función | `lib.php:78` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Create, read, update and delete through the web services¦Crear, leer, actualizar y eliminar por los servicios web | flujo principal | `tests/external_services_test.php:47` | pasa |
| Availability tree¦Árbol de restricciones de acceso | flujo principal | `tests/field_access_and_availability_test.php:38` | pasa |
| A refused metadata value creates no course module¦Un valor rechazado no crea ningún módulo de curso | RN-010 | `tests/external_services_test.php:177` | pasa |
| Sin prueba automática | A1, A2 |  | sin ejecutar |
