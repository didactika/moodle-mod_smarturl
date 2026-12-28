---
id: ANA-UC-035
status: draft
origin: code
sourceOfTruth: code
---

# UC-035 Añadir un reproductor para un tipo de medio — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/addPlayer/README.md) | **Análisis** | [Diseño](../../../design/use-cases/addPlayer/README.md) | [Implementación](../../../implementation/use-cases/addPlayer/README.md) | [Pruebas](../../../implementation/use-cases/addPlayer/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/addPlayer/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| AddPlayerApi | frontera | El contrato que implementa la extensión. |
| ExtensionController | control | Encuentra las extensiones instaladas y llama a sus contratos. |
| SmartUrl | entidad | La actividad: un recurso que está en una dirección web, dentro de un curso. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `ExtensionController` sigue. |

## Colaboración

![Colaboración](./collaboration.svg)
