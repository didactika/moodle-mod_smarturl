---
id: ANA-UC-026
status: draft
origin: code
sourceOfTruth: code
---

# UC-026 Leer lo que necesita un editor de recursos — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/readEditorContext/README.md) | **Análisis** | [Diseño](../../../design/use-cases/readEditorContext/README.md) | [Implementación](../../../implementation/use-cases/readEditorContext/README.md) | [Pruebas](../../../implementation/use-cases/readEditorContext/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/readEditorContext/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| ReadEditorContextApi | frontera | El servicio web. |
| ResourceFieldController | control | Lista y cambia los campos de recurso del sitio. |
| UrlVariableController | control | Lista y cambia las variables de URL del sitio. |
| ResourceField | entidad | Un campo del sitio que describe recursos, con su tipo y su prioridad. |
| UrlVariable | entidad | Un valor con nombre que cambia según el curso o la persona, para los enlaces. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `ResourceFieldController` lo rechaza. |

## Colaboración

![Colaboración](./collaboration.svg)
