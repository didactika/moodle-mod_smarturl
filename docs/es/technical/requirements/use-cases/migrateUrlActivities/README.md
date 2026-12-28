---
id: UC-025
name: migrateUrlActivities
title: Migrar actividades URL
actor: Administrator
package: Site
status: draft
origin: code
sourceOfTruth: code
requirement: RF-018
includes:
extends:
entryPoints:
interface: commands
---

# UC-025 Migrar actividades URL

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/migrateUrlActivities/README.md) | [Diseño](../../../design/use-cases/migrateUrlActivities/README.md) | [Implementación](../../../implementation/use-cases/migrateUrlActivities/README.md) | [Pruebas](../../../implementation/use-cases/migrateUrlActivities/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Administrador |
| Paquete | Sitio |
| Objetivo | Sustituir las actividades URL de un curso, una categoría o el sitio por Smart URL. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-018 |
| Entidades del dominio | SmartUrl, ParameterBinding, Presentation |

## Contexto

Un script de línea de comandos, con modo de prueba. Cómo se hace: [Migrar actividades URL](page:guides/administrators/migrate-url-activities).

## Precondiciones

- Acceso al servidor. Un selector, o `--all-urls`.

## Postcondiciones

- Éxito: Cada URL seleccionada se sustituye y se elimina, salvo las omitidas (A3) o fallidas (A4); se imprime un informe.
- Fallo: Una URL omitida o fallida queda como estaba.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Ejecuta el script con un selector. | Crea las Smart URL, copia la finalización, reapunta restricciones, elimina las URL e imprime JSON. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | Paso 1 | Sin selector ni `--all-urls`. | Se detiene con un error. | Fin |
| A2 | Paso 1 | Es una prueba (`--dry-run`). | Informa de lo que migraría y no cambia nada. | Fin |
| A3 | Paso 1 | Un parámetro de la URL usa una variable sin equivalente en Smart URL. | Deja la URL como está y la lista en `skipped`, con el parámetro y el motivo, también en una prueba. | Fin |
| A4 | Paso 1 | La migración de una URL falla. | Deshace su transacción, la lista en `failed` con el motivo y sigue con las demás. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-016 | La migración elimina cada actividad URL que sustituye. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
