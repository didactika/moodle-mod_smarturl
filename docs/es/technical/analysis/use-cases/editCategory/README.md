---
id: ANA-UC-015
status: draft
origin: code
sourceOfTruth: code
---

# UC-015 Cambiar una categoría — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/editCategory/README.md) | **Análisis** | [Diseño](../../../design/use-cases/editCategory/README.md) | [Implementación](../../../implementation/use-cases/editCategory/README.md) | [Pruebas](../../../implementation/use-cases/editCategory/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/editCategory/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| EditCategoryView | frontera | El diálogo de la página de configuración. |
| CategoryController | control | Lista y cambia las categorías del sitio. |
| Category | entidad | Un grupo de campos de recurso. |
| ResourceField | entidad | Un campo del sitio que describe recursos, con su tipo y su prioridad. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | La vista conserva el diálogo. |
| A2 | La vista no envía nada. |

## Colaboración

![Colaboración](./collaboration.svg)
