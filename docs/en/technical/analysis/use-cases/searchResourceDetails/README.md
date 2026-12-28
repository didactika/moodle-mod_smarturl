---
id: ANA-UC-034
status: draft
origin: code
sourceOfTruth: code
---

# UC-034 Search the details of a resource — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/searchResourceDetails/README.md) | **Analysis** | [Design](../../../design/use-cases/searchResourceDetails/README.md) | [Implementation](../../../implementation/use-cases/searchResourceDetails/README.md) | [Tests](../../../implementation/use-cases/searchResourceDetails/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/searchResourceDetails/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| SearchResourceDetailsApi | boundary | The web service. |
| MetadataValueController | control | Reads and replaces the details of a resource. |
| MetadataValue | entity | A detail of one resource: the value of a field or of a key of its own. |
| ResourceField | entity | A field of the site that describes resources, with its type and priority. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `MetadataValueController` refuses. |

## Collaboration

![Collaboration](./collaboration.svg)
