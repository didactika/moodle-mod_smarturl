---
id: UC-029
name: saveSmartUrlBatch
title: Guardar un lote de Smart URL
actor: ExternalSystem
package: Integration
status: draft
origin: code
sourceOfTruth: code
requirement: RF-020
includes:
extends:
entryPoints:
interface: api
---

# UC-029 Guardar un lote de Smart URL

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/saveSmartUrlBatch/README.md) | [Diseño](../../../design/use-cases/saveSmartUrlBatch/README.md) | [Implementación](../../../implementation/use-cases/saveSmartUrlBatch/README.md) | [Pruebas](../../../implementation/use-cases/saveSmartUrlBatch/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Sistema externo |
| Paquete | Integración |
| Objetivo | Crear o actualizar hasta 100 recursos y saber cuáles fallaron. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-020 |
| Entidades del dominio | SmartUrl |

## Contexto

Cada elemento se guarda en su propia transacción. Cómo se hace: [Gestionar recursos mediante servicios web](page:guides/developers/manage-resources-through-web-services).

## Precondiciones

- La cuenta del sistema está autorizada en el servicio y tiene `mod/smarturl:manageexternal`.

## Postcondiciones

- Éxito: Un resultado por elemento.
- Fallo: Nada cambia.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Envía los elementos. | Crea o actualiza cada uno y devuelve su resultado. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | Paso 1 | Más de 100 elementos. | Se rechaza la llamada. | Fin |
| A2 | Paso 1 | Un elemento falla. | Se deshace y su resultado lleva el código de error; los demás siguen. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-015 | Crear con un número ID que ya tiene una Smart URL del curso devuelve esa actividad. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
