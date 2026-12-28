---
id: ANA-UC-033
status: draft
origin: code
sourceOfTruth: code
---

# UC-033 Fijar los datos de un recurso — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/setResourceDetails/README.md) | **Análisis** | [Diseño](../../../design/use-cases/setResourceDetails/README.md) | [Implementación](../../../implementation/use-cases/setResourceDetails/README.md) | [Pruebas](../../../implementation/use-cases/setResourceDetails/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/setResourceDetails/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| SetResourceDetailsApi | frontera | El servicio web. |
| MetadataValueController | control | Lee y sustituye los datos de un recurso. |
| ResourceField | entidad | Un campo del sitio que describe recursos, con su tipo y su prioridad. |
| MetadataValue | entidad | Un dato de un recurso: el valor de un campo o de una clave propia. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `MetadataValueController` lo rechaza antes de escribir. |
| A2 | `MetadataValueController` lee antes de escribir. |

## Colaboración

![Colaboración](./collaboration.svg)
