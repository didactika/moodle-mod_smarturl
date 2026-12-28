---
id: ANA-UC-023
status: draft
origin: code
sourceOfTruth: code
---

# UC-023 Set the display defaults — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/setDisplayDefaults/README.md) | **Analysis** | [Design](../../../design/use-cases/setDisplayDefaults/README.md) | [Implementation](../../../implementation/use-cases/setDisplayDefaults/README.md) | [Tests](../../../implementation/use-cases/setDisplayDefaults/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/setDisplayDefaults/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| SetDisplayDefaultsView | boundary | The settings page. |
| SiteDefaultsController | control | Keeps what the site sets for new resources. |
| SiteDefaults | entity | What a new activity starts with, and the file type icons. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `SiteDefaultsController` refreshes the caches. |

## Collaboration

![Collaboration](./collaboration.svg)
