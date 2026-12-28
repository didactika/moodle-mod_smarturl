---
id: ANA-UC-023
status: draft
origin: code
sourceOfTruth: code
---

# UC-023 Fijar los valores de presentación — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/setDisplayDefaults/README.md) | **Análisis** | [Diseño](../../../design/use-cases/setDisplayDefaults/README.md) | [Implementación](../../../implementation/use-cases/setDisplayDefaults/README.md) | [Pruebas](../../../implementation/use-cases/setDisplayDefaults/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/setDisplayDefaults/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| SetDisplayDefaultsView | frontera | La página de ajustes. |
| SiteDefaultsController | control | Guarda lo que el sitio fija para los recursos nuevos. |
| SiteDefaults | entidad | Con qué empieza una actividad nueva y los iconos por tipo de archivo. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `SiteDefaultsController` refresca las cachés. |

## Colaboración

![Colaboración](./collaboration.svg)
