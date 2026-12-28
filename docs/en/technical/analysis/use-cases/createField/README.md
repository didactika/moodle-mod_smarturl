---
id: ANA-UC-017
status: draft
origin: code
sourceOfTruth: code
---

# UC-017 Add a resource field — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/createField/README.md) | **Analysis** | [Design](../../../design/use-cases/createField/README.md) | [Implementation](../../../implementation/use-cases/createField/README.md) | [Tests](../../../implementation/use-cases/createField/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/createField/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| CreateFieldView | boundary | The dialog of the configuration page. |
| ResourceFieldController | control | Lists and changes the resource fields of the site. |
| ResourceField | entity | A field of the site that describes resources, with its type and priority. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The view keeps the dialog. |
| A2 | The view sends nothing. |

## Collaboration

![Collaboration](./collaboration.svg)
