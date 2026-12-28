---
id: ANA-UC-005
status: draft
origin: code
sourceOfTruth: code
---

# UC-005 See the Smart URLs of a course — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openSmartUrls/README.md) | **Analysis** | [Design](../../../design/use-cases/openSmartUrls/README.md) | [Implementation](../../../implementation/use-cases/openSmartUrls/README.md) | [Tests](../../../implementation/use-cases/openSmartUrls/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/openSmartUrls/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| OpenSmartUrlsView | boundary | The list page. |
| SmartUrlController | control | Checks who asks, and shows, saves, copies, migrates or deletes resources. |
| SmartUrl | entity | The activity: a resource that lives at a web address, in a course. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The view shows the notice. |

## Collaboration

![Collaboration](./collaboration.svg)
