---
id: ANA-UC-020
status: draft
origin: code
sourceOfTruth: code
---

# UC-020 Añadir una variable de URL — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/createVariable/README.md) | **Análisis** | [Diseño](../../../design/use-cases/createVariable/README.md) | [Implementación](../../../implementation/use-cases/createVariable/README.md) | [Pruebas](../../../implementation/use-cases/createVariable/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/createVariable/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| CreateVariableView | frontera | El diálogo de la página de configuración. |
| UrlVariableController | control | Lista y cambia las variables de URL del sitio. |
| UrlVariable | entidad | Un valor con nombre que cambia según el curso o la persona, para los enlaces. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | La vista conserva el diálogo. |
| A2 | La vista no envía nada. |

## Colaboración

![Colaboración](./collaboration.svg)
