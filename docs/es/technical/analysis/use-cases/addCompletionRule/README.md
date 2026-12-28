---
id: ANA-UC-038
status: draft
origin: code
sourceOfTruth: code
---

# UC-038 Añadir una condición de finalización — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/addCompletionRule/README.md) | **Análisis** | [Diseño](../../../design/use-cases/addCompletionRule/README.md) | [Implementación](../../../implementation/use-cases/addCompletionRule/README.md) | [Pruebas](../../../implementation/use-cases/addCompletionRule/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/addCompletionRule/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| AddCompletionRuleApi | frontera | El contrato que implementa la extensión. |
| ExtensionController | control | Encuentra las extensiones instaladas y llama a sus contratos. |
| Extension | entidad | Un subplugin que añade un reproductor, un tipo de campo, un catálogo o una regla de finalización. |
| SmartUrl | entidad | La actividad: un recurso que está en una dirección web, dentro de un curso. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `ExtensionController` deja incompleta. |

## Colaboración

![Colaboración](./collaboration.svg)
