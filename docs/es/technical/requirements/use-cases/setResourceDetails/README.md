---
id: UC-033
name: setResourceDetails
title: Fijar los datos de un recurso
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

# UC-033 Fijar los datos de un recurso

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/setResourceDetails/README.md) | [Diseño](../../../design/use-cases/setResourceDetails/README.md) | [Implementación](../../../implementation/use-cases/setResourceDetails/README.md) | [Pruebas](../../../implementation/use-cases/setResourceDetails/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Sistema externo |
| Paquete | Integración |
| Objetivo | Mantener los datos de un recurso al día con su origen. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-022 |
| Entidades del dominio | MetadataValue, ResourceField |

## Contexto

El modo sustituye todos los datos o los combina por clave. Cómo se hace: [Gestionar recursos mediante servicios web](page:guides/developers/manage-resources-through-web-services).

## Precondiciones

- El usuario tiene `mod/smarturl:manageexternal`, o `mod/smarturl:editmetadata` en la actividad.

## Postcondiciones

- Éxito: Los datos se guardan; se devuelve el número de datos visibles.
- Fallo: Nada cambia.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Envía las entradas y el modo. | Las sustituye o las combina. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | Paso 1 | Un valor no encaja con su campo. | La llamada falla y nada cambia. | Fin |
| A2 | Paso 1 | El modo es `merge`. | Las claves enviadas sustituyen a las suyas; las demás quedan. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-010 | Un dato se comprueba y normaliza según el tipo de su campo al guardarlo. Los valores ya guardados no se vuelven a comprobar. |
| RN-011 | Los valores de un campo o una categoría desactivados, y los archivados, se conservan y no se muestran. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
