---
id: ANA-UC-039
status: draft
origin: code
sourceOfTruth: code
---

# UC-039 Offer the appearance fields in another form — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/reuseAppearance/README.md) | **Analysis** | [Design](../../../design/use-cases/reuseAppearance/README.md) | [Implementation](../../../implementation/use-cases/reuseAppearance/README.md) | [Tests](../../../implementation/use-cases/reuseAppearance/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/reuseAppearance/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| ReuseAppearanceApi | boundary | The contract the extension implements. |
| ExtensionController | control | Finds the installed extensions and calls their contracts. |
| Presentation | entity | How the resource looks on the course page, where it opens and how it is shown. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `ExtensionController` takes the site defaults. |

## Collaboration

![Collaboration](./collaboration.svg)
