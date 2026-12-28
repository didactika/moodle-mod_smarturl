---
id: ANA-UC-007
status: draft
origin: code
sourceOfTruth: code
---

# UC-007 Change a Smart URL — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/editSmartUrl/README.md) | **Analysis** | [Design](../../../design/use-cases/editSmartUrl/README.md) | [Implementation](../../../implementation/use-cases/editSmartUrl/README.md) | [Tests](../../../implementation/use-cases/editSmartUrl/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/editSmartUrl/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| EditSmartUrlView | boundary | The activity form of an existing activity. |
| SmartUrlController | control | Checks who asks, and shows, saves, copies, migrates or deletes resources. |
| MetadataValueController | control | Reads and replaces the details of a resource. |
| SmartUrl | entity | The activity: a resource that lives at a web address, in a course. |
| Presentation | entity | How the resource looks on the course page, where it opens and how it is shown. |
| MetadataValue | entity | A detail of one resource: the value of a field or of a key of its own. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The view keeps the form. |
| A2 | `Presentation` clears `gateway` when `deferred` is set. |
| A3 | `MetadataValueController` rejects the value before anything is written; the view shows the error and keeps the form. |

## Collaboration

![Collaboration](./collaboration.svg)
