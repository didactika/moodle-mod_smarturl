---
id: ANA-UC-022
status: draft
origin: code
sourceOfTruth: code
---

# UC-022 Eliminar una variable de URL — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteVariable/README.md) | **Análisis** | [Diseño](../../../design/use-cases/deleteVariable/README.md) | [Implementación](../../../implementation/use-cases/deleteVariable/README.md) | [Pruebas](../../../implementation/use-cases/deleteVariable/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/deleteVariable/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| DeleteVariableView | frontera | El diálogo de la página de configuración. |
| UrlVariableController | control | Lista y cambia las variables de URL del sitio. |
| UrlVariable | entidad | Un valor con nombre que cambia según el curso o la persona, para los enlaces. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | La vista no envía nada. |

## Colaboración

![Colaboración](./collaboration.svg)
