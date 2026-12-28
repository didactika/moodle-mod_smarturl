---
id: UC-004
name: openResourceDetails
title: Leer los datos de un recurso en la página del curso
actor: Participant
package: Viewing
status: draft
origin: code
sourceOfTruth: code
requirement: RF-004
includes:
extends:
entryPoints:
interface: screens
---

# UC-004 Leer los datos de un recurso en la página del curso

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/openResourceDetails/README.md) | [Diseño](../../../design/use-cases/openResourceDetails/README.md) | [Implementación](../../../implementation/use-cases/openResourceDetails/README.md) | [Pruebas](../../../implementation/use-cases/openResourceDetails/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Participante |
| Paquete | Consulta |
| Objetivo | Saber qué es un recurso antes de abrirlo. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-004 |
| Entidades del dominio | SmartUrl, MetadataValue, ResourceField, Category |

## Contexto

Un enlace muestra hasta tres datos como insignias; una tarjeta o una imagen tienen un botón. El diálogo los agrupa por categoría. Cómo se hace: [Datos del recurso](page:guides/teachers/resource-details).

## Precondiciones

- La persona ve la actividad en el curso y hay algo que mostrar.

## Postcondiciones

- Éxito: La descripción y los datos se muestran en un diálogo.
- Fallo: El diálogo no se abre.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona el botón de información o la insignia con el número. | Abre un diálogo con el título del recurso. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | Paso 1 | No hay datos ni descripción. | No se dibuja ningún botón. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-009 | En la página del curso la descripción sigue la opción de Moodle de mostrarla allí. |
| RN-011 | Los valores de un campo o una categoría desactivados, y los archivados, se conservan y no se muestran. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
