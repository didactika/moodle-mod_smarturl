---
id: ANA-UC-004
status: draft
origin: code
sourceOfTruth: code
---

# UC-004 Read the details of a resource on the course page — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openResourceDetails/README.md) | **Analysis** | [Design](../../../design/use-cases/openResourceDetails/README.md) | [Implementation](../../../implementation/use-cases/openResourceDetails/README.md) | [Tests](../../../implementation/use-cases/openResourceDetails/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/openResourceDetails/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| OpenResourceDetailsView | boundary | The dialog of the details. |
| SmartUrlController | control | Checks who asks, and shows, saves, copies, migrates or deletes resources. |
| MetadataValue | entity | A detail of one resource: the value of a field or of a key of its own. |
| ResourceField | entity | A field of the site that describes resources, with its type and priority. |
| Category | entity | A group of resource fields. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The view is not drawn. |

## Collaboration

![Collaboration](./collaboration.svg)
