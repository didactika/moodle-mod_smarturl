---
id: ANA-UC-035
status: draft
origin: code
sourceOfTruth: code
---

# UC-035 Add a player for a kind of media — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/addPlayer/README.md) | **Analysis** | [Design](../../../design/use-cases/addPlayer/README.md) | [Implementation](../../../implementation/use-cases/addPlayer/README.md) | [Tests](../../../implementation/use-cases/addPlayer/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/addPlayer/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| AddPlayerApi | boundary | The contract the extension implements. |
| ExtensionController | control | Finds the installed extensions and calls their contracts. |
| SmartUrl | entity | The activity: a resource that lives at a web address, in a course. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `ExtensionController` goes on. |

## Collaboration

![Collaboration](./collaboration.svg)
