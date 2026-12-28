---
id: ANA-UC-021
status: draft
origin: code
sourceOfTruth: code
---

# UC-021 Change a URL variable — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/editVariable/README.md) | **Analysis** | [Design](../../../design/use-cases/editVariable/README.md) | [Implementation](../../../implementation/use-cases/editVariable/README.md) | [Tests](../../../implementation/use-cases/editVariable/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/editVariable/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| EditVariableView | boundary | The dialog of the configuration page. |
| UrlVariableController | control | Lists and changes the URL variables of the site. |
| UrlVariable | entity | A named value that changes with the course or the person, for links. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The view keeps the dialog. |
| A2 | The view sends nothing. |

## Collaboration

![Collaboration](./collaboration.svg)
