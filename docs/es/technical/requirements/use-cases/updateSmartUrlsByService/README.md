---
id: UC-031
name: updateSmartUrlsByService
title: Actualizar Smart URL por servicio web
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

# UC-031 Actualizar Smart URL por servicio web

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/updateSmartUrlsByService/README.md) | [Diseño](../../../design/use-cases/updateSmartUrlsByService/README.md) | [Implementación](../../../implementation/use-cases/updateSmartUrlsByService/README.md) | [Pruebas](../../../implementation/use-cases/updateSmartUrlsByService/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Sistema externo |
| Paquete | Integración |
| Objetivo | Cambiar de los recursos existentes solo lo que se envía. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-020 |
| Entidades del dominio | SmartUrl, Presentation, MetadataValue |

## Contexto

No se vuelven a pedir las capacidades de cada grupo: `manageexternal` las cubre. Un `displaymode` enviado sin `presentationjson` cambia también dónde se abre el recurso y la vista del visor en una presentación guardada; el resto se conserva. Cómo se hace: [Gestionar recursos mediante servicios web](page:guides/developers/manage-resources-through-web-services).

## Precondiciones

- La cuenta del sistema está autorizada en el servicio y tiene `mod/smarturl:manageexternal`.

## Postcondiciones

- Éxito: Solo cambian los campos enviados; se reconstruyen las cachés de los cursos.
- Fallo: Nada cambia.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Envía los id de módulo y los campos. | Actualiza cada actividad. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | Paso 1 | El módulo o la sección no existen. | La llamada falla. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-006 | Una presentación guardada prevalece sobre el modo de visualización antiguo. |
| RN-010 | Un dato se comprueba y normaliza según el tipo de su campo al guardarlo. Los valores ya guardados no se vuelven a comprobar. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
