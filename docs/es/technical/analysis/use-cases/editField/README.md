---
id: ANA-UC-018
status: draft
origin: code
sourceOfTruth: code
---

# UC-018 Cambiar un campo de recurso — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/editField/README.md) | **Análisis** | [Diseño](../../../design/use-cases/editField/README.md) | [Implementación](../../../implementation/use-cases/editField/README.md) | [Pruebas](../../../implementation/use-cases/editField/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/editField/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| EditFieldView | frontera | El diálogo de la página de configuración. |
| ResourceFieldController | control | Lista y cambia los campos de recurso del sitio. |
| ResourceField | entidad | Un campo del sitio que describe recursos, con su tipo y su prioridad. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | La vista conserva el diálogo. |
| A2 | La vista no envía nada. |

## Colaboración

![Colaboración](./collaboration.svg)
