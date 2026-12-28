---
id: UC-035
name: addPlayer
title: Añadir un reproductor para un tipo de medio
actor: Extension
package: Extending
status: draft
origin: code
sourceOfTruth: code
requirement: RF-023
includes:
extends:
entryPoints:
interface: api
---

# UC-035 Añadir un reproductor para un tipo de medio

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/addPlayer/README.md) | [Diseño](../../../design/use-cases/addPlayer/README.md) | [Implementación](../../../implementation/use-cases/addPlayer/README.md) | [Pruebas](../../../implementation/use-cases/addPlayer/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Extensión |
| Paquete | Extensión |
| Objetivo | Que sus enlaces se muestren con su reproductor. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-023 |
| Entidades del dominio | Extension, SmartUrl |

## Contexto

Tipo de subplugin `smarturlplayer`; lo ocupan `smarturlplayer_youtube` y `smarturlplayer_bunny`. Cómo se hace: [Desarrollar una extensión](page:guides/developers/develop-an-extension).

## Precondiciones

- La extensión está instalada en la carpeta de su tipo, declara su dependencia de `mod_smarturl` y está activada.

## Postcondiciones

- Éxito: Las direcciones que reconoce se muestran con el destino que describe.
- Fallo: Smart URL se comporta como sin ella.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Describe una dirección que reconoce. | Usa ese destino en lugar de la detección propia. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | Paso 1 | Devuelve `null`. | Decide el siguiente reproductor o la detección propia. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-019 | Una extensión desactivada no se usa. |
| RN-020 | Los reproductores de extensiones se consultan antes que la detección propia. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
