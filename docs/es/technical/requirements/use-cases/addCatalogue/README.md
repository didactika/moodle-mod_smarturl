---
id: UC-037
name: addCatalogue
title: Añadir un catálogo de recursos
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

# UC-037 Añadir un catálogo de recursos

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/addCatalogue/README.md) | [Diseño](../../../design/use-cases/addCatalogue/README.md) | [Implementación](../../../implementation/use-cases/addCatalogue/README.md) | [Pruebas](../../../implementation/use-cases/addCatalogue/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Extensión |
| Paquete | Extensión |
| Objetivo | Ofrecer sus recursos a quien escribe un enlace. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-023 |
| Entidades del dominio | Extension |

## Contexto

Tipo de subplugin `smarturlsource`; lo ocupa `smarturlsource_courseurls`. Cómo se hace: [Desarrollar una extensión](page:guides/developers/develop-an-extension).

## Precondiciones

- La extensión está instalada en la carpeta de su tipo, declara su dependencia de `mod_smarturl` y está activada.

## Postcondiciones

- Éxito: Sus recursos salen en el diálogo de catálogos.
- Fallo: Smart URL se comporta como sin ella.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Lista los recursos de un curso. | Conserva las direcciones válidas y distintas y las muestra. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | Paso 1 | Una dirección no es válida o se repite. | Se descarta. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-019 | Una extensión desactivada no se usa. |
| RN-021 | Un catálogo solo copia un enlace y un nombre; las direcciones no válidas o repetidas se descartan. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
