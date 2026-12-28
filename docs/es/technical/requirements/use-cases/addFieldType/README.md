---
id: UC-036
name: addFieldType
title: Añadir un tipo de campo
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

# UC-036 Añadir un tipo de campo

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/addFieldType/README.md) | [Diseño](../../../design/use-cases/addFieldType/README.md) | [Implementación](../../../implementation/use-cases/addFieldType/README.md) | [Pruebas](../../../implementation/use-cases/addFieldType/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Extensión |
| Paquete | Extensión |
| Objetivo | Que sus valores se comprueben y normalicen. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-023 |
| Entidades del dominio | Extension, ResourceField, MetadataValue |

## Contexto

Tipo de subplugin `smarturlmeta`; lo ocupa `smarturlmeta_identifier`. Cómo se hace: [Desarrollar una extensión](page:guides/developers/develop-an-extension).

## Precondiciones

- La extensión está instalada en la carpeta de su tipo, declara su dependencia de `mod_smarturl` y está activada.

## Postcondiciones

- Éxito: El tipo se ofrece a los campos y comprueba sus valores.
- Fallo: Smart URL se comporta como sin ella.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Declara una clave y un nombre. | Ofrece el tipo en el diálogo de un campo. |
| 2 | Normaliza un valor. | Guarda lo que devuelve. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | Paso 1 | La clave está mal formada o es un tipo propio. | El tipo se ignora. | Fin |
| A2 | Paso 2 | Rechaza el valor. | El guardado falla. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-010 | Un dato se comprueba y normaliza según el tipo de su campo al guardarlo. Los valores ya guardados no se vuelven a comprobar. |
| RN-019 | Una extensión desactivada no se usa. |
| RN-024 | La clave de un tipo de campo tiene de 2 a 24 mayúsculas, dígitos o guiones bajos y no puede sustituir a un tipo propio. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
