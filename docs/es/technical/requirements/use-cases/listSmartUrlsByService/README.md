---
id: UC-030
name: listSmartUrlsByService
title: Listar las Smart URL de cursos
actor: ExternalSystem
package: Integration
status: draft
origin: code
sourceOfTruth: code
requirement: RF-021
includes:
extends:
entryPoints:
interface: api
---

# UC-030 Listar las Smart URL de cursos

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/listSmartUrlsByService/README.md) | [Diseño](../../../design/use-cases/listSmartUrlsByService/README.md) | [Implementación](../../../implementation/use-cases/listSmartUrlsByService/README.md) | [Pruebas](../../../implementation/use-cases/listSmartUrlsByService/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Sistema externo |
| Paquete | Integración |
| Objetivo | Saber qué recursos tienen los cursos. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-021 |
| Entidades del dominio | SmartUrl, MetadataValue |

## Contexto

Páginas de hasta 200; los datos ocultos se incluyen cuando se piden detalles. Cómo se hace: [Gestionar recursos mediante servicios web](page:guides/developers/manage-resources-through-web-services).

## Precondiciones

- La cuenta del sistema está autorizada en el servicio y tiene `mod/smarturl:manageexternal`.

## Postcondiciones

- Éxito: Una página de actividades con el total.
- Fallo: Nada cambia.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Pide uno o varios cursos. | Devuelve una página de actividades. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | Paso 1 | Ningún identificador de curso es válido. | Devuelve una página vacía. | Fin |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
