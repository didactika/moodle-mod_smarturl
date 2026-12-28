---
id: ANA-UC-028
status: draft
origin: code
sourceOfTruth: code
---

# UC-028 Create Smart URLs by web service — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/createSmartUrlsByService/README.md) | **Analysis** | [Design](../../../design/use-cases/createSmartUrlsByService/README.md) | [Implementation](../../../implementation/use-cases/createSmartUrlsByService/README.md) | [Tests](../../../implementation/use-cases/createSmartUrlsByService/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/createSmartUrlsByService/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| CreateSmartUrlsByServiceApi | boundary | The web service. |
| SmartUrlController | control | Checks who asks, and shows, saves, copies, migrates or deletes resources. |
| MetadataValueController | control | Reads and replaces the details of a resource. |
| SmartUrl | entity | The activity: a resource that lives at a web address, in a course. |
| MetadataValue | entity | A detail of one resource: the value of a field or of a key of its own. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `SmartUrlController` returns the existing one. |
| A2 | `SmartUrlController` rejects it. |

## Collaboration

![Collaboration](./collaboration.svg)
