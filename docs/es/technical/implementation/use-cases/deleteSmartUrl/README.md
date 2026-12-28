---
id: IMP-UC-008
status: draft
origin: code
sourceOfTruth: code
---

# UC-008 Eliminar una Smart URL — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteSmartUrl/README.md) | [Análisis](../../../analysis/use-cases/deleteSmartUrl/README.md) | [Diseño](../../../design/use-cases/deleteSmartUrl/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/deleteSmartUrl/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/deleteSmartUrl/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `smarturl_delete_instance` | función | `lib.php:265` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Create, read, update and delete through the web services¦Crear, leer, actualizar y eliminar por los servicios web | flujo principal | `tests/external_services_test.php:46` | pasa |
| Sin prueba automática | A1 |  | sin ejecutar |
