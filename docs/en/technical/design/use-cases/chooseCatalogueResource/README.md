---
id: DES-UC-010
status: draft
origin: code
sourceOfTruth: code
---

# UC-010 Choose the link from a catalogue — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/chooseCatalogueResource/README.md) | [Analysis](../../../analysis/use-cases/chooseCatalogueResource/README.md) | **Design** | [Implementation](../../../implementation/use-cases/chooseCatalogueResource/README.md) | [Tests](../../../implementation/use-cases/chooseCatalogueResource/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/chooseCatalogueResource/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `mod_form::add_catalogue_picker` | method | `mod_form.php:348` |
| `external\get_catalogue_resources` | web service | `classes/external/get_catalogue_resources.php:55` |
| `catalogue::resources` | method | `classes/local/catalogue/catalogue.php:54` |
| `local\catalogue\source` | interface | `classes/local/catalogue/source.php:26` |
| `mod_smarturl/catalogue_picker` | AMD module | `amd/src/catalogue_picker.js:104` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `mod_smarturl_get_catalogue_resources` | `courseid`, `cmid`, `catalogue` | `title`, `url`, `host`, `description` | no capability; unknown catalogue |

## Data touched

| Table or entity | Operation |
| --- | --- |
| resources of the extension | read |
