---
id: ANA-UC-008
status: draft
origin: code
sourceOfTruth: code
---

# UC-008 Delete a Smart URL — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteSmartUrl/README.md) | **Analysis** | [Design](../../../design/use-cases/deleteSmartUrl/README.md) | [Implementation](../../../implementation/use-cases/deleteSmartUrl/README.md) | [Tests](../../../implementation/use-cases/deleteSmartUrl/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/deleteSmartUrl/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| DeleteSmartUrlView | boundary | The course page. |
| SmartUrlController | control | Checks who asks, and shows, saves, copies, migrates or deletes resources. |
| MetadataValue | entity | A detail of one resource: the value of a field or of a key of its own. |
| SmartUrl | entity | The activity: a resource that lives at a web address, in a course. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The view sends nothing. |

## Collaboration

![Collaboration](./collaboration.svg)
