---
id: UC-019
name: deleteField
title: Eliminar un campo de recurso
actor: Administrator, ExternalSystem
package: Catalogue
status: draft
origin: code
sourceOfTruth: code
requirement: RF-014
includes:
extends:
entryPoints:
interface: screens
---

# UC-019 Eliminar un campo de recurso

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/deleteField/README.md) | [Diseño](../../../design/use-cases/deleteField/README.md) | [Implementación](../../../implementation/use-cases/deleteField/README.md) | [Pruebas](../../../implementation/use-cases/deleteField/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Administrador, Sistema externo |
| Paquete | Catálogo |
| Objetivo | Quitar un campo del catálogo. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-014 |
| Entidades del dominio | ResourceField, MetadataValue |

## Contexto

Los valores guardados no se borran. Cómo se hace: [Categorías y campos del recurso](page:guides/administrators/catalogue).

## Precondiciones

- La persona administra el sitio y tiene `mod/smarturl:manageschema`.

## Postcondiciones

- Éxito: El campo desaparece; sus valores quedan con su clave.
- Fallo: El catálogo no cambia.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona la papelera de una fila. | Pide confirmación. |
| 2 | Confirma. | Guarda y vuelve a dibujar las listas. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | Paso 2 | El campo, o su categoría, estaba desactivado, o era Oculto. | Sus valores se archivan y siguen sin verse. | Fin |
| A2 | Paso 2 | La persona cierra el diálogo. | No cambia nada. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-012 | Al eliminar un campo sus valores quedan como datos propios con su clave; si el campo estaba desactivado, era oculto o de una categoría desactivada, se archivan. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
