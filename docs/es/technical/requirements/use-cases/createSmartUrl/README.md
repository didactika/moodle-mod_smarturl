---
id: UC-006
name: createSmartUrl
title: Añadir una Smart URL
actor: Teacher
package: Authoring
status: draft
origin: code
sourceOfTruth: code
requirement: RF-006
includes:
extends:
entryPoints:
interface: screens
---

# UC-006 Añadir una Smart URL

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/createSmartUrl/README.md) | [Diseño](../../../design/use-cases/createSmartUrl/README.md) | [Implementación](../../../implementation/use-cases/createSmartUrl/README.md) | [Pruebas](../../../implementation/use-cases/createSmartUrl/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Profesorado |
| Paquete | Edición |
| Objetivo | Poner en un curso un recurso de la web, con el aspecto y los datos que necesita. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-006 |
| Entidades del dominio | SmartUrl, Presentation, ParameterBinding, MetadataValue, Translation, SiteDefaults |

## Contexto

El formulario de actividad de Moodle, con secciones para apariencia, variables de URL, datos del recurso y traducciones. Cómo se hace: [Añadir o cambiar un Smart URL](page:guides/teachers/add-a-smart-url).

## Precondiciones

- La persona tiene `mod/smarturl:addinstance` en el curso.

## Postcondiciones

- Éxito: La actividad está en el curso con su enlace, presentación, variables, datos y traducciones.
- Fallo: Un enlace no válido no crea nada. Un dato rechazado detiene el guardado a medias (A2).

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Añade una actividad de tipo Smart URL. | Muestra el formulario con los valores del sitio. |
| 2 | Rellena título y enlace, y lo que quiera, y guarda. | Comprueba el enlace y crea la actividad y sus datos. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | Paso 2 | El enlace no es una dirección web válida. | Muestra el error en el campo. | Paso 2 |
| A2 | Paso 2 | Un dato no encaja con el tipo de su campo. | El guardado se detiene con el error de valor no válido, cuando el registro de la actividad ya está escrito. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-001 | Un enlace es una dirección `http` o `https` con servidor y sin usuario, contraseña ni espacios, o una ruta del sitio que empieza por una sola barra. Sin esquema se añade `https`. |
| RN-004 | Una fila de parámetro sin nombre se ignora. |
| RN-005 | Cada grupo de ajustes se bloquea en el formulario y no se guarda sin su capacidad `mod/smarturl:edit*`. |
| RN-006 | Una presentación guardada prevalece sobre el modo de visualización antiguo. |
| RN-010 | Un dato se comprueba y normaliza según el tipo de su campo al guardarlo. Los valores ya guardados no se vuelven a comprobar. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
