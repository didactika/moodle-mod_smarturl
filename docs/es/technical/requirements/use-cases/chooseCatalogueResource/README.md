---
id: UC-010
name: chooseCatalogueResource
title: Elegir el enlace de un catálogo
actor: Teacher
package: Authoring
status: draft
origin: code
sourceOfTruth: code
requirement: RF-010
includes:
extends:
entryPoints:
interface: screens
---

# UC-010 Elegir el enlace de un catálogo

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/chooseCatalogueResource/README.md) | [Diseño](../../../design/use-cases/chooseCatalogueResource/README.md) | [Implementación](../../../implementation/use-cases/chooseCatalogueResource/README.md) | [Pruebas](../../../implementation/use-cases/chooseCatalogueResource/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Profesorado |
| Paquete | Edición |
| Objetivo | Rellenar el enlace de un recurso sin copiarlo a mano. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-010 |
| Entidades del dominio | Extension, SmartUrl |

## Contexto

Un botón bajo el enlace abre los catálogos activados. La actividad guarda una copia y no queda vinculada al recurso. Cómo se hace: [Elegir un recurso de un catálogo](page:guides/teachers/choose-a-resource).

## Precondiciones

- Hay al menos un catálogo activado y la persona tiene `mod/smarturl:editurl`.

## Postcondiciones

- Éxito: El enlace tiene la dirección, y el título el nombre si estaba vacío. Aún no se guarda nada.
- Fallo: El formulario queda como estaba.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona el botón de elegir. | Muestra los catálogos y los recursos del primero. |
| 2 | Busca y selecciona un recurso. | Copia enlace y título en el formulario y cierra. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | Paso 1 | No se puede cargar el catálogo. | Lo dice en el diálogo. | Paso 1 |
| A2 | Paso 2 | Ningún recurso coincide con la búsqueda. | Dice que no hay coincidencias. | Paso 2 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-019 | Una extensión desactivada no se usa. |
| RN-021 | Un catálogo solo copia un enlace y un nombre; las direcciones no válidas o repetidas se descartan. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
