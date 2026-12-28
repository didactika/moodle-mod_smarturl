---
id: ANA-UC-019
status: draft
origin: code
sourceOfTruth: code
---

# UC-019 Eliminar un campo de recurso — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteField/README.md) | **Análisis** | [Diseño](../../../design/use-cases/deleteField/README.md) | [Implementación](../../../implementation/use-cases/deleteField/README.md) | [Pruebas](../../../implementation/use-cases/deleteField/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/deleteField/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| DeleteFieldView | frontera | El diálogo de la página de configuración. |
| ResourceFieldController | control | Lista y cambia los campos de recurso del sitio. |
| ResourceField | entidad | Un campo del sitio que describe recursos, con su tipo y su prioridad. |
| MetadataValue | entidad | Un dato de un recurso: el valor de un campo o de una clave propia. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `ResourceFieldController` archiva los valores antes de borrar. |
| A2 | La vista no envía nada. |

## Colaboración

![Colaboración](./collaboration.svg)
