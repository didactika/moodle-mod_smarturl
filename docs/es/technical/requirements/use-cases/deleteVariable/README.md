---
id: UC-022
name: deleteVariable
title: Eliminar una variable de URL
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

# UC-022 Eliminar una variable de URL

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/deleteVariable/README.md) | [Diseño](../../../design/use-cases/deleteVariable/README.md) | [Implementación](../../../implementation/use-cases/deleteVariable/README.md) | [Pruebas](../../../implementation/use-cases/deleteVariable/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Administrador, Sistema externo |
| Paquete | Catálogo |
| Objetivo | Quitar una variable. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-015 |
| Entidades del dominio | UrlVariable |

## Contexto

Los enlaces que la usaban no reciben nada en su lugar. Cómo se hace: [Definir una variable de URL](page:guides/administrators/url-variables).

## Precondiciones

- La persona administra el sitio y tiene `mod/smarturl:manageschema`.

## Postcondiciones

- Éxito: La variable desaparece.
- Fallo: El catálogo no cambia.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona la papelera de una fila. | Pide confirmación. |
| 2 | Confirma. | Guarda y vuelve a dibujar las listas. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | Paso 2 | La persona cierra el diálogo. | No cambia nada. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-003 | Una variable desactivada no se ofrece en el formulario, y los enlaces que la usan siguen recibiendo su valor. Una variable eliminada llega vacía. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
