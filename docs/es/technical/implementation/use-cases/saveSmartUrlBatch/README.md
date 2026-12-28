---
id: IMP-UC-029
status: draft
origin: code
sourceOfTruth: code
---

# UC-029 Guardar un lote de Smart URL — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/saveSmartUrlBatch/README.md) | [Análisis](../../../analysis/use-cases/saveSmartUrlBatch/README.md) | [Diseño](../../../design/use-cases/saveSmartUrlBatch/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/saveSmartUrlBatch/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/saveSmartUrlBatch/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `external\save_instances` | servicio web | `classes/external/save_instances.php:53` | sí |
| `external\create_instances` | servicio web | `classes/external/create_instances.php:97` | sí |
| `external\update_instances` | servicio web | `classes/external/update_instances.php:92` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| A batch reuses an ID number¦Un lote reutiliza un número ID | flujo principal | `tests/resource_experience_test.php:137` | pasa |
| Sin prueba automática | A1, A2 |  | sin ejecutar |
