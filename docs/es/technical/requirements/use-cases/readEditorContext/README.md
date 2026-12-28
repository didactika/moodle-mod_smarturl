---
id: UC-026
name: readEditorContext
title: Leer lo que necesita un editor de recursos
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

# UC-026 Leer lo que necesita un editor de recursos

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/readEditorContext/README.md) | [Diseño](../../../design/use-cases/readEditorContext/README.md) | [Implementación](../../../implementation/use-cases/readEditorContext/README.md) | [Pruebas](../../../implementation/use-cases/readEditorContext/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Sistema externo |
| Paquete | Integración |
| Objetivo | Construir un formulario propio con el catálogo y los valores de una actividad. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-019 |
| Entidades del dominio | Category, ResourceField, UrlVariable, Presentation, Translation |

## Contexto

Una llamada devuelve categorías, campos, variables, idiomas, presentación y traducciones. Cómo se hace: [Gestionar recursos mediante servicios web](page:guides/developers/manage-resources-through-web-services).

## Precondiciones

- El usuario tiene `moodle/course:manageactivities` en la actividad, o `mod/smarturl:addinstance` en el curso.

## Postcondiciones

- Éxito: El catálogo en JSON.
- Fallo: Nada cambia.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Pide el contexto de un curso o actividad. | Devuelve el catálogo activado y los valores actuales. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | Paso 1 | El usuario no tiene la capacidad. | Se rechaza la llamada. | Fin |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
