---
id: ANA-UC-001
status: draft
origin: code
sourceOfTruth: code
---

# UC-001 Open a resource — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openResource/README.md) | **Analysis** | [Design](../../../design/use-cases/openResource/README.md) | [Implementation](../../../implementation/use-cases/openResource/README.md) | [Tests](../../../implementation/use-cases/openResource/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/openResource/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| OpenResourceView | boundary | The page of the resource. |
| SmartUrlController | control | Checks who asks, and shows, saves, copies, migrates or deletes resources. |
| SmartUrl | entity | The activity: a resource that lives at a web address, in a course. |
| Presentation | entity | How the resource looks on the course page, where it opens and how it is shown. |
| MetadataValue | entity | A detail of one resource: the value of a field or of a key of its own. |
| Translation | entity | Title and description of a resource in one language. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `SmartUrlController` checks access and builds nothing. |
| A2 | The view redirects and `openDestination` applies. |
| A3 | `SmartUrlController` raises `deliveryretired`. |

## Collaboration

![Collaboration](./collaboration.svg)
