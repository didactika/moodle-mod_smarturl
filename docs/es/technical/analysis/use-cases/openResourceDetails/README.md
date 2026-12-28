---
id: ANA-UC-004
status: draft
origin: code
sourceOfTruth: code
---

# UC-004 Leer los datos de un recurso en la página del curso — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openResourceDetails/README.md) | **Análisis** | [Diseño](../../../design/use-cases/openResourceDetails/README.md) | [Implementación](../../../implementation/use-cases/openResourceDetails/README.md) | [Pruebas](../../../implementation/use-cases/openResourceDetails/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/openResourceDetails/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| OpenResourceDetailsView | frontera | El diálogo de los datos. |
| SmartUrlController | control | Comprueba quién lo pide y muestra, guarda, copia, migra o elimina recursos. |
| MetadataValue | entidad | Un dato de un recurso: el valor de un campo o de una clave propia. |
| ResourceField | entidad | Un campo del sitio que describe recursos, con su tipo y su prioridad. |
| Category | entidad | Un grupo de campos de recurso. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | La vista no se dibuja. |

## Colaboración

![Colaboración](./collaboration.svg)
