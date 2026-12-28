---
id: ANA-UC-022
status: draft
origin: code
sourceOfTruth: code
---

# UC-022 Delete a URL variable — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteVariable/README.md) | **Analysis** | [Design](../../../design/use-cases/deleteVariable/README.md) | [Implementation](../../../implementation/use-cases/deleteVariable/README.md) | [Tests](../../../implementation/use-cases/deleteVariable/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/deleteVariable/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| DeleteVariableView | boundary | The dialog of the configuration page. |
| UrlVariableController | control | Lists and changes the URL variables of the site. |
| UrlVariable | entity | A named value that changes with the course or the person, for links. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The view sends nothing. |

## Collaboration

![Collaboration](./collaboration.svg)
