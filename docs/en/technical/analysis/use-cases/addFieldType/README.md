---
id: ANA-UC-036
status: draft
origin: code
sourceOfTruth: code
---

# UC-036 Add a type of resource field — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/addFieldType/README.md) | **Analysis** | [Design](../../../design/use-cases/addFieldType/README.md) | [Implementation](../../../implementation/use-cases/addFieldType/README.md) | [Tests](../../../implementation/use-cases/addFieldType/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/addFieldType/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| AddFieldTypeApi | boundary | The contract the extension implements. |
| ExtensionController | control | Finds the installed extensions and calls their contracts. |
| ResourceField | entity | A field of the site that describes resources, with its type and priority. |
| MetadataValue | entity | A detail of one resource: the value of a field or of a key of its own. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `ExtensionController` leaves it out. |
| A2 | The exception reaches `MetadataValueController`. |

## Collaboration

![Collaboration](./collaboration.svg)
