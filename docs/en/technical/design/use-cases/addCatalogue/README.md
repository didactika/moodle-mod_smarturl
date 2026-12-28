---
id: DES-UC-037
status: draft
origin: code
sourceOfTruth: code
---

# UC-037 Add a resource catalogue — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/addCatalogue/README.md) | [Analysis](../../../analysis/use-cases/addCatalogue/README.md) | **Design** | [Implementation](../../../implementation/use-cases/addCatalogue/README.md) | [Tests](../../../implementation/use-cases/addCatalogue/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/addCatalogue/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `local\catalogue\source` | interface | `classes/local/catalogue/source.php:26` |
| `catalogue::resources` | method | `classes/local/catalogue/catalogue.php:54` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `\smarturlsource_<name>\source::resources(\context_course): array` | course context | `title`, `url`, `description` | its own |

## Data touched

| Table or entity | Operation |
| --- | --- |
| config_plugins (`disabled`) | read |
