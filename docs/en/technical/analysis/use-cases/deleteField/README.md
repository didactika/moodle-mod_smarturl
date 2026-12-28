---
id: ANA-UC-019
status: draft
origin: code
sourceOfTruth: code
---

# UC-019 Delete a resource field — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteField/README.md) | **Analysis** | [Design](../../../design/use-cases/deleteField/README.md) | [Implementation](../../../implementation/use-cases/deleteField/README.md) | [Tests](../../../implementation/use-cases/deleteField/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/deleteField/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| DeleteFieldView | boundary | The dialog of the configuration page. |
| ResourceFieldController | control | Lists and changes the resource fields of the site. |
| ResourceField | entity | A field of the site that describes resources, with its type and priority. |
| MetadataValue | entity | A detail of one resource: the value of a field or of a key of its own. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `ResourceFieldController` archives the values before deleting. |
| A2 | The view sends nothing. |

## Collaboration

![Collaboration](./collaboration.svg)
