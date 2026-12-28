---
id: ANA-UC-009
status: draft
origin: code
sourceOfTruth: code
---

# UC-009 Preview a Smart URL before saving — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/previewSmartUrl/README.md) | **Analysis** | [Design](../../../design/use-cases/previewSmartUrl/README.md) | [Implementation](../../../implementation/use-cases/previewSmartUrl/README.md) | [Tests](../../../implementation/use-cases/previewSmartUrl/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/previewSmartUrl/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| PreviewSmartUrlView | boundary | The preview dialog. |
| SmartUrlController | control | Checks who asks, and shows, saves, copies, migrates or deletes resources. |
| Presentation | entity | How the resource looks on the course page, where it opens and how it is shown. |
| SmartUrl | entity | The activity: a resource that lives at a web address, in a course. |
| Translation | entity | Title and description of a resource in one language. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The view shows the message in place of the resource. |

## Collaboration

![Collaboration](./collaboration.svg)
