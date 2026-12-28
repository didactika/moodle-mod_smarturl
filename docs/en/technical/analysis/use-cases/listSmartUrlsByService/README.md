---
id: ANA-UC-030
status: draft
origin: code
sourceOfTruth: code
---

# UC-030 List the Smart URLs of courses — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/listSmartUrlsByService/README.md) | **Analysis** | [Design](../../../design/use-cases/listSmartUrlsByService/README.md) | [Implementation](../../../implementation/use-cases/listSmartUrlsByService/README.md) | [Tests](../../../implementation/use-cases/listSmartUrlsByService/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/listSmartUrlsByService/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| ListSmartUrlsByServiceApi | boundary | The web service. |
| SmartUrlController | control | Checks who asks, and shows, saves, copies, migrates or deletes resources. |
| MetadataValueController | control | Reads and replaces the details of a resource. |
| SmartUrl | entity | The activity: a resource that lives at a web address, in a course. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `SmartUrlController` answers without reading. |

## Collaboration

![Collaboration](./collaboration.svg)
