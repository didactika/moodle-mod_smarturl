---
id: UC-011
name: duplicateSmartUrl
title: Duplicar una Smart URL
actor: Teacher
package: Authoring
status: draft
origin: code
sourceOfTruth: code
requirement: RF-011
includes:
extends:
entryPoints:
interface: screens
---

# UC-011 Duplicar una Smart URL

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/duplicateSmartUrl/README.md) | [Diseño](../../../design/use-cases/duplicateSmartUrl/README.md) | [Implementación](../../../implementation/use-cases/duplicateSmartUrl/README.md) | [Pruebas](../../../implementation/use-cases/duplicateSmartUrl/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Profesorado |
| Paquete | Edición |
| Objetivo | Empezar un recurso nuevo a partir de otro. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-011 |
| Entidades del dominio | SmartUrl, Presentation, MetadataValue, Translation |

## Contexto

Moodle duplica el módulo con los pasos de copia de seguridad y restauración del plugin.

## Precondiciones

- La persona puede duplicar actividades en el curso.

## Postcondiciones

- Éxito: Una segunda actividad con el mismo enlace, presentación, traducciones, portada, archivos y datos.
- Fallo: No hay copia.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona **Duplicar** en la actividad. | Hace copia de seguridad y la restaura en el mismo curso. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | Paso 1 | Un dato pertenece a un campo archivado. | Se copia como archivado y sigue oculto. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-011 | Los valores de un campo o una categoría desactivados, y los archivados, se conservan y no se muestran. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
