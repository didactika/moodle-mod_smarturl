---
id: ANA-UC-015
status: draft
origin: code
sourceOfTruth: code
---

# UC-015 Change a category — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/editCategory/README.md) | **Analysis** | [Design](../../../design/use-cases/editCategory/README.md) | [Implementation](../../../implementation/use-cases/editCategory/README.md) | [Tests](../../../implementation/use-cases/editCategory/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/editCategory/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| EditCategoryView | boundary | The dialog of the configuration page. |
| CategoryController | control | Lists and changes the categories of the site. |
| Category | entity | A group of resource fields. |
| ResourceField | entity | A field of the site that describes resources, with its type and priority. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The view keeps the dialog. |
| A2 | The view sends nothing. |

## Collaboration

![Collaboration](./collaboration.svg)
