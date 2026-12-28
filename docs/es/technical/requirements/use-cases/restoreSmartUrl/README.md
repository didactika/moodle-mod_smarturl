---
id: UC-012
name: restoreSmartUrl
title: Restaurar una Smart URL de una copia de seguridad
actor: Teacher
package: Authoring
status: draft
origin: code
sourceOfTruth: code
requirement: RF-011
includes:
extends:
entryPoints:
interface: screens
---

# UC-012 Restaurar una Smart URL de una copia de seguridad

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/restoreSmartUrl/README.md) | [Diseño](../../../design/use-cases/restoreSmartUrl/README.md) | [Implementación](../../../implementation/use-cases/restoreSmartUrl/README.md) | [Pruebas](../../../implementation/use-cases/restoreSmartUrl/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Profesorado |
| Paquete | Edición |
| Objetivo | Recuperar un recurso, o llevarlo a otro curso o sitio. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-011 |
| Entidades del dominio | SmartUrl, MetadataValue, Extension |

## Contexto

La copia lleva la actividad, sus datos por clave de campo y los datos de las extensiones de finalización, no el catálogo del sitio.

## Precondiciones

- Una copia de seguridad con la actividad y permiso para restaurarla.

## Postcondiciones

- Éxito: La actividad existe en el curso de destino con sus datos y archivos.
- Fallo: La restauración de Moodle falla.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Restaura la copia. | Crea la instancia, sus archivos y sus datos, casando los campos por clave. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | Paso 1 | El sitio de destino no tiene un campo de la copia. | El valor se guarda como dato propio, con su clave. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-011 | Los valores de un campo o una categoría desactivados, y los archivados, se conservan y no se muestran. |
| RN-022 | La copia de seguridad lleva los datos por clave de campo; el catálogo del sitio no va en ella. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
