---
id: UC-001
name: openResource
title: Abrir un recurso
actor: Participant
package: Viewing
status: draft
origin: code
sourceOfTruth: code
requirement: RF-001
includes:
extends:
entryPoints:
interface: screens
---

# UC-001 Abrir un recurso

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/openResource/README.md) | [Diseño](../../../design/use-cases/openResource/README.md) | [Implementación](../../../implementation/use-cases/openResource/README.md) | [Pruebas](../../../implementation/use-cases/openResource/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Participante |
| Paquete | Consulta |
| Objetivo | Ver el recurso de una actividad y sus datos. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-001 |
| Entidades del dominio | SmartUrl, Presentation, MetadataValue, Translation |

## Contexto

La página de la actividad, o el visor sin la navegación del curso en una pestaña o ventana nueva. Cómo se hace: [Cómo se ve y se abre un recurso](page:concepts/presentation).

## Precondiciones

- La persona puede ver el curso y tiene `mod/smarturl:view` en la actividad.

## Postcondiciones

- Éxito: Se muestra el recurso, se registra la vista y se marca la finalización por visualización.
- Fallo: No se muestra nada del recurso.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona la actividad. | Compone el enlace para esa persona, registra la vista y muestra el recurso, su descripción y sus datos. |
| 2 | Lanza un recurso que no está incrustado. | Lo carga en su sitio o en un diálogo y registra la vista, o lo abre en otra pestaña por la página de redirección. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | Paso 1 | La persona no puede ver la actividad. | Moodle deniega la página. | Fin |
| A2 | Paso 1 | La actividad se abre en el sitio externo, o es automática y el destino es un enlace simple. | Envía a la persona a la página de redirección, que continúa en el sitio. | Fin |
| A3 | Paso 1 | La actividad aún usa la entrega desde el servidor, ya retirada. | Muestra el error de modo retirado. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-002 | Cada \{\{clave\}\} de un enlace y cada parámetro se sustituye por el valor de la persona y del curso, codificado para una URL. Después de `#` no se sustituye nada. |
| RN-007 | La apertura automática va al sitio externo cuando el destino es un enlace simple. |
| RN-008 | Una dirección se incrusta cuando un reproductor o la detección propia la reconocen como medio o documento; si no, es un enlace. |
| RN-009 | En la página del curso la descripción sigue la opción de Moodle de mostrarla allí. |
| RN-017 | El título y la descripción siguen la traducción del idioma de la persona, cuando la hay. |
| RN-020 | Los reproductores de extensiones se consultan antes que la detección propia. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
