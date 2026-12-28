---
id: UC-014
name: createCategory
title: Añadir una categoría
actor: Administrator
package: Catalogue
status: draft
origin: code
sourceOfTruth: code
requirement: RF-013
includes:
extends:
entryPoints:
interface: screens
---

# UC-014 Añadir una categoría

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/createCategory/README.md) | [Diseño](../../../design/use-cases/createCategory/README.md) | [Implementación](../../../implementation/use-cases/createCategory/README.md) | [Pruebas](../../../implementation/use-cases/createCategory/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Administrador |
| Paquete | Catálogo |
| Objetivo | Agrupar campos bajo un nombre nuevo. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-013 |
| Entidades del dominio | Category |

## Contexto

Una categoría agrupa los campos en el formulario y en los datos. Cómo se hace: [Categorías y campos del recurso](page:guides/administrators/catalogue).

## Precondiciones

- La persona administra el sitio y tiene `mod/smarturl:manageschema`.

## Postcondiciones

- Éxito: La categoría existe.
- Fallo: El catálogo no cambia.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona el botón de añadir. | Muestra el diálogo. |
| 2 | Rellena el nombre, el estado y el orden, y guarda. | Guarda y vuelve a dibujar las listas. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | Paso 2 | La clave o el nombre ya se usan. | Muestra el error en el diálogo. | Paso 2 |
| A2 | Paso 2 | La persona cierra el diálogo. | No cambia nada. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-018 | Las claves de campos y variables y los nombres de categorías son únicos; el nombre de una categoría tiene como máximo 64 caracteres. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
