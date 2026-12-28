---
id: UC-024
name: changeExtensionStatus
title: Activar o desactivar una extensión
actor: Administrator
package: Site
status: draft
origin: code
sourceOfTruth: code
requirement: RF-017
includes:
extends:
entryPoints:
interface: screens
---

# UC-024 Activar o desactivar una extensión

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/changeExtensionStatus/README.md) | [Diseño](../../../design/use-cases/changeExtensionStatus/README.md) | [Implementación](../../../implementation/use-cases/changeExtensionStatus/README.md) | [Pruebas](../../../implementation/use-cases/changeExtensionStatus/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Administrador |
| Paquete | Sitio |
| Objetivo | Decidir qué extensiones instaladas funcionan. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-017 |
| Entidades del dominio | Extension |

## Contexto

La página de extensiones lista los subplugins instalados de cada tipo, con un interruptor y, si tienen ajustes, un botón hacia ellos. Cómo se hace: [Gestionar las extensiones](page:guides/administrators/extensions).

## Precondiciones

- La persona tiene `moodle/site:config`.

## Postcondiciones

- Éxito: La extensión queda activada o desactivada y el cambio está en el registro de configuración.
- Fallo: No hay cambios.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Abre la página de extensiones. | Lista las extensiones por tipo. |
| 2 | Cambia un interruptor. | Guarda el estado y vuelve a mostrar la página. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | Paso 2 | El componente no es una extensión instalada de Smart URL. | Muestra el error de plugin no válido. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-019 | Una extensión desactivada no se usa. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
