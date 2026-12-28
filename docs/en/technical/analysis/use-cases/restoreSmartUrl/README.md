---
id: ANA-UC-012
status: draft
origin: code
sourceOfTruth: code
---

# UC-012 Restore a Smart URL from a backup — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/restoreSmartUrl/README.md) | **Analysis** | [Design](../../../design/use-cases/restoreSmartUrl/README.md) | [Implementation](../../../implementation/use-cases/restoreSmartUrl/README.md) | [Tests](../../../implementation/use-cases/restoreSmartUrl/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/restoreSmartUrl/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| RestoreSmartUrlView | boundary | The restore pages of Moodle. |
| SmartUrlController | control | Checks who asks, and shows, saves, copies, migrates or deletes resources. |
| MetadataValueController | control | Reads and replaces the details of a resource. |
| SmartUrl | entity | The activity: a resource that lives at a web address, in a course. |
| MetadataValue | entity | A detail of one resource: the value of a field or of a key of its own. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `MetadataValueController` keeps the key as a custom key. |

## Collaboration

![Collaboration](./collaboration.svg)
