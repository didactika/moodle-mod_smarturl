---
id: ANA-UC-024
status: draft
origin: code
sourceOfTruth: code
---

# UC-024 Enable or disable an extension — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/changeExtensionStatus/README.md) | **Analysis** | [Design](../../../design/use-cases/changeExtensionStatus/README.md) | [Implementation](../../../implementation/use-cases/changeExtensionStatus/README.md) | [Tests](../../../implementation/use-cases/changeExtensionStatus/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/changeExtensionStatus/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| ChangeExtensionStatusView | boundary | The extensions page. |
| ExtensionController | control | Finds the installed extensions and calls their contracts. |
| Extension | entity | A subplugin that adds a player, a field type, a catalogue or a completion rule. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `ExtensionController` refuses. |

## Collaboration

![Collaboration](./collaboration.svg)
