---
id: ANA-UC-034
status: draft
origin: code
sourceOfTruth: code
---

# UC-034 Buscar en los datos de un recurso — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/searchResourceDetails/README.md) | **Análisis** | [Diseño](../../../design/use-cases/searchResourceDetails/README.md) | [Implementación](../../../implementation/use-cases/searchResourceDetails/README.md) | [Pruebas](../../../implementation/use-cases/searchResourceDetails/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/searchResourceDetails/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| SearchResourceDetailsApi | frontera | El servicio web. |
| MetadataValueController | control | Lee y sustituye los datos de un recurso. |
| MetadataValue | entidad | Un dato de un recurso: el valor de un campo o de una clave propia. |
| ResourceField | entidad | Un campo del sitio que describe recursos, con su tipo y su prioridad. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `MetadataValueController` lo rechaza. |

## Colaboración

![Colaboración](./collaboration.svg)
