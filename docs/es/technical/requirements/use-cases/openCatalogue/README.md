---
id: UC-013
name: openCatalogue
title: Consultar el catálogo del sitio
actor: Administrator, ExternalSystem
package: Catalogue
status: draft
origin: code
sourceOfTruth: code
requirement: RF-012
includes:
extends:
entryPoints:
interface: screens
---

# UC-013 Consultar el catálogo del sitio

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/openCatalogue/README.md) | [Diseño](../../../design/use-cases/openCatalogue/README.md) | [Implementación](../../../implementation/use-cases/openCatalogue/README.md) | [Pruebas](../../../implementation/use-cases/openCatalogue/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Administrador, Sistema externo |
| Paquete | Catálogo |
| Objetivo | Ver las categorías, campos y variables que existen. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-012 |
| Entidades del dominio | Category, ResourceField, UrlVariable |

## Contexto

La página de configuración tiene tres pestañas con búsqueda, filtro de estado y páginas. Los servicios web listan campos y variables. Cómo se hace: [Categorías y campos del recurso](page:guides/administrators/catalogue).

## Precondiciones

- En la página, quien administra el sitio. Por servicio web, `manageschema`, `manageexternal` o `addinstance` en el contexto del sistema.

## Postcondiciones

- Éxito: La lista pedida.
- Fallo: No hay lista.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Abre el catálogo. | Muestra las categorías. |
| 2 | Cambia de pestaña, busca o filtra. | Muestra las filas que coinciden, por páginas. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | Paso 1 | Quien llama no tiene ninguna de las capacidades. | Se rechaza la petición. | Fin |
| A2 | Paso 2 | Nada coincide. | Muestra un estado vacío que ofrece limpiar los filtros. | Paso 2 |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
