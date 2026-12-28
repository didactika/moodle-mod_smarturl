---
id: ANA-UC-010
status: draft
origin: code
sourceOfTruth: code
---

# UC-010 Choose the link from a catalogue — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/chooseCatalogueResource/README.md) | **Analysis** | [Design](../../../design/use-cases/chooseCatalogueResource/README.md) | [Implementation](../../../implementation/use-cases/chooseCatalogueResource/README.md) | [Tests](../../../implementation/use-cases/chooseCatalogueResource/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/chooseCatalogueResource/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| ChooseCatalogueResourceView | boundary | The catalogue dialog of the form. |
| ExtensionController | control | Finds the installed extensions and calls their contracts. |
| Extension | entity | A subplugin that adds a player, a field type, a catalogue or a completion rule. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The view shows the message and allows another attempt. |
| A2 | The view filters on its own, without asking again. |

## Collaboration

![Collaboration](./collaboration.svg)
