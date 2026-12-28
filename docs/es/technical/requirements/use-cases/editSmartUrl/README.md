---
id: UC-007
name: editSmartUrl
title: Cambiar una Smart URL
actor: Teacher
package: Authoring
status: draft
origin: code
sourceOfTruth: code
requirement: RF-007
includes:
extends:
entryPoints:
interface: screens
---

# UC-007 Cambiar una Smart URL

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/editSmartUrl/README.md) | [Diseño](../../../design/use-cases/editSmartUrl/README.md) | [Implementación](../../../implementation/use-cases/editSmartUrl/README.md) | [Pruebas](../../../implementation/use-cases/editSmartUrl/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Profesorado |
| Paquete | Edición |
| Objetivo | Cambiar el enlace, el aspecto o los datos de un recurso. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-007 |
| Entidades del dominio | SmartUrl, Presentation, ParameterBinding, MetadataValue, Translation |

## Contexto

El mismo formulario, con los valores actuales. Lo que una persona no puede cambiar queda bloqueado y no se guarda. Cómo se hace: [Añadir o cambiar un Smart URL](page:guides/teachers/add-a-smart-url).

## Precondiciones

- La persona puede gestionar actividades en el curso.

## Postcondiciones

- Éxito: Se guardan los grupos que la persona puede editar.
- Fallo: Un enlace no válido (A1) o un dato rechazado (A3) no cambian nada.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Abre los ajustes de la actividad. | Muestra el formulario con los valores actuales, bloqueado donde falta una capacidad. |
| 2 | Cambia valores, como el nombre o el enlace, y guarda. | Guarda cada grupo que la persona puede editar. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | Paso 2 | El enlace no es válido. | Muestra el error en el campo. | Paso 2 |
| A2 | Paso 2 | La actividad usaba la entrega desde el servidor, ya retirada. | El formulario avisa; al guardar se publica con carga a petición. | Fin |
| A3 | Paso 2 | Un dato no encaja con el tipo de su campo. | Muestra el error en **Detalles del recurso**, conserva lo escrito y no guarda nada. | Paso 2 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-005 | Cada grupo de ajustes se bloquea en el formulario y no se guarda sin su capacidad `mod/smarturl:edit*`. |
| RN-006 | Una presentación guardada prevalece sobre el modo de visualización antiguo. |
| RN-010 | Un dato se comprueba y normaliza según el tipo de su campo al guardarlo. Los valores ya guardados no se vuelven a comprobar. |
| RN-011 | Los valores de un campo o una categoría desactivados, y los archivados, se conservan y no se muestran. |
| RN-014 | La entrega desde el servidor, retirada, no se muestra; al guardar la actividad pasa a cargarse a petición. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
