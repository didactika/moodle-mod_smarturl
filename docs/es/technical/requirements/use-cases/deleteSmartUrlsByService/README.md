---
id: UC-032
name: deleteSmartUrlsByService
title: Eliminar Smart URL por servicio web
actor: ExternalSystem
package: Integration
status: draft
origin: code
sourceOfTruth: code
requirement: RF-020
includes:
extends:
entryPoints:
interface: api
---

# UC-032 Eliminar Smart URL por servicio web

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/deleteSmartUrlsByService/README.md) | [Diseño](../../../design/use-cases/deleteSmartUrlsByService/README.md) | [Implementación](../../../implementation/use-cases/deleteSmartUrlsByService/README.md) | [Pruebas](../../../implementation/use-cases/deleteSmartUrlsByService/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Sistema externo |
| Paquete | Integración |
| Objetivo | Quitar recursos que el otro sistema ya no tiene. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-020 |
| Entidades del dominio | SmartUrl |

## Contexto

El borrado pasa por el formato de curso de Moodle. Cómo se hace: [Gestionar recursos mediante servicios web](page:guides/developers/manage-resources-through-web-services).

## Precondiciones

- La cuenta del sistema está autorizada en el servicio y tiene `mod/smarturl:manageexternal`.

## Postcondiciones

- Éxito: Las actividades se eliminan.
- Fallo: Nada cambia.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Envía id de módulos. | Elimina cada Smart URL. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | Paso 1 | Un id no es de una Smart URL. | Su resultado lleva `deleted=false`. | Fin |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
