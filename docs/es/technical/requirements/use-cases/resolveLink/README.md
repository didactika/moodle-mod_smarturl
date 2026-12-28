---
id: UC-027
name: resolveLink
title: Comprobar cómo se compone un enlace
actor: ExternalSystem
package: Integration
status: draft
origin: code
sourceOfTruth: code
requirement: RF-019
includes:
extends:
entryPoints:
interface: api
---

# UC-027 Comprobar cómo se compone un enlace

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/resolveLink/README.md) | [Diseño](../../../design/use-cases/resolveLink/README.md) | [Implementación](../../../implementation/use-cases/resolveLink/README.md) | [Pruebas](../../../implementation/use-cases/resolveLink/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Sistema externo |
| Paquete | Integración |
| Objetivo | Ver la dirección que dan una plantilla y sus parámetros. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-019 |
| Entidades del dominio | UrlVariable, ParameterBinding |

## Contexto

Los valores son los del usuario que llama y los de un curso. Cómo se hace: [Gestionar recursos mediante servicios web](page:guides/developers/manage-resources-through-web-services).

## Precondiciones

- El usuario tiene `mod/smarturl:manageschema`.

## Postcondiciones

- Éxito: La dirección compuesta.
- Fallo: Nada cambia.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Envía una plantilla y sus parámetros. | Devuelve la dirección. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | Paso 1 | El curso no existe. | Se usa el curso del sitio. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-002 | Cada \{\{clave\}\} de un enlace y cada parámetro se sustituye por el valor de la persona y del curso, codificado para una URL. Después de `#` no se sustituye nada. |
| RN-004 | Una fila de parámetro sin nombre se ignora. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
