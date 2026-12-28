---
id: UC-002
name: openDestination
title: Abrir un recurso en su sitio
actor: Participant
package: Viewing
status: draft
origin: code
sourceOfTruth: code
requirement: RF-002
includes:
extends:
entryPoints:
interface: screens
---

# UC-002 Abrir un recurso en su sitio

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/openDestination/README.md) | [Diseño](../../../design/use-cases/openDestination/README.md) | [Implementación](../../../implementation/use-cases/openDestination/README.md) | [Pruebas](../../../implementation/use-cases/openDestination/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Participante |
| Paquete | Consulta |
| Objetivo | Llegar a la dirección externa del recurso, compuesta para esa persona. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-002 |
| Entidades del dominio | SmartUrl, ParameterBinding, UrlVariable |

## Contexto

Lo usan las opciones de apertura externa, la opción automática para páginas web y los enlaces del visor. Cómo se hace: [Variables de URL](page:concepts/url-variables).

## Precondiciones

- La persona tiene `mod/smarturl:view` en la actividad.

## Postcondiciones

- Éxito: El navegador está en la dirección compuesta y se registra `resource_opened`.
- Fallo: No se redirige.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona el enlace. | Compone la dirección, registra la vista salvo que venga del visor y redirige. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | Paso 1 | La persona no puede ver la actividad. | Moodle deniega la petición. | Fin |
| A2 | Paso 1 | La petición viene del visor (`fromviewer`). | Registra `resource_opened` sin una segunda vista. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-001 | Un enlace es una dirección `http` o `https` con servidor y sin usuario, contraseña ni espacios, o una ruta del sitio que empieza por una sola barra. Sin esquema se añade `https`. |
| RN-002 | Cada \{\{clave\}\} de un enlace y cada parámetro se sustituye por el valor de la persona y del curso, codificado para una URL. Después de `#` no se sustituye nada. |
| RN-003 | Una variable desactivada no se ofrece en el formulario, y los enlaces que la usan siguen recibiendo su valor. Una variable eliminada llega vacía. |
| RN-004 | Una fila de parámetro sin nombre se ignora. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
