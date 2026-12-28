---
id: IMP-UC-030
status: draft
origin: code
sourceOfTruth: code
---

# UC-030 Listar las Smart URL de cursos — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/listSmartUrlsByService/README.md) | [Análisis](../../../analysis/use-cases/listSmartUrlsByService/README.md) | [Diseño](../../../design/use-cases/listSmartUrlsByService/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/listSmartUrlsByService/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/listSmartUrlsByService/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `external\get_instances` | servicio web | `classes/external/get_instances.php:58` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Create, read, update and delete through the web services¦Crear, leer, actualizar y eliminar por los servicios web | flujo principal | `tests/external_services_test.php:46` | pasa |
| Sin prueba automática | A1 |  | sin ejecutar |
