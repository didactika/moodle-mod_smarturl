---
id: ANA-UC-018
status: draft
origin: code
sourceOfTruth: code
---

# UC-018 Change a resource field — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/editField/README.md) | **Analysis** | [Design](../../../design/use-cases/editField/README.md) | [Implementation](../../../implementation/use-cases/editField/README.md) | [Tests](../../../implementation/use-cases/editField/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/editField/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| EditFieldView | boundary | The dialog of the configuration page. |
| ResourceFieldController | control | Lists and changes the resource fields of the site. |
| ResourceField | entity | A field of the site that describes resources, with its type and priority. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The view keeps the dialog. |
| A2 | The view sends nothing. |

## Collaboration

![Collaboration](./collaboration.svg)
