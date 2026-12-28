---
id: UC-021
name: editVariable
title: Cambiar una variable de URL
actor: Administrator, ExternalSystem
package: Catalogue
status: draft
origin: code
sourceOfTruth: code
requirement: RF-015
includes:
extends:
entryPoints:
interface: screens
---

# UC-021 Cambiar una variable de URL

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/editVariable/README.md) | [Diseño](../../../design/use-cases/editVariable/README.md) | [Implementación](../../../implementation/use-cases/editVariable/README.md) | [Pruebas](../../../implementation/use-cases/editVariable/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Administrador, Sistema externo |
| Paquete | Catálogo |
| Objetivo | Cambiar de dónde toma el valor una variable, o desactivarla. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-015 |
| Entidades del dominio | UrlVariable |

## Contexto

Una variable desactivada deja de ofrecerse en el formulario. Cómo se hace: [Definir una variable de URL](page:guides/administrators/url-variables).

## Precondiciones

- La persona administra el sitio y tiene `mod/smarturl:manageschema`.

## Postcondiciones

- Éxito: La variable se actualiza.
- Fallo: El catálogo no cambia.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona el lápiz de una fila. | Muestra el diálogo. |
| 2 | Rellena la clave, el nombre, el origen y el valor, y guarda. | Guarda y vuelve a dibujar las listas. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | Paso 2 | La clave o el nombre ya se usan. | Muestra el error en el diálogo. | Paso 2 |
| A2 | Paso 2 | La persona cierra el diálogo. | No cambia nada. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-003 | Una variable desactivada no se ofrece en el formulario, y los enlaces que la usan siguen recibiendo su valor. Una variable eliminada llega vacía. |
| RN-018 | Las claves de campos y variables y los nombres de categorías son únicos; el nombre de una categoría tiene como máximo 64 caracteres. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
