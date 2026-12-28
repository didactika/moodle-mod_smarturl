---
id: ANA-UC-038
status: draft
origin: code
sourceOfTruth: code
---

# UC-038 Add a completion condition — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/addCompletionRule/README.md) | **Analysis** | [Design](../../../design/use-cases/addCompletionRule/README.md) | [Implementation](../../../implementation/use-cases/addCompletionRule/README.md) | [Tests](../../../implementation/use-cases/addCompletionRule/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/addCompletionRule/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| AddCompletionRuleApi | boundary | The contract the extension implements. |
| ExtensionController | control | Finds the installed extensions and calls their contracts. |
| Extension | entity | A subplugin that adds a player, a field type, a catalogue or a completion rule. |
| SmartUrl | entity | The activity: a resource that lives at a web address, in a course. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `ExtensionController` falls back to incomplete. |

## Collaboration

![Collaboration](./collaboration.svg)
