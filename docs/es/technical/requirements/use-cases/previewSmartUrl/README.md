---
id: UC-009
name: previewSmartUrl
title: Ver una Smart URL antes de guardarla
actor: Teacher
package: Authoring
status: draft
origin: code
sourceOfTruth: code
requirement: RF-009
includes:
extends:
entryPoints:
interface: screens
---

# UC-009 Ver una Smart URL antes de guardarla

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/previewSmartUrl/README.md) | [Diseño](../../../design/use-cases/previewSmartUrl/README.md) | [Implementación](../../../implementation/use-cases/previewSmartUrl/README.md) | [Pruebas](../../../implementation/use-cases/previewSmartUrl/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Profesorado |
| Paquete | Edición |
| Objetivo | Comprobar cómo se verá el borrador en cada lugar y en cada idioma. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-009 |
| Entidades del dominio | SmartUrl, Presentation, Translation |

## Contexto

Un diálogo del formulario muestra el borrador en el curso, en la actividad o en el visor, con la opción del ancho de un teléfono. Cómo se hace: [Vista previa antes de guardar](page:guides/teachers/preview).

## Precondiciones

- La persona tiene `moodle/course:manageactivities`, y `mod/smarturl:addinstance` si es nueva.

## Postcondiciones

- Éxito: Se muestra el borrador. No se registra vista, finalización ni traza.
- Fallo: No se muestra el borrador.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona el botón de vista previa. | Abre un diálogo y dibuja el borrador con valores de ejemplo. |
| 2 | Cambia el lugar o el idioma. | Vuelve a dibujarlo. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | Paso 1 | El enlace del borrador no se puede leer como dirección web. | Muestra el aviso de dirección no válida. Un enlace con \{\{clave\}\} en la dirección es uno de esos casos. | Paso 2 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-006 | Una presentación guardada prevalece sobre el modo de visualización antiguo. |
| RN-017 | El título y la descripción siguen la traducción del idioma de la persona, cuando la hay. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
