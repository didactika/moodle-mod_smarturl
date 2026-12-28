---
id: ANA-UC-037
status: draft
origin: code
sourceOfTruth: code
---

# UC-037 Add a resource catalogue — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/addCatalogue/README.md) | **Analysis** | [Design](../../../design/use-cases/addCatalogue/README.md) | [Implementation](../../../implementation/use-cases/addCatalogue/README.md) | [Tests](../../../implementation/use-cases/addCatalogue/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/addCatalogue/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| AddCatalogueApi | boundary | The contract the extension implements. |
| ExtensionController | control | Finds the installed extensions and calls their contracts. |
| Extension | entity | A subplugin that adds a player, a field type, a catalogue or a completion rule. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `ExtensionController` filters it. |

## Collaboration

![Collaboration](./collaboration.svg)
