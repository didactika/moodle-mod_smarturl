---
id: ANA-UC-013
status: draft
origin: code
sourceOfTruth: code
---

# UC-013 Consultar el catálogo del sitio — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openCatalogue/README.md) | **Análisis** | [Diseño](../../../design/use-cases/openCatalogue/README.md) | [Implementación](../../../implementation/use-cases/openCatalogue/README.md) | [Pruebas](../../../implementation/use-cases/openCatalogue/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/openCatalogue/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| OpenCatalogueView | frontera | La página de configuración. |
| CategoryController | control | Lista y cambia las categorías del sitio. |
| ResourceFieldController | control | Lista y cambia los campos de recurso del sitio. |
| UrlVariableController | control | Lista y cambia las variables de URL del sitio. |
| Category | entidad | Un grupo de campos de recurso. |
| ResourceField | entidad | Un campo del sitio que describe recursos, con su tipo y su prioridad. |
| UrlVariable | entidad | Un valor con nombre que cambia según el curso o la persona, para los enlaces. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `CategoryController` lo rechaza. |
| A2 | La vista filtra sola. |

## Colaboración

![Colaboración](./collaboration.svg)
