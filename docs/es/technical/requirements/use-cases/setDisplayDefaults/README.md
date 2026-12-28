---
id: UC-023
name: setDisplayDefaults
title: Fijar los valores de presentación
actor: Administrator
package: Site
status: draft
origin: code
sourceOfTruth: code
requirement: RF-016
includes:
extends:
entryPoints:
interface: screens
---

# UC-023 Fijar los valores de presentación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/setDisplayDefaults/README.md) | [Diseño](../../../design/use-cases/setDisplayDefaults/README.md) | [Implementación](../../../implementation/use-cases/setDisplayDefaults/README.md) | [Pruebas](../../../implementation/use-cases/setDisplayDefaults/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Administrador |
| Paquete | Sitio |
| Objetivo | Elegir con qué empiezan los recursos nuevos y si los archivos muestran el icono de su tipo. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-016 |
| Entidades del dominio | SiteDefaults |

## Contexto

La página de ajustes generales del módulo. Cómo se hace: [Fijar los valores de presentación](page:guides/administrators/set-display-defaults).

## Precondiciones

- La persona tiene `moodle/site:config`.

## Postcondiciones

- Éxito: Las actividades nuevas empiezan con estos valores; las existentes conservan los suyos.
- Fallo: Los ajustes no cambian.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Abre los ajustes generales. | Muestra los valores actuales. |
| 2 | Elige la vista en el curso, dónde se abre en cada caso, el visor del recurso y la imagen de portada, y guarda. | Los guarda. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | Paso 2 | Se cambian los iconos por tipo de archivo. | Se reconstruye la caché de los cursos. | Fin |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
