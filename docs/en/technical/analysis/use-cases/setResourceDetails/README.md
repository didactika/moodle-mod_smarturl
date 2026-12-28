---
id: ANA-UC-033
status: draft
origin: code
sourceOfTruth: code
---

# UC-033 Set the details of a resource — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/setResourceDetails/README.md) | **Analysis** | [Design](../../../design/use-cases/setResourceDetails/README.md) | [Implementation](../../../implementation/use-cases/setResourceDetails/README.md) | [Tests](../../../implementation/use-cases/setResourceDetails/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/setResourceDetails/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| SetResourceDetailsApi | boundary | The web service. |
| MetadataValueController | control | Reads and replaces the details of a resource. |
| ResourceField | entity | A field of the site that describes resources, with its type and priority. |
| MetadataValue | entity | A detail of one resource: the value of a field or of a key of its own. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `MetadataValueController` rejects it before writing. |
| A2 | `MetadataValueController` reads before writing. |

## Collaboration

![Collaboration](./collaboration.svg)
