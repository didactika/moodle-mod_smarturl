---
id: ANA-UC-014
status: draft
origin: code
sourceOfTruth: code
---

# UC-014 Add a category — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/createCategory/README.md) | **Analysis** | [Design](../../../design/use-cases/createCategory/README.md) | [Implementation](../../../implementation/use-cases/createCategory/README.md) | [Tests](../../../implementation/use-cases/createCategory/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/createCategory/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| CreateCategoryView | boundary | The dialog of the configuration page. |
| CategoryController | control | Lists and changes the categories of the site. |
| Category | entity | A group of resource fields. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The view keeps the dialog. |
| A2 | The view sends nothing. |

## Collaboration

![Collaboration](./collaboration.svg)
