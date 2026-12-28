---
id: ANA-UC-026
status: draft
origin: code
sourceOfTruth: code
---

# UC-026 Read what an editor of resources needs — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/readEditorContext/README.md) | **Analysis** | [Design](../../../design/use-cases/readEditorContext/README.md) | [Implementation](../../../implementation/use-cases/readEditorContext/README.md) | [Tests](../../../implementation/use-cases/readEditorContext/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/readEditorContext/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| ReadEditorContextApi | boundary | The web service. |
| ResourceFieldController | control | Lists and changes the resource fields of the site. |
| UrlVariableController | control | Lists and changes the URL variables of the site. |
| ResourceField | entity | A field of the site that describes resources, with its type and priority. |
| UrlVariable | entity | A named value that changes with the course or the person, for links. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `ResourceFieldController` refuses. |

## Collaboration

![Collaboration](./collaboration.svg)
