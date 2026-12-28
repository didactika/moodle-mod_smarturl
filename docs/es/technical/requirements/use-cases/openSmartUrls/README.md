---
id: UC-005
name: openSmartUrls
title: Ver las Smart URL de un curso
actor: Participant
package: Viewing
status: draft
origin: code
sourceOfTruth: code
requirement: RF-005
includes:
extends:
entryPoints:
interface: screens
---

# UC-005 Ver las Smart URL de un curso

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/openSmartUrls/README.md) | [Diseño](../../../design/use-cases/openSmartUrls/README.md) | [Implementación](../../../implementation/use-cases/openSmartUrls/README.md) | [Pruebas](../../../implementation/use-cases/openSmartUrls/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Participante |
| Paquete | Consulta |
| Objetivo | Encontrar los recursos de un curso en una lista. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-005 |
| Entidades del dominio | SmartUrl |

## Contexto

La lista de instancias de la actividad que Moodle ofrece por curso.

## Precondiciones

- La persona puede entrar en el curso.

## Postcondiciones

- Éxito: Una tabla con sección, título y forma de abrir, y se registra `course_module_instance_list_viewed`.
- Fallo: No hay lista.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Abre la lista de Smart URL. | Muestra una fila por cada actividad que la persona puede ver. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | Paso 1 | El curso no tiene Smart URL para esa persona. | Lo dice y enlaza al curso. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-017 | El título y la descripción siguen la traducción del idioma de la persona, cuando la hay. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
