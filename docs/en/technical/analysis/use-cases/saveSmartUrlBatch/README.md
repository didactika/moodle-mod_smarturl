---
id: ANA-UC-029
status: draft
origin: code
sourceOfTruth: code
---

# UC-029 Save a batch of Smart URLs — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/saveSmartUrlBatch/README.md) | **Analysis** | [Design](../../../design/use-cases/saveSmartUrlBatch/README.md) | [Implementation](../../../implementation/use-cases/saveSmartUrlBatch/README.md) | [Tests](../../../implementation/use-cases/saveSmartUrlBatch/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/saveSmartUrlBatch/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| SaveSmartUrlBatchApi | boundary | The web service. |
| SmartUrlController | control | Checks who asks, and shows, saves, copies, migrates or deletes resources. |
| SmartUrl | entity | The activity: a resource that lives at a web address, in a course. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `SmartUrlController` refuses the batch. |
| A2 | `SmartUrlController` rolls that item back. |

## Collaboration

![Collaboration](./collaboration.svg)
