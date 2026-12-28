---
id: UC-034
name: searchResourceDetails
title: Buscar en los datos de un recurso
actor: ExternalSystem
package: Integration
status: draft
origin: code
sourceOfTruth: code
requirement: RF-022
includes:
extends:
entryPoints:
interface: api
---

# UC-034 Buscar en los datos de un recurso

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/searchResourceDetails/README.md) | [Diseño](../../../design/use-cases/searchResourceDetails/README.md) | [Implementación](../../../implementation/use-cases/searchResourceDetails/README.md) | [Pruebas](../../../implementation/use-cases/searchResourceDetails/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Sistema externo |
| Paquete | Integración |
| Objetivo | Leer los datos visibles, acotados por texto o grupo. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-022 |
| Entidades del dominio | MetadataValue, ResourceField |

## Contexto

El texto solo se busca en campos con búsqueda; los ocultos no aparecen. Cómo se hace: [Gestionar recursos mediante servicios web](page:guides/developers/manage-resources-through-web-services).

## Precondiciones

- El usuario tiene `mod/smarturl:view` en la actividad.

## Postcondiciones

- Éxito: Una página de entradas y el número de cada grupo.
- Fallo: Nada cambia.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Pide con un texto, un grupo y una página. | Devuelve entradas y números por grupo. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | Paso 1 | El usuario no puede ver la actividad. | Se rechaza la llamada. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-011 | Los valores de un campo o una categoría desactivados, y los archivados, se conservan y no se muestran. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
