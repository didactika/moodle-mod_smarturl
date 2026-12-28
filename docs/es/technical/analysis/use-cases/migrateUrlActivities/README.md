---
id: ANA-UC-025
status: draft
origin: code
sourceOfTruth: code
---

# UC-025 Migrar actividades URL — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/migrateUrlActivities/README.md) | **Análisis** | [Diseño](../../../design/use-cases/migrateUrlActivities/README.md) | [Implementación](../../../implementation/use-cases/migrateUrlActivities/README.md) | [Pruebas](../../../implementation/use-cases/migrateUrlActivities/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/migrateUrlActivities/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| MigrateUrlActivitiesCommand | frontera | El comando. |
| SmartUrlController | control | Comprueba quién lo pide y muestra, guarda, copia, migra o elimina recursos. |
| SmartUrl | entidad | La actividad: un recurso que está en una dirección web, dentro de un curso. |
| ParameterBinding | entidad | Un parámetro de consulta que se añade al enlace, con una variable o un valor fijo. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `SmartUrlController` lanza una excepción. |
| A2 | `SmartUrlController` solo cuenta. |
| A3 | `ParameterBinding` no encuentra equivalente a una variable; `SmartUrlController` informa de la URL como omitida. |
| A4 | `SmartUrlController` deshace los cambios de esa URL e informa de ella como fallida. |

## Colaboración

![Colaboración](./collaboration.svg)
