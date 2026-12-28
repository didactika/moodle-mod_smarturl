---
id: ANA-UC-037
status: draft
origin: code
sourceOfTruth: code
---

# UC-037 Añadir un catálogo de recursos — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/addCatalogue/README.md) | **Análisis** | [Diseño](../../../design/use-cases/addCatalogue/README.md) | [Implementación](../../../implementation/use-cases/addCatalogue/README.md) | [Pruebas](../../../implementation/use-cases/addCatalogue/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/addCatalogue/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| AddCatalogueApi | frontera | El contrato que implementa la extensión. |
| ExtensionController | control | Encuentra las extensiones instaladas y llama a sus contratos. |
| Extension | entidad | Un subplugin que añade un reproductor, un tipo de campo, un catálogo o una regla de finalización. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `ExtensionController` la filtra. |

## Colaboración

![Colaboración](./collaboration.svg)
