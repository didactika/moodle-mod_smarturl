---
id: IMP-UC-031
status: draft
origin: code
sourceOfTruth: code
---

# UC-031 Actualizar Smart URL por servicio web — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/updateSmartUrlsByService/README.md) | [Análisis](../../../analysis/use-cases/updateSmartUrlsByService/README.md) | [Diseño](../../../design/use-cases/updateSmartUrlsByService/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/updateSmartUrlsByService/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/updateSmartUrlsByService/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `external\update_instances` | servicio web | `classes/external/update_instances.php:92` | sí |
| `smarturl_update_instance` | función | `lib.php:157` | sí |
| `presentation::legacy` | método | `classes/local/presentation.php:70` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Create, read, update and delete through the web services¦Crear, leer, actualizar y eliminar por los servicios web | flujo principal | `tests/external_services_test.php:47` | pasa |
| A display mode changes a saved presentation¦El modo de visualización cambia una presentación guardada | flujo principal, RN-006 | `tests/external_services_test.php:148` | pasa |
| Sin prueba automática | A1 |  | sin ejecutar |
