---
id: IMP-UC-036
status: draft
origin: code
sourceOfTruth: code
---

# UC-036 Añadir un tipo de campo — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/addFieldType/README.md) | [Análisis](../../../analysis/use-cases/addFieldType/README.md) | [Diseño](../../../design/use-cases/addFieldType/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/addFieldType/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/addFieldType/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `local\metadata\field_type` | interfaz | `classes/local/metadata/field_type.php:26` | sí |
| `field_types::extensions` | método | `classes/local/metadata/field_types.php:35` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Sin prueba automática | flujo principal, A1, A2 |  | sin ejecutar |
