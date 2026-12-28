---
id: ANA-UC-014
status: draft
origin: code
sourceOfTruth: code
---

# UC-014 Añadir una categoría — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/createCategory/README.md) | **Análisis** | [Diseño](../../../design/use-cases/createCategory/README.md) | [Implementación](../../../implementation/use-cases/createCategory/README.md) | [Pruebas](../../../implementation/use-cases/createCategory/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/createCategory/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| CreateCategoryView | frontera | El diálogo de la página de configuración. |
| CategoryController | control | Lista y cambia las categorías del sitio. |
| Category | entidad | Un grupo de campos de recurso. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | La vista conserva el diálogo. |
| A2 | La vista no envía nada. |

## Colaboración

![Colaboración](./collaboration.svg)
