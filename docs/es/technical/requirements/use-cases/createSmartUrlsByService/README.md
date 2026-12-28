---
id: UC-028
name: createSmartUrlsByService
title: Crear Smart URL por servicio web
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

# UC-028 Crear Smart URL por servicio web

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/createSmartUrlsByService/README.md) | [Diseño](../../../design/use-cases/createSmartUrlsByService/README.md) | [Implementación](../../../implementation/use-cases/createSmartUrlsByService/README.md) | [Pruebas](../../../implementation/use-cases/createSmartUrlsByService/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Sistema externo |
| Paquete | Integración |
| Objetivo | Poner recursos de un catálogo en cursos con una sola llamada. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-020 |
| Entidades del dominio | SmartUrl, Presentation, MetadataValue |

## Contexto

Las restricciones, la visibilidad y la finalización del módulo viajan con cada elemento. Cómo se hace: [Gestionar recursos mediante servicios web](page:guides/developers/manage-resources-through-web-services).

## Precondiciones

- La cuenta tiene además `mod/smarturl:addinstance` en cada curso.

## Postcondiciones

- Éxito: Las actividades existen y cada resultado dice si se creó.
- Fallo: Nada cambia.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Envía los recursos. | Crea cada actividad con sus datos. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | Paso 1 | El número ID ya es de una Smart URL del curso. | Devuelve esa actividad con `created=false`. | Fin |
| A2 | Paso 1 | El árbol de restricciones no es válido. | La llamada falla en ese elemento. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-015 | Crear con un número ID que ya tiene una Smart URL del curso devuelve esa actividad. |
| RN-010 | Un dato se comprueba y normaliza según el tipo de su campo al guardarlo. Los valores ya guardados no se vuelven a comprobar. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
