---
id: UC-038
name: addCompletionRule
title: Añadir una condición de finalización
actor: Extension
package: Extending
status: draft
origin: code
sourceOfTruth: code
requirement: RF-024
includes:
extends:
entryPoints:
interface: api
---

# UC-038 Añadir una condición de finalización

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/addCompletionRule/README.md) | [Diseño](../../../design/use-cases/addCompletionRule/README.md) | [Implementación](../../../implementation/use-cases/addCompletionRule/README.md) | [Pruebas](../../../implementation/use-cases/addCompletionRule/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Extensión |
| Paquete | Extensión |
| Objetivo | Completar una actividad según algo que la extensión sabe. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-024 |
| Entidades del dominio | Extension, SmartUrl |

## Contexto

Tipo de subplugin `smarturlcomp`, o los dos hooks de finalización desde cualquier plugin. No hay publicado ningún subplugin de este tipo. Cómo se hace: [Ampliar la actividad desde otro plugin](page:guides/developers/extend-the-activity).

## Precondiciones

- La extensión está instalada en la carpeta de su tipo, declara su dependencia de `mod_smarturl` y está activada.

## Postcondiciones

- Éxito: El formulario ofrece la regla y Moodle le pide el estado.
- Fallo: Smart URL se comporta como sin ella.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Registra un proveedor de regla. | Añade sus campos, con los valores guardados de la actividad, a la sección de finalización del formulario. |
| 2 | Responde el estado de una persona. | Moodle lo registra. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | Paso 2 | Ningún proveedor responde por la regla. | Puede responder el hook; sin respuesta queda incompleta. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-019 | Una extensión desactivada no se usa. |
| RN-025 | La regla de finalización de una extensión se ofrece en la sección de finalización y se guarda con la actividad; guardar con la finalización desbloqueada y sin ninguna regla activada quita las guardadas. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
