---
id: UC-003
name: showResourceInCourse
title: Mostrar un recurso en la página del curso
actor: Participant
package: Viewing
status: draft
origin: code
sourceOfTruth: code
requirement: RF-003
includes:
extends:
entryPoints:
interface: screens
---

# UC-003 Mostrar un recurso en la página del curso

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/showResourceInCourse/README.md) | [Diseño](../../../design/use-cases/showResourceInCourse/README.md) | [Implementación](../../../implementation/use-cases/showResourceInCourse/README.md) | [Pruebas](../../../implementation/use-cases/showResourceInCourse/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Participante |
| Paquete | Consulta |
| Objetivo | Usar el recurso sin salir del curso. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-003 |
| Entidades del dominio | SmartUrl, Presentation |

## Contexto

Una actividad que se abre **En el curso** (`INLINE`) tiene debajo un control que carga el recurso. Cómo se hace: [Cómo se ve y se abre un recurso](page:concepts/presentation).

## Precondiciones

- La apertura de la actividad es `INLINE` y el destino no es un enlace simple.

## Postcondiciones

- Éxito: El recurso está en la página del curso y se registra la vista.
- Fallo: La página del curso queda como estaba.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Abre el control de debajo de la actividad. | Inserta el reproductor y registra la vista. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | Paso 1 | No se puede componer el destino. | No se muestra el control. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-008 | Una dirección se incrusta cuando un reproductor o la detección propia la reconocen como medio o documento; si no, es un enlace. |
| RN-017 | El título y la descripción siguen la traducción del idioma de la persona, cuando la hay. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
