---
id: UC-039
name: reuseAppearance
title: Ofrecer los campos de apariencia en otro formulario
actor: Extension
package: Extending
status: draft
origin: code
sourceOfTruth: code
requirement: RF-025
includes:
extends:
entryPoints:
interface: api
---

# UC-039 Ofrecer los campos de apariencia en otro formulario

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/reuseAppearance/README.md) | [Diseño](../../../design/use-cases/reuseAppearance/README.md) | [Implementación](../../../implementation/use-cases/reuseAppearance/README.md) | [Pruebas](../../../implementation/use-cases/reuseAppearance/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Extensión |
| Paquete | Extensión |
| Objetivo | Editar el aspecto de una Smart URL desde otro plugin con las mismas opciones y reglas. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-025 |
| Entidades del dominio | Presentation |

## Contexto

Una clase pública, para cualquier formulario de Moodle. Cómo se hace: [Ampliar la actividad desde otro plugin](page:guides/developers/extend-the-activity).

## Precondiciones

- El otro plugin depende de `mod_smarturl`.

## Postcondiciones

- Éxito: El formulario tiene los campos de apariencia y puede guardar la portada.
- Fallo: Smart URL se comporta como sin ella.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Añade los campos a su formulario. | Los añade con sus valores y reglas. |
| 2 | Guarda la portada. | Guarda el archivo de la actividad. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | Paso 1 | La actividad aún no existe. | Se usan los valores del sitio. | Paso 2 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-006 | Una presentación guardada prevalece sobre el modo de visualización antiguo. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
