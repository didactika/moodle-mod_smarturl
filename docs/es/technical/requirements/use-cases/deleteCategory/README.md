---
id: UC-016
name: deleteCategory
title: Eliminar una categoría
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

# UC-016 Eliminar una categoría

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/deleteCategory/README.md) | [Diseño](../../../design/use-cases/deleteCategory/README.md) | [Implementación](../../../implementation/use-cases/deleteCategory/README.md) | [Pruebas](../../../implementation/use-cases/deleteCategory/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Administrador |
| Paquete | Catálogo |
| Objetivo | Quitar una categoría que no hace falta. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-013 |
| Entidades del dominio | Category, ResourceField |

## Contexto

Si tiene campos, el diálogo pregunta adónde van. Cómo se hace: [Categorías y campos del recurso](page:guides/administrators/catalogue).

## Precondiciones

- La persona administra el sitio y tiene `mod/smarturl:manageschema`.

## Postcondiciones

- Éxito: La categoría desaparece; sus campos se mueven o quedan desactivados.
- Fallo: El catálogo no cambia.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona la papelera de una fila. | Pide confirmación. |
| 2 | Indica si sus campos van a otra categoría o quedan inactivos, y confirma. | Guarda y vuelve a dibujar las listas. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | Paso 2 | La persona deja los campos inactivos en lugar de moverlos. | Los campos quedan desactivados y sin categoría. | Fin |
| A2 | Paso 2 | La persona cierra el diálogo. | No cambia nada. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-023 | Al eliminar una categoría sus campos pasan a otra o quedan desactivados. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
