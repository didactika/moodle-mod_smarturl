---
id: ANA-UC-036
status: draft
origin: code
sourceOfTruth: code
---

# UC-036 Añadir un tipo de campo — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/addFieldType/README.md) | **Análisis** | [Diseño](../../../design/use-cases/addFieldType/README.md) | [Implementación](../../../implementation/use-cases/addFieldType/README.md) | [Pruebas](../../../implementation/use-cases/addFieldType/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/addFieldType/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| AddFieldTypeApi | frontera | El contrato que implementa la extensión. |
| ExtensionController | control | Encuentra las extensiones instaladas y llama a sus contratos. |
| ResourceField | entidad | Un campo del sitio que describe recursos, con su tipo y su prioridad. |
| MetadataValue | entidad | Un dato de un recurso: el valor de un campo o de una clave propia. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `ExtensionController` lo descarta. |
| A2 | La excepción llega a `MetadataValueController`. |

## Colaboración

![Colaboración](./collaboration.svg)
