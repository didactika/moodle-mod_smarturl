---
id: UC-015
name: editCategory
title: Cambiar una categoría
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

# UC-015 Cambiar una categoría

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/editCategory/README.md) | [Diseño](../../../design/use-cases/editCategory/README.md) | [Implementación](../../../implementation/use-cases/editCategory/README.md) | [Pruebas](../../../implementation/use-cases/editCategory/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Administrador |
| Paquete | Catálogo |
| Objetivo | Renombrar, reordenar, activar o desactivar una categoría. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-013 |
| Entidades del dominio | Category, ResourceField |

## Contexto

Al renombrarla cambia el grupo de sus campos. Al desactivarla se ocultan. Cómo se hace: [Categorías y campos del recurso](page:guides/administrators/catalogue).

## Precondiciones

- La persona administra el sitio y tiene `mod/smarturl:manageschema`.

## Postcondiciones

- Éxito: Se actualizan la categoría y el grupo de sus campos.
- Fallo: El catálogo no cambia.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona el lápiz de una fila. | Muestra el diálogo. |
| 2 | Rellena el nombre, el estado y el orden, y guarda. | Guarda y vuelve a dibujar las listas. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | Paso 2 | La clave o el nombre ya se usan. | Muestra el error en el diálogo. | Paso 2 |
| A2 | Paso 2 | La persona cierra el diálogo. | No cambia nada. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-011 | Los valores de un campo o una categoría desactivados, y los archivados, se conservan y no se muestran. |
| RN-018 | Las claves de campos y variables y los nombres de categorías son únicos; el nombre de una categoría tiene como máximo 64 caracteres. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
