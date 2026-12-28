---
id: ANA-UC-016
status: draft
origin: code
sourceOfTruth: code
---

# UC-016 Eliminar una categoría — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteCategory/README.md) | **Análisis** | [Diseño](../../../design/use-cases/deleteCategory/README.md) | [Implementación](../../../implementation/use-cases/deleteCategory/README.md) | [Pruebas](../../../implementation/use-cases/deleteCategory/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/deleteCategory/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| DeleteCategoryView | frontera | El diálogo de la página de configuración. |
| CategoryController | control | Lista y cambia las categorías del sitio. |
| Category | entidad | Un grupo de campos de recurso. |
| ResourceField | entidad | Un campo del sitio que describe recursos, con su tipo y su prioridad. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `CategoryController` los desactiva. |
| A2 | La vista no envía nada. |

## Colaboración

![Colaboración](./collaboration.svg)
