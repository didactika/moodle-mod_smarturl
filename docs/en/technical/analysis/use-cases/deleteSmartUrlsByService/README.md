---
id: ANA-UC-032
status: draft
origin: code
sourceOfTruth: code
---

# UC-032 Delete Smart URLs by web service — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteSmartUrlsByService/README.md) | **Analysis** | [Design](../../../design/use-cases/deleteSmartUrlsByService/README.md) | [Implementation](../../../implementation/use-cases/deleteSmartUrlsByService/README.md) | [Tests](../../../implementation/use-cases/deleteSmartUrlsByService/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/deleteSmartUrlsByService/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| DeleteSmartUrlsByServiceApi | boundary | The web service. |
| SmartUrlController | control | Checks who asks, and shows, saves, copies, migrates or deletes resources. |
| SmartUrl | entity | The activity: a resource that lives at a web address, in a course. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `SmartUrlController` skips it. |

## Collaboration

![Collaboration](./collaboration.svg)
