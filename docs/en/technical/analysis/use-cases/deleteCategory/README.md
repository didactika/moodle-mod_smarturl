---
id: ANA-UC-016
status: draft
origin: code
sourceOfTruth: code
---

# UC-016 Delete a category — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteCategory/README.md) | **Analysis** | [Design](../../../design/use-cases/deleteCategory/README.md) | [Implementation](../../../implementation/use-cases/deleteCategory/README.md) | [Tests](../../../implementation/use-cases/deleteCategory/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/deleteCategory/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| DeleteCategoryView | boundary | The dialog of the configuration page. |
| CategoryController | control | Lists and changes the categories of the site. |
| Category | entity | A group of resource fields. |
| ResourceField | entity | A field of the site that describes resources, with its type and priority. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `CategoryController` disables them. |
| A2 | The view sends nothing. |

## Collaboration

![Collaboration](./collaboration.svg)
