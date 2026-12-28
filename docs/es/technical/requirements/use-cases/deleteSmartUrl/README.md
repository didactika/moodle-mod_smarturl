---
id: UC-008
name: deleteSmartUrl
title: Eliminar una Smart URL
actor: Teacher
package: Authoring
status: draft
origin: code
sourceOfTruth: code
requirement: RF-008
includes:
extends:
entryPoints:
interface: screens
---

# UC-008 Eliminar una Smart URL

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/deleteSmartUrl/README.md) | [Diseño](../../../design/use-cases/deleteSmartUrl/README.md) | [Implementación](../../../implementation/use-cases/deleteSmartUrl/README.md) | [Pruebas](../../../implementation/use-cases/deleteSmartUrl/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Profesorado |
| Paquete | Edición |
| Objetivo | Quitar un recurso de un curso. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-008 |
| Entidades del dominio | SmartUrl, MetadataValue |

## Contexto

Moodle elimina el módulo del curso con sus propios permisos; el plugin borra sus registros.

## Precondiciones

- La persona puede gestionar actividades en el curso.

## Postcondiciones

- Éxito: La actividad y sus datos desaparecen.
- Fallo: La actividad permanece.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona **Eliminar** en la actividad y confirma. | Elimina el módulo; el plugin borra la instancia y sus datos. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | Paso 1 | La persona cancela la confirmación. | No se borra nada. | Fin |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
