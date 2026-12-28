---
id: ANA-UC-027
status: draft
origin: code
sourceOfTruth: code
---

# UC-027 Check how a link is built — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/resolveLink/README.md) | **Analysis** | [Design](../../../design/use-cases/resolveLink/README.md) | [Implementation](../../../implementation/use-cases/resolveLink/README.md) | [Tests](../../../implementation/use-cases/resolveLink/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/resolveLink/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| ResolveLinkApi | boundary | The web service. |
| SmartUrlController | control | Checks who asks, and shows, saves, copies, migrates or deletes resources. |
| UrlVariable | entity | A named value that changes with the course or the person, for links. |
| ParameterBinding | entity | A query parameter added to the link, with a variable or a fixed value. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `SmartUrlController` falls back to the site. |

## Collaboration

![Collaboration](./collaboration.svg)
