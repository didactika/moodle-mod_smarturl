---
id: IMP-UC-032
status: draft
origin: code
sourceOfTruth: code
---

# UC-032 Eliminar Smart URL por servicio web — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteSmartUrlsByService/README.md) | [Análisis](../../../analysis/use-cases/deleteSmartUrlsByService/README.md) | [Diseño](../../../design/use-cases/deleteSmartUrlsByService/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/deleteSmartUrlsByService/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/deleteSmartUrlsByService/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `external\delete_instances` | servicio web | `classes/external/delete_instances.php:52` | sí |
| `course_module_actions::delete` | método | `classes/local/compat/course_module_actions.php:34` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Create, read, update and delete through the web services¦Crear, leer, actualizar y eliminar por los servicios web | flujo principal | `tests/external_services_test.php:46` | pasa |
| Sin prueba automática | A1 |  | sin ejecutar |
