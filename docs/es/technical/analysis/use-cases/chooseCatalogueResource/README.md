---
id: ANA-UC-010
status: draft
origin: code
sourceOfTruth: code
---

# UC-010 Elegir el enlace de un catálogo — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/chooseCatalogueResource/README.md) | **Análisis** | [Diseño](../../../design/use-cases/chooseCatalogueResource/README.md) | [Implementación](../../../implementation/use-cases/chooseCatalogueResource/README.md) | [Pruebas](../../../implementation/use-cases/chooseCatalogueResource/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/chooseCatalogueResource/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| ChooseCatalogueResourceView | frontera | El diálogo de catálogos del formulario. |
| ExtensionController | control | Encuentra las extensiones instaladas y llama a sus contratos. |
| Extension | entidad | Un subplugin que añade un reproductor, un tipo de campo, un catálogo o una regla de finalización. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | La vista muestra el aviso y permite reintentar. |
| A2 | La vista filtra sola, sin volver a preguntar. |

## Colaboración

![Colaboración](./collaboration.svg)
