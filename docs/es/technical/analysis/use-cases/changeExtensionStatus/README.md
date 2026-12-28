---
id: ANA-UC-024
status: draft
origin: code
sourceOfTruth: code
---

# UC-024 Activar o desactivar una extensión — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/changeExtensionStatus/README.md) | **Análisis** | [Diseño](../../../design/use-cases/changeExtensionStatus/README.md) | [Implementación](../../../implementation/use-cases/changeExtensionStatus/README.md) | [Pruebas](../../../implementation/use-cases/changeExtensionStatus/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/changeExtensionStatus/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| ChangeExtensionStatusView | frontera | La página de extensiones. |
| ExtensionController | control | Encuentra las extensiones instaladas y llama a sus contratos. |
| Extension | entidad | Un subplugin que añade un reproductor, un tipo de campo, un catálogo o una regla de finalización. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `ExtensionController` lo rechaza. |

## Colaboración

![Colaboración](./collaboration.svg)
