---
id: ANA-UC-003
status: draft
origin: code
sourceOfTruth: code
---

# UC-003 Mostrar un recurso en la página del curso — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/showResourceInCourse/README.md) | **Análisis** | [Diseño](../../../design/use-cases/showResourceInCourse/README.md) | [Implementación](../../../implementation/use-cases/showResourceInCourse/README.md) | [Pruebas](../../../implementation/use-cases/showResourceInCourse/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/showResourceInCourse/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| ShowResourceInCourseView | frontera | El recurso bajo la actividad, en la página del curso. |
| SmartUrlController | control | Comprueba quién lo pide y muestra, guarda, copia, migra o elimina recursos. |
| SmartUrl | entidad | La actividad: un recurso que está en una dirección web, dentro de un curso. |
| Presentation | entidad | Cómo se ve el recurso en la página del curso, dónde se abre y cómo se muestra. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | Se captura la excepción y el destino cuenta como enlace. |

## Colaboración

![Colaboración](./collaboration.svg)
