---
id: ANA-UC-002
status: draft
origin: code
sourceOfTruth: code
---

# UC-002 Abrir un recurso en su sitio — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openDestination/README.md) | **Análisis** | [Diseño](../../../design/use-cases/openDestination/README.md) | [Implementación](../../../implementation/use-cases/openDestination/README.md) | [Pruebas](../../../implementation/use-cases/openDestination/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/openDestination/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| OpenDestinationView | frontera | La página de redirección. |
| SmartUrlController | control | Comprueba quién lo pide y muestra, guarda, copia, migra o elimina recursos. |
| SmartUrl | entidad | La actividad: un recurso que está en una dirección web, dentro de un curso. |
| ParameterBinding | entidad | Un parámetro de consulta que se añade al enlace, con una variable o un valor fijo. |
| UrlVariable | entidad | Un valor con nombre que cambia según el curso o la persona, para los enlaces. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `SmartUrlController` lo rechaza antes de componer el enlace. |
| A2 | La vista no llama a `recordView`. |

## Colaboración

![Colaboración](./collaboration.svg)
