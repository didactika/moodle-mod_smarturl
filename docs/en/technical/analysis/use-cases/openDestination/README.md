---
id: ANA-UC-002
status: draft
origin: code
sourceOfTruth: code
---

# UC-002 Open a resource on its site — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openDestination/README.md) | **Analysis** | [Design](../../../design/use-cases/openDestination/README.md) | [Implementation](../../../implementation/use-cases/openDestination/README.md) | [Tests](../../../implementation/use-cases/openDestination/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/openDestination/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| OpenDestinationView | boundary | The redirect page. |
| SmartUrlController | control | Checks who asks, and shows, saves, copies, migrates or deletes resources. |
| SmartUrl | entity | The activity: a resource that lives at a web address, in a course. |
| ParameterBinding | entity | A query parameter added to the link, with a variable or a fixed value. |
| UrlVariable | entity | A named value that changes with the course or the person, for links. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `SmartUrlController` refuses before building the link. |
| A2 | The view does not call `recordView`. |

## Collaboration

![Collaboration](./collaboration.svg)
