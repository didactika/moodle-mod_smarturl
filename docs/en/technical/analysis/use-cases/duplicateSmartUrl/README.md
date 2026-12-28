---
id: ANA-UC-011
status: draft
origin: code
sourceOfTruth: code
---

# UC-011 Duplicate a Smart URL — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/duplicateSmartUrl/README.md) | **Analysis** | [Design](../../../design/use-cases/duplicateSmartUrl/README.md) | [Implementation](../../../implementation/use-cases/duplicateSmartUrl/README.md) | [Tests](../../../implementation/use-cases/duplicateSmartUrl/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/duplicateSmartUrl/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| DuplicateSmartUrlView | boundary | The course page. |
| SmartUrlController | control | Checks who asks, and shows, saves, copies, migrates or deletes resources. |
| MetadataValueController | control | Reads and replaces the details of a resource. |
| SmartUrl | entity | The activity: a resource that lives at a web address, in a course. |
| MetadataValue | entity | A detail of one resource: the value of a field or of a key of its own. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `MetadataValueController` inserts it without validating it. |

## Collaboration

![Collaboration](./collaboration.svg)
